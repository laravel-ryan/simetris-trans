
## Troubleshooting

### Port sudah digunakan

Gejala:

```text
Bind for 0.0.0.0:8080 failed: port is already allocated
```

Ganti port pada `.env`, misalnya:

```dotenv
APP_PORT=8081
```

Kemudian jalankan:

```bash
docker compose up -d
```

### Database belum healthy

```bash
docker compose ps
docker compose logs --tail=200 db
```

Pastikan disk tidak penuh dan nilai `POSTGRES_DB`, `POSTGRES_USER`, serta `POSTGRES_PASSWORD` konsisten. Perubahan credential pada `.env` tidak mengubah credential database yang sudah tersimpan pada volume lama.

### Aplikasi gagal terhubung ke database

```bash
docker compose exec -T app sh -lc \
  'PGPASSWORD="$DB_PASSWORD" psql \
  -h "$DB_HOST" \
  -p "$DB_PORT" \
  -U "$DB_USERNAME" \
  -d "$DB_DATABASE" \
  -c "SELECT 1"'
```

Jika koneksi berhasil, output akan menampilkan nilai `1`.

### Aplikasi menghasilkan HTTP 500

```bash
docker compose logs --tail=200 app
docker compose exec -T app php -v
docker compose exec -T app php -m
```

Library legacy tertentu masih memiliki masalah kompatibilitas PHP 8.4. Jika error hanya muncul pada fitur barcode, Forecast, atau SNAP BI, periksa stack trace karena masalah tersebut terpisah dari startup Docker.

### Akses PHP info

Endpoint `info.php` hanya digunakan untuk membandingkan versi, konfigurasi, dan extension PHP container dengan server referensi internal `http://10.100.254.158/info.php`. File diagnostik ini bersifat lokal dan tidak perlu ditambahkan sebagai file original/source ke repository.

Jika `info.php` tersedia pada environment lokal, aktifkan sementara melalui `.env`:

```dotenv
PHPINFO_ENABLED=true
```

Terapkan perubahan dan buka endpoint:

```bash
docker compose up -d --force-recreate app
```

```text
http://localhost:8080/info.php
```

Sesuaikan `8080` dengan nilai `APP_PORT`. Setelah pemeriksaan selesai, ubah kembali `PHPINFO_ENABLED=false` lalu recreate container aplikasi. Jangan aktifkan endpoint ini pada production karena output-nya menampilkan detail konfigurasi server.

### Too many redirects setelah login

Pastikan container menggunakan `docker/config.php` terbaru dan telah di-build ulang:

```bash
docker compose up --build -d app
```

Konfigurasi tersebut menggunakan nama cookie `uptd_kemenkes_session` dengan `Path=/`, sehingga session dari `/main/login` juga dikirim ke `/administrasi` dan `/uptd`. Jika domain atau protokol deployment berubah, pastikan `APP_URL` sesuai lalu hapus cookie lama untuk domain tersebut dan login kembali.

### Asset memberikan HTTP 404 di Docker

Filesystem Linux bersifat case-sensitive. Pastikan nama pada URL sama persis dengan nama file di repository. Contoh yang benar:

```text
/assets/img/RS_32.png
```

### Memeriksa respons dari dalam container

Gunakan cara ini jika port host tidak dapat diakses dari terminal tertentu:

```bash
docker compose exec -T app curl -I http://127.0.0.1/
```

## Catatan production

Konfigurasi saat ini berhasil menjalankan aplikasi, tetapi belum boleh dianggap production-ready tanpa penyesuaian berikut:

- Ganti credential default dengan secret yang kuat.
- Atur `CI_ENV=production` pada `.env`.
- Letakkan aplikasi di belakang reverse proxy HTTPS.
- Batasi akses port dan database melalui firewall.
- Persistenkan dan backup file upload yang dibutuhkan.
- Tentukan strategi session untuk restart dan lebih dari satu replica.
- Atur rotasi log dan monitoring kapasitas disk.
- Uji fitur integrasi eksternal, printer, file sharing, dan jaringan internal rumah sakit.
- Pastikan `PHPINFO_ENABLED=false`; jangan publikasikan `info.php` pada production.
- Perbaiki library legacy yang tidak kompatibel dengan PHP 8.4 sebelum fitur terkait digunakan.

## Checklist deployment production

- File `.env` tersedia di server, permission dibatasi, tidak masuk Git, dan tidak disalin ke image.
- `CI_ENV=production` dan `PHPINFO_ENABLED=false`.
- Credential database menggunakan secret yang kuat dan berbeda dari nilai contoh.
- `APP_URL` sesuai domain HTTPS yang digunakan pengguna.
- `docker compose config --quiet` selesai tanpa error.
- Service database berstatus `healthy` dan service aplikasi berstatus `Up`.
- Migrasi selesai tanpa error dan jumlah object database telah diverifikasi.
- Halaman login serta asset utama memberikan HTTP `200`.
- Alur login dan halaman transaksi utama telah diuji dengan akun non-administrator bila tersedia.
- Backup database terbaru berhasil dibuat dan prosedur restore telah diuji.

## File terkait

- `compose.yaml`: definisi service aplikasi dan database.
- `Dockerfile`: image Apache/PHP beserta extension PHP.
- `docker/apache.conf`: konfigurasi Apache dan pembatasan folder internal.
- `docker/php.ini`: konfigurasi PHP container.
- `docker/config.php`: konfigurasi URL aplikasi dan cookie session CodeIgniter untuk runtime Docker.
- `docker/database.php`: konfigurasi PostgreSQL serta pemetaan connection group internal.
- `.dockerignore`: file yang tidak dimasukkan ke build context.
