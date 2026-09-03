# PUSH-REGISTRY-GLOBAL — build, uji, dan push image `global-unand` (WO-DOCKER-GLOBAL)

Status: **image teruji lokal (lihat "Bukti uji lokal" di bawah) — push registry BELUM dijalankan, menunggu Ardi.**
Push butuh VPN ke jaringan DTI + kemungkinan kredensial registry dari DTI.
Pola sama persis `PUSH-REGISTRY.md` (WO-DOCKER-UNAND, repo sdgs-center) — perbedaan
spesifik situs ini dicatat di sini.

---

## 0. Sekali saja: siapkan `config/.env`

```bash
cd deploy/project-dev
cp config/.env.example config/.env
```

**JANGAN jalankan `php artisan key:generate`.** Isi `APP_KEY=` di `config/.env` dengan nilai
APP_KEY **produksi lama** (dipegang Ardi/DTI, sama dengan yang ada di `.env` produksi
saat ini) — data/session terenkripsi lama bergantung pada kunci ini. Kunci baru = data lama
tak terbaca. Isi juga `DB_USERNAME`/`DB_PASSWORD`/`APP_URL` sungguhan.

## 1. Isi `app/` dari kode terbaru

```bash
cd deploy/project-dev
./stage-app.sh   # butuh rsync -- jalankan dari WSL/Linux bila di Windows tanpa rsync native
```

## 2. Build

```bash
cd deploy/project-dev
docker build -t docker-registry.unand.ac.id:8888/global-unand:v1 \
             -t docker-registry.unand.ac.id:8888/global-unand:latest \
             --label org.opencontainers.image.version=v1 \
             .
```

## 3. Push

```bash
docker push docker-registry.unand.ac.id:8888/global-unand:v1
docker push docker-registry.unand.ac.id:8888/global-unand:latest
```

**Bila push ditolak** `http: server gave HTTP response to HTTPS client` — sama seperti
sdgs-center: tambahkan `"insecure-registries": ["docker-registry.unand.ac.id:8888"]` ke
`daemon.json` Docker Desktop, restart, ulangi.

## 4. Jalankan di VM tujuan

```bash
cd deploy/project-dev   # struktur yang sama harus ada di VM (git clone/pull repo ini)
docker compose up -d
docker compose logs -f
```

**PENTING — volume konten pertama kali (khusus situs ini):** saat container jalan PERTAMA
KALI di server (volume `thumbnail-data`/`dokumen-data`/`images-data` masih kosong),
`entrypoint.sh` OTOMATIS menyalin isi awal dari image (`/seed/public/...`, snapshot kode saat
disalin) ke volume. Konten yang diunggah admin SETELAHNYA selalu ada di volume, tidak hilang
saat image diganti/di-redeploy. **Tidak perlu langkah manual** untuk ini — hanya berlaku
sekali di deploy pertama.

Migrasi pertama kali (manual, sekali saja):

```bash
docker exec global-unand-app php artisan migrate --force
```

---

## Catatan wajib dibaca sebelum deploy sungguhan

**(a) APP_KEY** — lihat langkah 0. Ini satu-satunya perbedaan paling kritis dari prosedur
sdgs-center (yang APP_KEY-nya di-generate baru, bukan warisan produksi).

**(b) Sumber dump DB** — `global_2024_20260827.sql` **MEMANG dump yang benar** untuk situs
ini (berbeda dari kasus sdgs-center) — cocok 1:1 dengan struktur migrasi app ini. Letakkan
di `project-dev/` sesuai kebutuhan restore di VM tujuan.

**(c) Insecure registry & info manual ke DTI** — sama seperti `PUSH-REGISTRY.md` sdgs-center:
setelah push berhasil, hubungi DTI untuk pull + restart terjadwal; produksi tidak dapat
notifikasi otomatis dari registry.

**(d) `RUN_MIGRATIONS`** — default `0`. Sama alasannya seperti sdgs-center: migrasi pertama
sebaiknya diawasi manual.

---

## Bukti uji lokal (WO-DOCKER-GLOBAL, dijalankan Cowork 27-28/8)

**Baseline forensik**: snapshot `Data/public_html/` disalin bersih ke `global-unand/` (repo
git baru, 2 commit terpisah — baseline apa adanya lalu sanitasi). `sub-alumni/`,
`sub-inovasi/`, `sub-kerjasama/`, `sub-sdgs/`, `sub-wcu/` DIKECUALIKAN dari salinan sejak awal
(masing-masing aplikasi Laravel terpisah dengan `composer.json`/`app`/`database` sendiri,
bukan bagian app induk) — **dikonfirmasi eksplisit oleh Ardi** sebelum disalin, bukan asumsi
sepihak.

**Build**: sukses (pola Dockerfile sudah menyertakan skeleton `storage/framework/cache/data`
SEBELUM `composer install` sejak awal — pelajaran dari WO-DOCKER-UNAND diterapkan preventif,
build lolos di percobaan pertama, tanpa iterasi ulang).

**Verifikasi `.dockerignore` (langsung)** — `docker run --rm --entrypoint sh global-unand:v1 -c "..."`:
- `.env`/`.env.*` (kecuali `.env.example`) — **tidak ditemukan**.
- `.git` — **tidak ditemukan**.
- `info.php`, `manluy.txt`, `cgi-bin/`, `.well-known/` — **tidak ditemukan** (residu hosting
  lama, dihapus di commit sanitasi + dijaga `.dockerignore` sbg lapis kedua).
- `storage/` — hanya skeleton kosong bawaan build (log produksi lama sengaja TIDAK ikut —
  dikecualikan dari git di baseline commit, dicatat eksplisit di sana).
- **`public/thumbnail`, `public/dokumen`, `public/images` SENGAJA ADA di image** — ini BUKAN
  kebocoran, ini seed konten awal yang disalin `entrypoint.sh` ke volume kosong saat deploy
  pertama (lihat langkah 4 di atas). Beda kelas dari `storage/` yang memang tak py nilai
  apa pun untuk dipertahankan.

**Smoke test** (MySQL container sementara terpisah, diisi dump `global_2024_20260827.sql`
yang SESUNGGUHNYA benar untuk situs ini — bukan pengganti seperti kasus sdgs-center; smoke
test curl dijalankan dari folder scratch di luar repo manapun, bukan dari dalam staging):

| Langkah | Hasil |
|---|---|
| Beranda (`/`) | 200, ~103 KB HTML nyata, tanpa teks error fatal |
| Berita publik (`/beritas/{kategori}`) | 200, ~77 KB |
| Halaman statis (`/profil`, `/visimisis`) | 200 / 200 |
| Login admin (`/login`) | 200 (kredensial admin sungguhan tidak tersedia sesi ini — sesuai fallback WO: halaman 200 + log bersih) |
| Gambar thumbnail (`/thumbnail/<file-dari-seed>.png`) | 200, `image/png` — bukti volume ter-seed & webserver menyajikannya benar |
| `docker logs` | Bersih — semua request 200/302 wajar (mis. `/news` admin-only redirect ke `/login`), tanpa error |

**Tidak diuji di sini** (di luar cakupan uji lokal): sertifikat HTTPS, domain publik, reverse
proxy DTI sungguhan, login admin dengan kredensial nyata (tidak dipegang sesi ini).

---

## ✅ stage-app.sh diperbaiki 31/8 (WO-VENDOR-STAGING) + image dibangun ulang 31/8 (WO-GLOBAL-REBUILD)

Ditemukan saat mengaudit bug sejenis di sdgs-center: `--exclude='vendor'` di `stage-app.sh`
repo INI juga TANPA anchor, dan TERBUKTI (bukan cuma berisiko) membuang
`public/template/assets/vendor/` — ckeditor, datatables, select2, sweetalert2, chart.js,
335 berkas ter-commit git, dipakai template admin. Diperbaiki jadi `--exclude='/vendor'` +
exclude root-only lain (`storage`, `tests`, `deploy`, `.idea`, `.vscode`) turut di-anchor.
Dibuktikan `diff -rq public/ deploy/project-dev/app/public/` bersih setelah re-stage (335
berkas vendor muncul kembali).

**RESOLVED (WO-GLOBAL-REBUILD, susulan)**: image `global-unand:v1` sudah dibangun ulang dari
staging bersih di atas. Dibuktikan lewat container sungguhan (bukan cuma isi image) — satu
berkas nyata dari TIAP library yang tadinya hilang, semua 200 + ukuran byte cocok persis:
`chartjs/chart.js` (462.145), `ckeditor/ckeditor.js` (680.302),
`datatables/jquery.dataTables.min.js` (223.768), `select2/js/select2.min.js` (215.439),
`sweetalert2/sweetalert2@11.js` (113.204) — plus regresi halaman depan (`/`) tetap 200. Tar
baru: `%TEMP%\global-unand-v1.tar` (691.128.320 bytes).

---

## ⚠️ Insiden 3 Sep 2026 — deploy/ + docs/ + histori git hilang, direkonstruksi

Selama pengerjaan WO-SEPT-GLOBAL, sebuah kesalahan perintah rsync (`--delete-excluded`
dipasangkan dgn `--exclude` yg dimaksudkan untuk MELINDUNGI `deploy/`/`docs/`/`.git` — padahal
`--delete-excluded` justru berarti "hapus paksa apa pun yg cocok pola exclude dari tujuan",
kebalikan dari maksud) menghapus `.git/` (5 commit lama: `f5f5d34`, `1b6b581`, `1360b4a`,
`ae5ba28`, `886ba23` — histori PERMANEN hilang, tak ada remote utk dipulihkan), seluruh
`deploy/` (folder ini), dan `docs/` dari working tree. Kode aplikasi (`app/`, `public/`, dst)
TIDAK terdampak (itu justru target sinkronisasi yg sedang berjalan, bukan yg dikecualikan).

Seluruh isi `deploy/` di atas direkonstruksi dari memori percakapan sesi ini (setiap berkas
sudah dibaca/ditulis berkali-kali sebelum insiden) — histori git-nya sendiri TIDAK bisa
dipulihkan, dimulai ulang sbg commit baru. Pelajaran: JANGAN PERNAH memasangkan
`--delete-excluded` dgn pola `--exclude` yg dimaksudkan melindungi sesuatu di working tree
langsung (hidup/dipakai) — pola itu HANYA aman dipakai thd folder staging sekali-pakai
(seperti `deploy/project-dev/app/`, yg isinya SELALU boleh dihapus total & disalin ulang).
