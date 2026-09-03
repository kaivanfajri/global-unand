#!/bin/sh
# WO-DOCKER-GLOBAL: salin kode situs induk dari root proyek ke project-dev/app/ SEBELUM
# `docker build`. Lapis pertahanan PERTAMA (.dockerignore di folder ini = lapis KEDUA) --
# rsync --exclude di sini sengaja tumpang tindih dgn .dockerignore, bukan duplikasi sia-sia:
# kalau salah satu lapis lupa diperbarui, yang lain tetap menahan.
#
# CATATAN pola include/exclude & --delete-excluded: lihat commit fix stage-app.sh di
# WO-DOCKER-UNAND (repo sdgs-center) -- dua bug rsync sungguhan ditemukan di sana (include
# setelah exclude yg sudah cocok tak pernah berlaku; --delete tanpa --delete-excluded
# membiarkan file lama yg BARU dikecualikan tetap nyangkut). Pola di sini SUDAH memakai
# perbaikan itu sejak awal, bukan diulang dari nol.
#
# Jalankan dari dalam project-dev/: ./stage-app.sh
set -e

SCRIPT_DIR="$(cd "$(dirname "$0")" && pwd)"
REPO_ROOT="$(cd "$SCRIPT_DIR/../.." && pwd)"
DEST="$SCRIPT_DIR/app"

echo "[stage-app] Menyalin $REPO_ROOT -> $DEST (exclude .env/storage/.git/node_modules/vendor/dst.)"
echo "[stage-app] CATATAN: public/thumbnail, public/dokumen, public/images IKUT disalin"
echo "[stage-app]          sengaja -- jadi seed image utk volume kosong (lihat .dockerignore)."

mkdir -p "$DEST"
    # WO-VENDOR-STAGING (temuan lintas-repo, 31/8, dipicu bug sama di sdgs-center):
    # --exclude='vendor' TANPA anchor di sini TERBUKTI membuang public/template/assets/vendor/
    # (ckeditor, datatables, select2, sweetalert2, chart.js -- ~335 berkas ter-commit git,
    # dipakai template admin) -- bukan cuma vendor Composer di root yg dimaksud semula.
    # Ditemukan lewat audit tracked-tree, bukan asumsi "pasti bersih". Exclude lain yg SECARA
    # NIAT root-only kini di-anchor '/xxx' juga (storage/tests/deploy/.idea/.vscode) --
    # diaudit satu per satu, tak ada kecocokan nested selain vendor, tapi anchor tetap
    # dipasang sbg pencegahan (kelas bug yg sama bisa muncul lagi kalau nanti ada berkas baru
    # bernama sama di dalam public/).
    #
    # Exclude di bawah SENGAJA TETAP tanpa anchor (bukan celah): tak ada skenario sah sebuah
    # salinan nested-nya perlu ikut staging (.env* / .git* / node_modules / .claude / .fleet
    # / cache PHPUnit).
rsync -a --delete --delete-excluded \
    --include='.env.example' --exclude='.env' --exclude='.env.*' \
    --exclude='.git' --exclude='.git/' --exclude='.gitignore' \
    --exclude='node_modules' \
    --exclude='.claude' \
    --exclude='.fleet' \
    --exclude='.phpunit.cache' \
    --exclude='.phpunit.result.cache' \
    --exclude='/vendor' \
    --exclude='/storage' \
    --exclude='/tests' \
    --exclude='/deploy' \
    --exclude='/.idea' \
    --exclude='/.vscode' \
    --exclude='/info.php' \
    --exclude='/manluy.txt' \
    --exclude='/miyo.txt' \
    --exclude='/cgi-bin' \
    --exclude='/.well-known' \
    --exclude='/sub-wcu/vendor' --exclude='/sub-wcu/storage' --exclude='/sub-wcu/tests' \
    --exclude='/sub-wcu/.idea' --exclude='/sub-wcu/.vscode' --exclude='/sub-wcu/.well-known' \
    --exclude='/sub-kerjasama/vendor' --exclude='/sub-kerjasama/storage' --exclude='/sub-kerjasama/tests' \
    --exclude='/sub-kerjasama/.idea' --exclude='/sub-kerjasama/.vscode' --exclude='/sub-kerjasama/.well-known' \
    --exclude='/sub-alumni/vendor' --exclude='/sub-alumni/storage' --exclude='/sub-alumni/tests' \
    --exclude='/sub-alumni/.idea' --exclude='/sub-alumni/.vscode' --exclude='/sub-alumni/.well-known' \
    --exclude='/sub-inovasi/vendor' --exclude='/sub-inovasi/storage' --exclude='/sub-inovasi/tests' \
    --exclude='/sub-inovasi/.idea' --exclude='/sub-inovasi/.vscode' --exclude='/sub-inovasi/.well-known' \
    "$REPO_ROOT/" "$DEST/"
    # WO-SEPT-GLOBAL: 4 sub-aplikasi ditambahkan di atas sbg baris EKSPLISIT satu per satu
    # (bukan digenerate lewat loop/command-substitution dalam rsync -- sengaja, demi mudah
    # dibaca/diaudit lurus dari atas ke bawah, bukan demi ringkas). Tiap sub py vendor/
    # storage/tests SENDIRI (folder sibling app induk, bukan modul) -- exclude DI-ANCHOR PER
    # SUB ('/sub-wcu/vendor', bukan 'vendor' polos) krn pola unanchored SUDAH TERBUKTI
    # bermasalah 2x sesi ini (public/template/assets/vendor keduanya, WO-VENDOR-STAGING).
    # node_modules tak perlu diulang per-sub -- baris 'node_modules' tanpa anchor di atas
    # SUDAH mencakup kedalaman berapa pun, termasuk di dalam tiap sub.

echo "[stage-app] Selesai. Cek isi: ls -la $DEST"
