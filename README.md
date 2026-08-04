# SIM UPTD Kementerian Kesehatan


## INSTALASI
- Silahkan clone dari repo https://git.kemkes.go.id/uptd/sim-uptd.git
- Buat branch sendiri dilocal dev
- Buat merge request untuk merge perubahan ke main branch


## MIGRASI DATABASE: 
- Buat database dulu
- Open Terminal / CMD Prompt
- Jalankan 
    - php database/migrate.php --host=[host] --port=[port|default 5432] --database=[database] --user=[user] --password=[password]

## INFORMASI LOGIN : 
Silahkan login dengan menggunakan : 
- Username : sistem
- Password : 12345678

## CHANGE LOG :  

**12/05/2025**  
    - _Penambahan proses migrasi database untuk instalasi_  
**09/06/2026**  
    - _Bug fix tombol delete pengiriman kantong darah pada Pengiriman kantong darah_  
    - _Penambahan pencarian by NIK -> Pencarian data Donor_  
    - _Gagal load data info pendonor di transaksi product release_  
    - _Perbaikan transaksi aftap den master kantong darah_  
    - _Fixing saat login user baru error. masih kapital_  
    - _Penyesuaian permintaan darah_  
    - _Perubahan dan peneysuaian tabel dan api permintaan darah_  
    - _Add validasi data KTP registrasi donor_ 

