# WO-GLOBAL-REBUILD — rebuild global-unand:v1 dengan staging yang sudah bersih

Repo: `global-unand/`. Konteks: WO-VENDOR-STAGING menemukan dan sudah memperbaiki
stage-app.sh global (exclude 'vendor' tak ter-anchor membuang
public/template/assets/vendor/ — 335 berkas: ckeditor, datatables, select2,
sweetalert2, chart.js). Skrip sudah benar dan diff sudah bersih; yang belum:
image-nya. Image global-unand:v1 yang beredar di registry masih dari staging cacat.

## Tugas

### 1. Rebuild global-unand:v1
- Re-stage penuh dengan stage-app.sh yang sudah diperbaiki (rsync --delete).
- Build ulang image `global-unand:v1`.

### 2. Smoke test via container sungguhan
- Minimal: satu berkas dari tiap library yang tadinya hilang terlayani 200 statis,
  contoh `/template/assets/vendor/...` (ckeditor / datatables / select2 /
  sweetalert2 / chart.js — pilih path nyata dari repo).
- Regresi cepat: halaman depan tetap 200.
- Pastikan artefak smoke tidak mencemari staging.

### 3. Save + commit
- `docker save -o "$env:TEMP\global-unand-v1.tar" global-unand:v1` — laporkan ukuran byte.
- Commit apa pun yang berubah (kalau hanya rebuild tanpa perubahan file, laporkan itu).
- Jangan sentuh sdgs-center maupun gateway.

### 4. Side task kecil (repo sdgs-center) — git hygiene
- Tambahkan ke .gitignore sdgs-center: `deploy/project-dev/*.sql` dan
  `deploy/project-dev/*.sql.gz` (dump handover DTI memang sengaja ada di situ,
  tapi tidak boleh bisa ter-git add). Commit terpisah dengan pesan jelas.
- JANGAN hapus/pindahkan file dump-nya.

## Definition of Done
- Berkas vendor template terbukti 200 dari container image baru.
- Tar %TEMP%\global-unand-v1.tar + ukuran + hash commit dilaporkan.
- .gitignore sdgs-center ter-commit.
