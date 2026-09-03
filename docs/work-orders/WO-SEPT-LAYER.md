# WO-SEPT-LAYER — pecah layer COPY 858 MB agar lolos registry DTI

Repo: `global-unand/`. Fakta lapangan (VM 10.250.30.73, 3 Sep):
`docker push global-unand:v2` ditolak registry dengan HTTP 500 berulang pada SATU
layer (id 34e2648cd374, 765 MB terkompresi). `docker history` menunjukkan layer
itu = `COPY app/ /var/www/html/` (858 MB). Layer 371 MB (RUN composer loop)
LOLOS. Kesimpulan: registry DTI punya batas per-layer di antara 371–765 MB
(kemungkinan proxy/disk); kita tidak menunggu DTI — pecah layernya.

## Tugas
1. Dockerfile: ganti satu `COPY app/ /var/www/html/` menjadi beberapa COPY
   terpisah — minimal: root app (tanpa sub-*), lalu satu COPY per sub
   (sub-wcu, sub-kerjasama, sub-alumni, sub-inovasi). Kalau ada satu sub yang
   sendirian > 300 MB (cek `du -sh` per folder staging, terutama folder
   upload/public), pecah lagi per sub-folder besar. Target: TIDAK ADA layer
   > 300 MB (ukuran `docker history`, karena kompresi push biasanya lebih
   kecil dari itu). Tidak ada perubahan isi/perilaku aplikasi.
2. Bukti: `docker history <image> --format "{{.Size}}\t{{.CreatedBy}}"` di
   laporan, semua layer < 300 MB.
3. Smoke ulang singkat via container (/, /sub-wcu, /sub-alumni 200 —
   sub-kerjasama/inovasi boleh 500 karena API vendor, seperti WO-SEPT-GLOBAL).
4. Tag tetap `global-unand:v2` (isi identik, hanya susunan layer), timpa
   `%TEMP%\global-unand-v2.tar`, laporkan ukuran byte baru.
5. Commit. Catat di PUSH-REGISTRY-GLOBAL.md: batas layer registry DTI.

## DoD
- history semua layer < 300 MB; smoke lolos; tar baru + ukuran + commit.
