# SIMETRISS TRANS 

INSTALASI
- Silahkan clone dari repo https://git.kemkes.go.id/uptd/sim-uptd.git
- Buat branch sendiri dilocal dev
- Buat merge request untuk merge perubahan ke main branch


Migrasi database : 
- Buat database dulu
- Open Terminal / CMD Prompt
- Jalankan 
    1. php database/migrate.php 
    2. php database/migrate.php --host=[host] --port=[port|default 5432] --database=[database] --user=[user] --password=[password]

Informasi login : 
- Username : sistem
- Password : 12345678

Change log : 
12/05/2025
    - Penambahan proses migrasi database untuk instalasi