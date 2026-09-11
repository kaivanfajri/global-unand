# PUSH-REGISTRY-GLOBAL — build, uji, dan push image `global-unand` (WO-DOCKER-GLOBAL)

Status: **image teruji lokal (lihat "Bukti uji lokal" di bawah) — push registry BELUM dijalankan, menunggu Ardi.**
Push butuh VPN ke jaringan DTI + kemungkinan kredensial registry dari DTI.
Pola sama persis `PUSH-REGISTRY.md` (WO-DOCKER-UNAND, repo sdgs-center) — perbedaan
spesifik situs ini dicatat di sini.

---

## 0. Sekali saja: siapkan 5 `.env` (WO-SEPT-GLOBAL — induk + 4 sub, masing2 app Laravel
## TERPISAH, py APP_KEY/DB sendiri2)

```bash
cd deploy/project-dev
cp config/global.env.example       config/global.env
cp config/sub-wcu.env.example       config/sub-wcu.env
cp config/sub-kerjasama.env.example config/sub-kerjasama.env
cp config/sub-alumni.env.example    config/sub-alumni.env
cp config/sub-inovasi.env.example   config/sub-inovasi.env
```

**JANGAN jalankan `php artisan key:generate` di app MANAPUN.** Isi `APP_KEY=` tiap berkas
dengan nilai APP_KEY **produksi lama app itu sendiri** (dipegang Ardi/DTI — LIMA nilai
BERBEDA, satu per app, bukan satu kunci dipakai bersama) — data/session terenkripsi lama
bergantung pada kunci masing2. Kunci baru = data lama app itu tak terbaca. Isi juga
`DB_USERNAME`/`DB_PASSWORD`/`APP_URL` sungguhan di tiap berkas (`DB_DATABASE` sudah benar per
app di template: `global_2024`/`wcu`/`kerjasama`/`alumni`/`inovasi`).

**Kenapa 5 berkas bind-mount, bukan `env_file` seperti WO-DOCKER-GLOBAL awal**: 5 app
Laravel independen di 1 container, tiap app py `DB_DATABASE`/`APP_KEY`/`APP_URL` BEDA dgn
nama variabel SAMA. `env_file` menyuntik env var ke proses container SECARA GLOBAL (bukan
per-app) — kalau dipakai utk 5 app sekaligus, php-dotenv tiap app (defaultnya immutable,
TIDAK menimpa var yg sudah ada di environment asli) akan mengabaikan `.env`-nya sendiri &
diam2 memakai nilai app lain yg kebetulan sudah keburu ter-set proses-lebar. Bind-mount ke
path `.env` masing2 app (dibaca Laravel relatif direktori app itu sendiri) menghindari
tabrakan ini sepenuhnya. Lihat `docker-compose.yml` untuk daftar bind-mount lengkap.

## 1. Isi `app/` dari kode terbaru

```bash
cd deploy/project-dev
./stage-app.sh   # butuh rsync -- jalankan dari WSL/Linux bila di Windows tanpa rsync native
```

## 2. Build

```bash
cd deploy/project-dev
docker build -t docker-registry.unand.ac.id:8888/global-unand:v2 \
             -t docker-registry.unand.ac.id:8888/global-unand:latest \
             --label org.opencontainers.image.version=v2 \
             .
```

**`v2`, bukan `v1` (WO-SEPT-GLOBAL)** — perubahan besar (4 sub-aplikasi ditambahkan,
docroot & vhost berubah struktur) sengaja diberi tag baru, TIDAK menimpa `v1` yang sudah ada
secara lokal.

## 3. Push

```bash
docker push docker-registry.unand.ac.id:8888/global-unand:v2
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

## ✅ WO-SEPT-GLOBAL (3 Sep) — rebuild dari snapshot baru + 4 sub-aplikasi, image `v2`

**Docroot & vhost berubah struktur** (lihat catatan di `config/webserver-config.conf`):
`DocumentRoot` pindah dari `public/` ke `/var/www/html` (root Laravel app induk) — meniru
arsitektur server lama persis, .htaccess akar yang mengurus rewrite ke `public/`. Ini WAJIB
agar `sub-wcu/`, `sub-kerjasama/`, `sub-alumni/`, `sub-inovasi/` (masing2 app Laravel LENGKAP
terpisah, folder sibling app induk) ikut terjangkau — tiap sub py `.htaccess`+`public/`
sendiri, Apache otomatis memproses `.htaccess` direktori paling spesifik lebih dulu, TANPA
perlu VirtualHost/Alias terpisah per sub. `sub-sdgs` SENGAJA tidak diikutkan (sudah dilayani
`app-sdgs` lewat gateway, gateway TIDAK disentuh WO ini).

**PHP dinaikkan ke 8.2** (dari 8.1) — DITEMUKAN lewat build gagal senyap (bukan preventif):
`composer.lock` sub-kerjasama & sub-alumni PINNED ke versi paket yg butuh php >=8.2, walau
`composer.json` kedua sub itu sendiri menyatakan batas lebih rendah ("^7.3|^8.0"/"^8.1").
Loop composer install per-sub semula TANPA `set -e` internal, jadi kegagalan ini LOLOS TANPA
menggagalkan build (image pertama "sukses" tapi 2 dari 4 sub 500 — `vendor/autoload.php`
tak pernah tercipta). Diperbaiki DUA hal sekaligus: base image `php:8.2-apache` (memenuhi
batas SEMUA 5 app) + `set -e` di kedua loop shell (storage skeleton & composer install) agar
kegagalan serupa di masa depan MENGGAGALKAN build, bukan lolos senyap.

**.env 5 berkas terpisah, bind-mount** (bukan `env_file` seperti sebelumnya) — lihat catatan
lengkap di §0 atas: `env_file` menyuntik env var container-lebar, bentrok kalau 5 app py
`DB_DATABASE`/`APP_KEY` beda dgn nama variabel sama.

**Volume upload per sub** — diidentifikasi dari isi snapshot sungguhan, bukan tebakan:
sub-wcu/sub-kerjasama masing2 5 volume (`document`/`download`/`file`/`gambar`/`images` —
`data/` SENGAJA dikecualikan, isinya dataset referensi statis: CSV populasi/geojson/kode
negara, bukan upload), sub-alumni 1 volume (`upload`), sub-inovasi 1 volume (`images`).

**Dua celah `ekstrak-bersih` ditemukan+ditambal** (kelas bug sama dgn `public/template/
assets/vendor` yg sudah pernah terjadi di WO-VENDOR-STAGING) — snapshot sumber WO ini
sendiri (bukan staging/rsync repo) ternyata sudah hilang 2 folder vendor: root
`public/template/assets/vendor/` (335 berkas) dan sub-inovasi `public/assets/ckeditor/
vendor/` (1 berkas) — dipulihkan dari salinan lain snapshot yg sama
(`Deployment/Perbaikan Deployment September/global/`, isinya diverifikasi identik).

**Uji lokal** (5 dump asli diimpor ke MySQL lokal — global_2024/wcu/kerjasama/inovasi
langsung, alumni [467MB] via `mysql < dump.sql` sekali, sesuai arahan WO "cukup sekali
import"; compose dijalankan dgn 5 `.env` uji berisi APP_KEY acak throwaway + DB lokal, port
dipetakan ulang ke 18081 (uji lokal saja, port 8081 dipakai container lain di mesin ini)):

| Route | Hasil |
|---|---|
| `/` (global, berita+thumbnail) | 200, ~102 KB, thumbnail nyata (`/thumbnail/<file>.png` dkk, 5 artikel terbaru tampil) |
| `/sub-wcu` | 200, ~94 KB, konten nyata |
| `/sub-kerjasama` | **500** — lihat catatan di bawah |
| `/sub-alumni` | 200, ~129 KB, konten nyata |
| `/sub-inovasi` | **500** — lihat catatan di bawah |
| Keamanan: `/composer.json`, `/.env` (root) | 200, TAPI isi respons = halaman biasa (catch-all Laravel), BUKAN isi berkas mentah — dikonfirmasi langsung baca body, bukan cuma status code |
| Keamanan: `/sub-wcu/composer.json` | 404 (halaman Not Found Laravel, bukan error PHP mentah) |
| `docker logs` (app utama) | Bersih |

**`/sub-kerjasama` & `/sub-inovasi` — 500, AKAR MASALAH DIPASTIKAN bukan packaging**:
`HomeController`/`HomeUserController` kedua sub itu memanggil API eksternal
`berita-unand.mediatamaweb.co.id` (pola sama persis versi LAMA sdgs-center sebelum
WO-TEMUAN-16JUL) — dicoba langsung dari dalam container: API itu SENDIRI sedang rusak
("Error: The .env file does not exist" — punya server eksternal itu, bukan punya kita),
konsisten di 2 percobaan + 2 endpoint (`type=kerjasama`, `type=sdgs`) beda. **Keputusan Ardi
(3 Sep)**: dibiarkan apa adanya (sesuai instruksi "meniru arsitektur server lama" — termasuk
kerapuhannya), TIDAK ditambal di WO ini. Kedua route ini akan otomatis 200 kembali kalau API
eksternal itu pulih, tanpa perlu deploy ulang apa pun. Kalau nanti diputuskan perlu ditambal
(null-safety/local-data spt sdgs-center), itu WO tersendiri — controller-nya belum diaudit
sedalam WO-SEPT-BERITA.

Tar: `%TEMP%\global-unand-v2.tar` (1.631.107.072 bytes). Image `v1` lokal TIDAK ditimpa
(tag baru `v2`).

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

---

## ⚠️ Batas ukuran per-layer registry DTI (WO-SEPT-LAYER, 3 Sep) — WAJIB diketahui sebelum push

**Temuan lapangan Ardi di VM (10.250.30.73)**: `docker push global-unand:v2` (build sebelum WO
ini) DITOLAK registry dengan **HTTP 500 berulang**, konsisten pada SATU layer spesifik (id
`34e2648cd374`, 765 MB terkompresi = layer `COPY app/ /var/www/html/`, 858 MB tak
terkompresi). Layer LAIN yang lebih kecil (371 MB, `RUN composer` loop) **LOLOS push**.
**Kesimpulan**: registry `docker-registry.unand.ac.id:8888` py batas ukuran per-layer di
antara 371–765 MB (kemungkinan proxy/limit disk di sisi registry, BUKAN masalah image kita) —
**BUKAN diameter total image** (1,6 GB, jauh di atas 765 MB, tak jadi soal — yang dibatasi
per-layer individual saat push).

**Perbaikan**: `COPY app/ /var/www/html/` (1 instruksi, 858 MB) dipecah jadi banyak COPY per
direktori/berkas kecil (lihat komentar di `Dockerfile`) — target aman "< 300 MB" (margin di
bawah 371 MB yang SUDAH terbukti lolos). **Ditemukan sekalian** (di luar cakupan sempit WO,
tapi tercakup DoD "semua layer < 300 MB"): satu RUN lain (seed konten upload
`sub-wcu`/`sub-kerjasama`/`sub-alumni`/`sub-inovasi` ke `/seed/`) ternyata JUGA 391 MB —
dipecah jadi 2 RUN (`sub-alumni:upload` 201 MB sendirian — dominan krn dump alumni asli 467
MB — + 11 pasangan sisanya 191 MB gabungan).

**Bug nyata ditemukan+diperbaiki saat memecah COPY** (dibuktikan via Dockerfile percobaan
terisolasi, bukan dugaan): `COPY src1 src2 dirBesar /tujuan/` (multi-sumber, tujuan folder
bersama) **MEN-FLATTEN isi direktori** yang ikut jadi salah satu sumber — nama direktori itu
sendiri HILANG, isinya malah tercampur langsung ke `/tujuan/`. Percobaan pertama sesi ini
(gabungkan `app/bootstrap` dkk ke 1 COPY multi-sumber bersama berkas lain) GAGAL build persis
krn ini (`bootstrap/app.php: No such file`). Diperbaiki: SETIAP direktori WAJIB COPY
terpisah dgn tujuan eksplisit (`COPY app/bootstrap /var/www/html/bootstrap`) — hanya BERKAS
polos yang aman digabung 1 instruksi multi-sumber.

**Satu layer masih > 300 MB, DI LUAR KENDALI kita** — `RUN apt-get install $PHPIZE_DEPS
ca-certificates curl xz-utils` (366 MB) adalah bagian bawaan image resmi `php:8.2-apache`
(Docker Hub), bukan instruksi di `Dockerfile` ini, tak bisa dipecah dari sisi kita tanpa
ganti base image sepenuhnya (di luar cakupan WO ini, risiko besar tanpa instruksi eksplisit).
**Kemungkinan besar tetap lolos**: berada DI BAWAH 371 MB yang sudah terbukti lolos push di
percobaan Ardi — tapi TETAP mungkin gagal bila batas sesungguhnya registry lebih ketat dari
perkiraan; kalau ternyata gagal, itu murni masalah base image publik (bukan sesuatu yang bisa
ditambal lewat pemecahan layer lagi) — eskalasi ke DTI, bukan ditambal ulang di sini.

**Verifikasi `docker history global-unand:v2 --format "{{.Size}}\t{{.CreatedBy}}"`** — SEMUA
layer milik `Dockerfile` ini < 300 MB (terbesar: `public/` induk 259 MB, `sub-alumni` 242
MB, `RUN composer install` 4 sub 224 MB, seed thumbnail/dokumen/images induk 220 MB, seed
`sub-alumni:upload` 201 MB, seed 11 pasangan lain 191 MB, `sub-wcu` 144 MB, `sub-kerjasama`
139 MB, `sub-inovasi` 95 MB) — hanya layer base-image 366 MB di atas yang tersisa > 300 MB.

**Smoke ulang** (container real, MySQL lokal via `host.docker.internal`, 5 dump asli — sama
seperti uji WO-SEPT-GLOBAL): `/` 200 (103.357 byte), `/sub-wcu` 200 (95.645 byte,
follow-redirect trailing slash), `/sub-alumni` 200 (130.668 byte, judul "Alumni Universitas
Andalas" terverifikasi) — `/sub-kerjasama`/`/sub-inovasi` 500 (API eksternal
`berita-unand.mediatamaweb.co.id` masih rusak, SAMA seperti WO-SEPT-GLOBAL, bukan regresi
baru). `docker logs` bersih di luar 2 500 yang sudah diketahui. **Isi/perilaku aplikasi 100%
identik** dgn image sebelum WO ini — hanya susunan layer yang berubah.

Tar ditimpa: `%TEMP%\global-unand-v2.tar` (**1.631.150.592 bytes**, hampir identik dgn
sebelumnya [1.631.107.072] — selisih ~43 KB murni overhead metadata tar per-layer akibat
lebih banyak layer, bukan isi berubah). Tag tetap `global-unand:v2`/`:latest` (lokal, belum
ditag ulang ke nama registry — ikuti §2 di atas seperti biasa sebelum push).

---

## ✅ WO-SEPT-API-VIRA (11 Sep) — perbaikan Vira sub-inovasi/sub-kerjasama, image `v3`

**Sumber**: paket klien `PerbaikanApiBerita/` (root SDGs) — 2 dok instruksi + source pengganti
utk `sub-inovasi`/`sub-kerjasama`, dan `.env` `sub-alumni` versi Vira (mail+Mailchimp).
Produksi (Eno) sudah pakai `global-unand:v2`; Vira tidak memegang source terbaru kita —
perubahan klien diterapkan ke source KITA, bukan sebaliknya.

**Diterapkan PERSIS sesuai instruksi (di-`git diff` dulu tiap berkas pengganti, SEMUA bersih,
tanpa drift lokal, tanpa konflik)**: `sub-inovasi/config/database.php` &
`sub-kerjasama/config/database.php` (+koneksi `global`), `sub-inovasi/app/Http/Controllers/
HomeUserController.php`, `sub-kerjasama/app/Http/Controllers/{HomeController,
NewsController}.php` (index()/berita() ganti panggilan Guzzle API mati →
`App\Services\GlobalNewsService`), `{sub-inovasi,sub-kerjasama}/app/Services/
GlobalNewsService.php` BARU (filter kategori situs induk "Hilirisasi Riset"/"Kerja Sama",
BUKAN filter tag seperti sdgs-center — desain Vira, diterapkan apa adanya). Env baru dicatat
(nama variabel, `DB_GLOBAL_HOST/PORT/DATABASE/USERNAME/PASSWORD` — kredensial `global_app`
YANG SUDAH ADA, bukan akun baru) ke template `gateway-unand/global/sub-{inovasi,kerjasama}.
env.example` + `handover-sept/` + `docker-compose.{prod,demo}.yml` (`DB_GLOBAL_HOST`
proses-lebar app-global, pola sama `DB_HOST`).

**Bug tersembunyi ditemukan+diperbaiki saat smoke** (di luar isi perbaikan Vira, BUKAN
diasumsikan — ditemukan lewat `docker logs`/`laravel.log` container nyata): `/sub-kerjasama`
TETAP 500 setelah source Vira terpasang — `Call to undefined function TglJam()`
(`resources/views/landing_page/home.blade.php`). Akar masalah: `sub-kerjasama/composer.json`
py entri autoload `"files": ["app/Helpers/tglindo.php"]` (helper tanggal berita) tersalah
taruh di blok `autoload-dev` (hanya termuat `composer install` TANPA `--no-dev`) alih-alih
`autoload` biasa — Dockerfile kita SELALU `--no-dev`, jadi helper itu TIDAK PERNAH termuat di
image produksi. Bug ini SEBENARNYA sudah ada SEBELUM WO ini (bukan diperkenalkan Vira) —
sebelumnya "tersembunyi" krn request selalu keburu gagal di panggilan API eksternal mati
SEBELUM sampai baris render tanggal yg butuh `TglJam()`; baru "terungkap" setelah perbaikan
Vira membuat request berhasil sampai ke tahap render. Diverifikasi presisi via `composer
dump-autoload` langsung di container (200 setelah pindah blok) sebelum rebuild image penuh.
`sub-wcu` py gejala IDENTIK di `composer.json`-nya (SAMA persis salah taruh) — **TIDAK
diperbaiki** (di luar cakupan sub yg disentuh WO ini; view `sub-wcu` kebetulan tak memanggil
`TglJam()` di halaman yg diuji, jadi tak termanifestasi sbg bug nyata SAAT INI — berpotensi
muncul kapan saja kalau ada view lain di sub itu yg memanggilnya, dicatat sbg temuan
terpisah).

**Layer tetap < 300 MB** (aturan WO-SEPT-LAYER, diverifikasi ulang `docker history` — hanya 1
layer bawaan base image `php:8.2-apache` 366 MB, sama seperti sebelumnya, di luar kendali
kita).

**Smoke penuh** (container real, 5 dump asli + `global_2024`, kategori diverifikasi LANGSUNG
ke DB bukan diasumsikan — judul "Diskusi Perluasan MoU..." dkk terkonfirmasi `kategoris.
nama_kategori`='Kerja Sama', "...ICI Expo 2026..." terkonfirmasi 'Hilirisasi Riset'): **SEMUA
5 route 200** — `/`, `/sub-wcu`, `/sub-alumni` (regresi, tetap 200), `/sub-kerjasama` DAN
`/sub-inovasi` (**perbaikan Vira berhasil, sebelumnya 500**). `docker logs`/`laravel.log`
bersih, tanpa baris error tersisa.

Tar baru: `%TEMP%\global-unand-v3.tar` (**1.631.151.616 bytes**). Tag bare lokal
`global-unand:v3`/`:latest` (pola sama v2 — WAJIB `docker tag` ke nama registry sebelum push,
lihat §2/§3 `RUNBOOK-DEPLOY-SEPTEMBER.md` repo `gateway-unand`, TIDAK diulang di sini).
`docker-compose.prod.yml`/`.demo.yml` (repo `gateway-unand`) diperbarui ke `global-unand:v3`.

**Perbandingan `.env` sub-alumni (Vira vs kita)** — kunci HANYA di versi Vira (tak di-merge,
di luar scope eksplisit WO "mail/Mailchimp saja"): `APP_TIMEZONE`, `LOG_DEPRECATIONS_CHANNEL`,
`MEMCACHED_HOST`, `REDIS_*` (3), `PUSHER_*`/`VITE_PUSHER_*` (9), `AWS_*` (5) — dicatat, TIDAK
dimasukkan `handover-sept/global/sub-alumni.env`. Kunci HANYA di kita (dipertahankan):
`MAILCHIMP_TEST_LIST_ID`, `BIRTHDAY_NOTIFY_ADMIN`, `BIRTHDAY_ADMIN_EMAIL`, `RUN_MIGRATIONS`.
Blok mail+Mailchimp digabung APA ADANYA dari Vira ke `handover-sept/global/sub-alumni.env`
(gitignored, nilai rahasia TIDAK muncul di sini/laporan/commit manapun) — termasuk
`BIRTHDAY_MAILCHIMP_DRY_RUN=false` (BUKAN `true`/simulasi spt default aman kita); fitur
`BIRTHDAY_MAILCHIMP_ENABLED` tetap `false` di kedua versi jadi aman apa adanya SEKARANG, tapi
dicatat sbg risiko operasional: begitu diaktifkan, email akan langsung nyata (bukan
simulasi) — perlu `MAILCHIMP_TEST_LIST_ID` diisi dulu (kosong di versi Vira) sebelum uji.
`APP_TIMEZONE="Asia/Jakarta"` Vira TIDAK di-merge (di luar scope literal WO) TAPI dicatat
sbg catatan penting: `BIRTHDAY_SYNC_TIME`/`SEND_TIME` (00:05/08:00) diinterpretasi Laravel
dlm timezone aplikasi — tanpa `APP_TIMEZONE`, default Laravel = UTC, "08:00" berarti 08:00
UTC = 15:00 WIB, BUKAN jam 8 pagi WIB yg jelas dimaksud fitur ini. Keputusan tambah atau
tidak diserahkan Ardi/HQ.
