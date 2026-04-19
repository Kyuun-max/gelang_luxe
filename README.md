GelangLuxe.id - Deployment Guide
1. Persyaratan Sistem

XAMPP (Apache & MySQL)

PHP Versi 7.4 atau lebih baru.

VSCode.

2. Instalasi Database

Buka http://localhost/phpmyadmin.

Buat database baru bernama gelangluxe.

Import file database/gelangluxe.sql.

3. Konfigurasi XAMPP

Copy folder GelangLuxe ke C:\xampp\htdocs.

Pastikan file .htaccess di dalam folder public/ berisi:
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php?url=$1 [QSA,L]
Jika file .htaccess ini tidak terbaca, pastikan AllowOverride All aktif di config Apache.

4. Setup SSL (HTTPS) Local Untuk memenuhi syarat Superadmin & Checkout Secure:

Buka folder C:\xampp\apache\conf.

Buat sertifikat self-signed via terminal (jika openssl terinstall) atau gunakan makecert.bat bawaan XAMPP (jika ada).

Edit C:\xampp\apache\conf\extra\httpd-vhosts.conf:
<VirtualHost *:443>
    DocumentRoot "C:/xampp/htdocs/GelangLuxe/public"
    ServerName gelangluxe.local
    SSLEngine on
    SSLCertificateFile "conf/ssl.crt/server.crt"
    SSLCertificateKeyFile "conf/ssl.key/server.key"
</VirtualHost>

Tambahkan 127.0.0.1 gelangluxe.local di file C:\Windows\System32\drivers\etc\hosts.

Restart Apache. Akses via https://gelangluxe.local.

5. Fitur Keamanan

Rate Limit: Coba login salah 5x, sistem akan memblokir login selama 1 menit (cek database kolom blocked_until).

2FA: Gunakan Google Authenticator untuk scan QR Code di menu profil Superadmin.







CARA BUAT VIRTUAL HOST

Langkah 1: Edit File "Hosts" Windows
Kita harus menipu Windows agar saat Anda mengetik gelangluxe.com, dia tidak mencari ke internet, tapi mencari ke komputer Anda sendiri (127.0.0.1).

Buka Notepad, tapi KLIK KANAN -> Run as Administrator (Wajib Administrator).

Di Notepad, klik File > Open, lalu buka alamat ini: C:\Windows\System32\drivers\etc\hosts (Jika file tidak terlihat, ubah pilihan di pojok kanan bawah dari "Text Documents" menjadi "All Files").

Tambahkan baris ini di paling bawah:

127.0.0.1       gelangluxe.com

Save (Ctrl+S).

Langkah 2: Edit Config Apache (XAMPP)
Sekarang kita beri tahu XAMPP folder mana yang harus dibuka saat gelangluxe.com diakses.

Buka file ini dengan Notepad biasa: C:\xampp\apache\conf\extra\httpd-vhosts.conf

Pergi ke baris paling bawah, lalu Copy-Paste kode ini:

Apache

<VirtualHost *:80>
    # Email admin (bebas)
    ServerAdmin admin@gelangluxe.com

    # Nama Domain Lokal Anda
    ServerName gelangluxe.com

    # PENTING: Arahkan langsung ke folder PUBLIC
    DocumentRoot "C:/xampp/htdocs/gelangluxe/public"

    # Setting agar .htaccess terbaca (Solusi Error 404)
    <Directory "C:/xampp/htdocs/gelangluxe/public">
        Options Indexes FollowSymLinks MultiViews
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog "logs/gelangluxe-error.log"
    CustomLog "logs/gelangluxe-access.log" common
</VirtualHost>
(Pastikan nama folder gelangluxe sesuai dengan nama folder asli Anda di htdocs).

Save file tersebut.

Langkah 3: Restart Apache
Agar settingan terbaca:

Buka XAMPP Control Panel.

Klik Stop pada Apache.

Tunggu sebentar, lalu klik Start.