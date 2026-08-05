# Deployment Docker SIM UPTD Kementerian Kesehatan

Dokumen ini menjelaskan cara menjalankan SIM UPTD Kementerian Kesehatan menggunakan Docker Compose berdasarkan konfigurasi container yang tersedia di repository.

Dokumentasi ini tidak mengharuskan penambahan salinan file aplikasi/original. Source aplikasi tetap diperoleh dari repository, sedangkan konfigurasi khusus deployment berada pada `Dockerfile`, `compose.yaml`, `.env`, dan folder `docker/`.

## Arsitektur

Deployment terdiri dari dua service:

| Service | Image | Fungsi | Akses |
| --- | --- | --- | --- |
| `app` | Build dari `Dockerfile` | Apache 2.4 dan PHP 8.4 | Port host `8080` secara default |
| `db` | `postgres:18` | Database PostgreSQL | Port host `5433` secara default |

Data PostgreSQL disimpan pada named volume `postgres_data`. Container aplikasi menunggu database berstatus healthy sebelum dijalankan.

## Prasyarat

Pastikan server memiliki:

- Docker Engine yang aktif.
- Docker Compose v2 (`docker compose`).
- Git untuk mengambil dan memperbarui source code.
- Port aplikasi yang tersedia, default `8080`.
- Ruang disk yang cukup untuk image aplikasi, asset repository, dan data PostgreSQL.

Verifikasi instalasi:

```bash
docker --version
docker compose version
```

Semua command berikut dijalankan dari root project, yaitu folder yang berisi `compose.yaml`.

## Environment variable

Docker Compose mendukung variable berikut:

| Variable | Default | Keterangan |
| --- | --- | --- |
| `APP_PORT` | `8080` | Port aplikasi pada host |
| `APP_URL` | URL request | URL publik aplikasi, terutama saat menggunakan domain/reverse proxy |
| `CI_ENV` | `development` | Environment CodeIgniter: `development`, `testing`, atau `production` |
| `PHPINFO_ENABLED` | `false` | Mengaktifkan `/info.php`; gunakan sementara hanya untuk diagnosis |
| `POSTGRES_DB` | `uptd_kemenkes` | Nama database |
| `POSTGRES_USER` | `postgres` | User PostgreSQL |
| `POSTGRES_PASSWORD` | `postgres` | Password PostgreSQL |
| `POSTGRES_PORT` | `5433` | Port PostgreSQL pada host, misalnya untuk TablePlus |

Salin template environment lalu sesuaikan nilainya:

```bash
cp .env.example .env
```

Isi default template:

```dotenv
APP_PORT=8080
APP_URL=https://uptd.example.go.id
CI_ENV=production
PHPINFO_ENABLED=false
POSTGRES_DB=uptd_kemenkes
POSTGRES_USER=uptd_app
POSTGRES_PASSWORD=ganti_dengan_password_yang_kuat
POSTGRES_PORT=5433
```

Jangan commit file `.env` atau membagikan password melalui dokumentasi, log, maupun command line. Batasi permission file agar hanya dapat dibaca user deployment:

```bash
chmod 600 .env
```

Nilai database tersebut otomatis diteruskan ke konfigurasi CodeIgniter melalui `docker/database.php`. Connection group internal seperti `uptd`, `sdm`, `pelayanan`, `farmasi`, `registrasi`, dan `db_laporan` diarahkan ke database PostgreSQL yang sama.

Pastikan `APP_URL` menggunakan URL yang benar-benar diakses pengguna, tanpa path tambahan dan tanpa garis miring di akhir. Contoh: `https://uptd.example.go.id`. Untuk lokal, variable ini boleh dikosongkan agar URL mengikuti request `localhost`.

## Deployment pertama

### 1. Ambil source code

```bash
git clone <repository-url> uptd-kemenkes
cd uptd-kemenkes
```

Jika source code sudah tersedia, masuk langsung ke root project.

### 2. Siapkan environment

Salin `.env.example` menjadi `.env` seperti bagian sebelumnya, lalu sesuaikan port, URL, dan credential. Untuk development lokal, Compose tetap dapat berjalan tanpa `.env` menggunakan nilai default dari `compose.yaml`.

### 3. Build dan jalankan container

```bash
docker compose up --build -d
```

Periksa status:

```bash
docker compose ps
```

Status yang diharapkan:

- `app` berstatus `Up`.
- `db` berstatus `Up (healthy)`.

Periksa versi PHP dan extension utama:

```bash
docker compose exec -T app php -v
docker compose exec -T app php -m
```

Image aplikasi menggunakan PHP 8.4. Extension penting seperti `pgsql`, `pdo_pgsql`, `curl`, `gd`, `intl`, `mbstring`, `ftp`, `calendar`, `sockets`, `xsl`, dan `zip` harus tersedia.

### 4. Jalankan migrasi database

Migrasi wajib dijalankan pada deployment database baru:

```bash
docker compose exec -T app sh -lc \
  'php database/migrate.php \
  --host="$DB_HOST" \
  --port="$DB_PORT" \
  --database="$DB_DATABASE" \
  --user="$DB_USERNAME"'
```

Password tidak perlu ditulis sebagai argumen karena sudah tersedia pada environment `PGPASSWORD` di container aplikasi.

Proses berhasil jika output berakhir dengan:

```text
Migrasi selesai. ~267 file berhasil diproses.
```

Migrasi menggunakan struktur `database/public/v2` dan menjalankan enam fase secara berurutan: tables, constraints, migrations, sequences, functions, lalu seeds. Migrasi dapat dijalankan ulang untuk melanjutkan proses yang sebelumnya berhenti karena operasi SQL dirancang idempoten bila memungkinkan.

### 5. Verifikasi aplikasi

```bash
curl -I http://localhost:8080/main/login
curl -I http://localhost:8080/assets/img/RS_32.png
```

Sesuaikan `8080` dengan `APP_PORT`. Kedua URL tersebut harus memberikan HTTP `200`. Nama asset bersifat case-sensitive di Linux; gunakan `RS_32.png`, bukan `rs_32.png`.

Aplikasi kemudian dapat dibuka melalui:

```text
http://<alamat-server>:<APP_PORT>
```

## Operasional harian

Menampilkan status container:

```bash
docker compose ps
```

Menampilkan log aplikasi:

```bash
docker compose logs -f --tail=200 app
```

Menampilkan log database:

```bash
docker compose logs -f --tail=200 db
```

Menghentikan service tanpa menghapus data database:

```bash
docker compose down
```

Menjalankan kembali service:

```bash
docker compose up -d
```

Restart aplikasi saja:

```bash
docker compose restart app
```

## Update aplikasi

Sebelum update, buat backup database. Setelah itu:

```bash
git pull
docker compose up --build -d
docker compose ps
```

Source code disalin ke image saat build. Karena itu, perubahan source tidak diterapkan hanya dengan `docker compose restart`; image aplikasi harus dibangun ulang.

Jika update hanya menambahkan tabel, function, sequence, atau data awal baru, jalankan kembali command migrasi setelah container aktif. Periksa output migrasi dan log aplikasi sebelum membuka akses pengguna.

Perubahan definisi `CREATE TABLE` pada dump SQL tidak otomatis mengubah tabel yang sudah ada. Untuk database yang berisi data penting, gunakan migrasi incremental `ALTER TABLE` yang telah ditinjau dan diuji. Jangan menghapus volume production hanya untuk mengikuti perubahan schema.

Setelah update, verifikasi minimal:

- Halaman `/main/login` dapat dibuka.
- Login berhasil.
- `/administrasi/mst/mst_user` memberikan HTTP `200` tanpa redirect berulang.
- `/uptd/trans_reg_donor` dan `/uptd/trans_aftap` dapat dibuka.
- Endpoint API tanpa token memberikan HTTP `403`, bukan HTTP `500`.

## Reset database dan migrasi ulang

Bagian ini hanya digunakan jika seluruh data lama memang boleh dihapus, misalnya untuk development atau instalasi ulang. Command berikut menghapus named volume PostgreSQL beserta seluruh isi database dan tidak dapat dipulihkan tanpa backup:

```bash
docker compose down --volumes
docker compose up --build -d
docker compose exec -T app sh -lc \
  'php database/migrate.php \
  --host="$DB_HOST" \
  --port="$DB_PORT" \
  --database="$DB_DATABASE" \
  --user="$DB_USERNAME"'
```

Jangan menjalankan `docker compose down --volumes` pada production kecuali penghapusan data sudah disetujui dan backup telah diverifikasi.

## Backup dan restore database

### Backup

```bash
mkdir -p backups
docker compose exec -T db sh -c \
  'pg_dump -U "$POSTGRES_USER" -Fc "$POSTGRES_DB"' \
  > "backups/uptd_kemenkes_$(date +%Y%m%d_%H%M%S).dump"
```

Pastikan file backup tidak kosong:

```bash
ls -lh backups/
```

Simpan backup di storage terpisah dari server Docker.

### Restore

Restore menimpa atau menambahkan data pada database tujuan. Pastikan target database benar dan buat backup terbaru sebelum menjalankannya.

```bash
docker compose exec -T db sh -c \
  'pg_restore -U "$POSTGRES_USER" -d "$POSTGRES_DB" --clean --if-exists' \
  < backups/nama_backup.dump
```

Setelah restore:

```bash
docker compose restart app
docker compose logs --tail=100 app
```

## Data persisten

Konfigurasi saat ini mempersistenkan PostgreSQL melalui volume `postgres_data`.

Perintah berikut **tidak menghapus** volume database:

```bash
docker compose down
```

Jangan menggunakan opsi `--volumes` pada server yang memiliki data penting kecuali memang bermaksud menghapus seluruh volume database.

Folder `uploads`, `tmp_mount`, `tmp`, dan session PHP saat ini berada di filesystem container aplikasi. Konsekuensinya:

- File upload dapat hilang ketika container dibuat ulang.
- Session login dapat hilang setelah restart atau recreate container.
- File report sementara tidak dijamin persisten.

Sebelum production digunakan untuk menyimpan upload permanen, tambahkan persistent volume atau bind mount untuk folder yang benar-benar digunakan oleh fitur terkait dan siapkan strategi backup-nya.
