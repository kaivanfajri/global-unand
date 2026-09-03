# WO-SEPT-GLOBAL — global-unand dibangun ulang dari snapshot 27 Agu + 4 sub-aplikasi

Repo: `global-unand/`. Konteks: image global yang beredar dibangun dari snapshot
awal proyek (Data/public_html) sehingga konten upload Jul-Agu hilang, dan 4
sub-aplikasi tidak ikut sama sekali. Vira meminta SEMUA sub tetap jalan.

## Sumber
`Deployment/Perbaikan Deployment September/ekstrak-bersih/public_html backup 270826/public_html/`
= kondisi server persis sebelum deploy: global (akar) + sub-wcu, sub-kerjasama,
sub-alumni, sub-inovasi, sub-sdgs. Catatan: vendor/, node_modules/, storage/logs/
sengaja tidak diekstrak (dibangkitkan ulang saat build).

## Arsitektur target (satu container app-global)
- Docroot meniru server lama: tree public_html utuh dengan .htaccess akar
  (`RewriteRule ^(.*)$ public/$1`) + AllowOverride All, sehingga:
  `/` -> global/public, `/sub-wcu` dst. -> masing2 sub (tiap sub punya
  .htaccess/public sendiri — verifikasi pola servingnya dari snapshot).
- `sub-sdgs` JANGAN dimasukkan ke image global — path /sub-sdgs sudah dilayani
  container app-sdgs lewat gateway (verifikasi presedensi location /sub-sdgs
  di gateway conf; gateway TIDAK diubah di WO ini).
- Tiap sub: composer install saat build (cek composer.json per sub kompatibel
  php:8.1-apache; laporkan bila ada yang butuh versi lain), storage/ dibuat,
  permission www-data.
- .env TIDAK dibake: siapkan .env.example per app; compose me-mount .env per
  app (pola yang sudah kita pakai untuk global). ASSET_URL per sub sesuai
  snapshot (/sub-wcu, dst.), DB per sub: wcu, kerjasama, alumni, inovasi.

## Tugas
1. Timpa working tree global-unand dengan snapshot baru (git diff = review
   perubahan; laporkan ringkasan: berapa file berubah/baru, terutama
   public/thumbnail, dokumen, images).
2. Sanitasi ulang: buang info.php, manluy.txt, miyo.txt (ketiganya ada lagi di
   snapshot ini) + audit cepat file mencurigakan lain di akar.
3. Integrasi 4 sub sesuai arsitektur di atas; update Dockerfile, stage-app.sh
   (ingat pelajaran: SEMUA exclude harus ter-anchor; diff staging vs sumber
   wajib bersih), .dockerignore, compose (mount .env per app + volume untuk
   direktori upload tiap sub — identifikasi dari snapshot mana saja folder
   upload konten per sub, pola yang sama seperti thumbnail/dokumen/images global).
4. Smoke lokal via compose + MySQL lokal: import 5 dump dari folder Perbaikan
   Deployment September (global_2024, wcu, kerjasama, inovasi, alumni — yang
   alumni 467MB, cukup sekali import), lalu buktikan `/`, `/sub-wcu`,
   `/sub-kerjasama`, `/sub-alumni`, `/sub-inovasi` masing-masing 200 dengan
   konten nyata (bukan error page), dan berita global tampil dengan thumbnail.
5. `docker save -o "$env:TEMP\global-unand-v2.tar"` — tag baru `v2` (perubahan
   besar, jangan timpa v1 lokal). Laporkan ukuran.
6. Commit bertahap yang jelas (snapshot, sanitasi, integrasi-sub, deploy).

## DoD
- 5 route smoke 200 dengan bukti + thumbnail berita global tampil.
- Diff staging bersih. Tar v2 + ukuran + daftar commit.
