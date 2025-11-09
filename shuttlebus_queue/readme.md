# 🚌 Sistem Antrian Shuttle Bus - PHP + MySQL

Sistem manajemen antrian shuttle bus berbasis web dengan monitoring real-time menggunakan PHP, MySQL, HTML, CSS, dan JavaScript.

## ✨ Fitur Utama

- ✅ Pengambilan nomor antrian otomatis
- ✅ Monitoring status antrian real-time (AJAX polling)
- ✅ Notifikasi otomatis saat antrian dipanggil
- ✅ Panel admin untuk manajemen antrian
- ✅ Statistik antrian real-time
- ✅ Responsive design (mobile-friendly)
- ✅ Sound notification
- ✅ Visual notification (modal popup)

## 🛠️ Teknologi

- **Backend**: PHP 7.4+
- **Database**: MySQL (MariaDB)
- **Frontend**: HTML5, CSS3, JavaScript (Vanilla)
- **Server**: Apache (XAMPP)
- **Icons**: Font Awesome 6

## 📋 Persyaratan Sistem

- XAMPP 7.4 atau lebih baru
- PHP 7.4+
- MySQL 5.7+ atau MariaDB 10.3+
- Web Browser modern (Chrome, Firefox, Edge, Safari)

## 🚀 Cara Instalasi

### 1. Install XAMPP

Download dan install XAMPP dari [https://www.apachefriends.org](https://www.apachefriends.org)

### 2. Clone/Download Project
```bash
# Clone repository (jika menggunakan Git)
git clone <repository-url>

# Atau download dan extract file ZIP ke folder htdocs
```

### 3. Pindahkan Project ke htdocs
```
C:\xampp\htdocs\shuttlebus_queue\
```

### 4. Buat Database

1. Buka XAMPP Control Panel
2. Start **Apache** dan **MySQL**
3. Buka browser, akses `http://localhost/phpmyadmin`
4. Klik tab **Import**
5. Pilih file `database/shuttlebus.sql`
6. Klik **Go** untuk import

**ATAU** jalankan SQL berikut di phpMyAdmin:
```sql
CREATE DATABASE shuttlebus;
USE shuttlebus;

CREATE TABLE queue (
  id INT(11) NOT NULL AUTO_INCREMENT,
  number INT(11) NOT NULL,
  name VARCHAR(100) NOT NULL,
  phone VARCHAR(20) DEFAULT NULL,
  status ENUM('waiting','called','done') NOT NULL DEFAULT 'waiting',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  called_at TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY number (number)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### 5. Konfigurasi Database (Opsional)

Jika menggunakan konfigurasi database yang berbeda, edit file `db_connect.php`:
```php
define('DB_HOST', 'localhost');     // Host database
define('DB_USER', 'root');          // Username database
define('DB_PASS', '');              // Password database
define('DB_NAME', 'shuttlebus');    // Nama database
```

### 6. Jalankan Aplikasi

Buka browser dan akses:
```
http://localhost/shuttlebus_queue/
```

## 📂 Struktur Project
```
shuttlebus_queue/
│
├── index.php              # Halaman ambil nomor antrian (User)
├── status.php             # Halaman monitoring status (User)
├── admin.php              # Panel admin
├── call.php               # API panggil antrian
├── get_status.php         # API cek status antrian
├── get_queue.php          # API daftar antrian
├── reset.php              # API reset antrian
├── db_connect.php         # Koneksi database
│
├── assets/
│   ├── css/
│   │   └── style.css      # Stylesheet
│   ├── js/
│   │   ├── main.js        # Script user (monitoring)
│   │   └── admin.js       # Script admin
│   └── img/
│       └── logo.png       # Logo (opsional)
│
└── database/
    └── shuttlebus.sql     # File SQL database
```

## 🎯 Cara Penggunaan

### Untuk Penumpang/User

1. **Ambil Nomor Antrian**
   - Buka: `http://localhost/shuttlebus_queue/`
   - Isi nama lengkap (wajib)
   - Isi nomor telepon (opsional)
   - Klik "Ambil Nomor Antrian"
   - Simpan nomor antrian yang diberikan

2. **Cek Status Antrian**
   - Buka: `http://localhost/shuttlebus_queue/status.php`
   - Masukkan nomor antrian
   - Klik "Cari"
   - Sistem akan monitoring otomatis setiap 3 detik
   - Notifikasi muncul saat antrian dipanggil

### Untuk Admin/Operator

1. **Buka Panel Admin**
   - Akses: `http://localhost/shuttlebus_queue/admin.php`

2. **Lihat Daftar Antrian**
   - Daftar antrian menunggu ditampilkan di tabel
   - Data refresh otomatis setiap 5 detik

3. **Panggil Antrian**
   - Klik tombol "Panggil" pada nomor antrian
   - Konfirmasi panggilan
   - Status berubah menjadi "Dipanggil"
   - User akan menerima notifikasi otomatis

4. **Reset Antrian**
   - Klik tombol "Reset Semua Antrian"
   - Ketik "RESET" untuk konfirmasi
   - Semua data antrian akan dihapus

## 🔌 API Endpoints

### 1. Ambil Nomor Antrian
- **File**: `index.php`
- **Method**: POST
- **Parameters**: `name`, `phone` (optional)

### 2. Cek Status Antrian
- **File**: `get_status.php`
- **Method**: GET
- **Parameters**: `number`
- **Response**: JSON
```json
{
  "success": true,
  "data": {
    "id": 1,
    "number": 1,
    "name": "John Doe",
    "status": "waiting",
    "created_at": "2024-01-01 10:00:00",
    "called_at": null
  },
  "waiting_list": [...]
}
```

### 3. Panggil Antrian
- **File**: `call.php`
- **Method**: POST
- **Parameters**: `id`
- **Response**: JSON
```json
{
  "success": true,
  "message": "Antrian berhasil dipanggil"
}
```

### 4. Daftar Antrian
- **File**: `get_queue.php`
- **Method**: GET
- **Response**: HTML Table

### 5. Reset Antrian
- **File**: `reset.php`
- **Method**: POST
- **Parameters**: `confirm` (value: "RESET")
- **Response**: JSON

## ⚙️ Konfigurasi

### Mengubah Interval Polling

Edit file `assets/js/main.js`:
```javascript
// Default: 3 detik (3000 ms)
monitoringInterval = setInterval(checkStatus, 3000);

// Ubah menjadi 5 detik
monitoringInterval = setInterval(checkStatus, 5000);
```

Edit file `assets/js/admin.js`:
```javascript
// Default: 5 detik (5000 ms)
refreshInterval = setInterval(refreshQueue, 5000);
```

### Mengubah Warna Tema

Edit file `assets/css/style.css`:
```css
:root {
    --primary-color: #2563eb;    /* Biru */
    --success-color: #10b981;    /* Hijau */
    --danger-color: #ef4444;     /* Merah */
    /* Ubah sesuai keinginan */
}
```

## 🐛 Troubleshooting

### Database Connection Error

**Error**: `Koneksi database gagal`

**Solusi**:
1. Pastikan MySQL/MariaDB running di XAMPP
2. Cek konfigurasi di `db_connect.php`
3. Pastikan database `shuttlebus` sudah dibuat
4. Cek username dan password database

### Antrian Tidak Muncul

**Solusi**:
1. Cek console browser (F12) untuk error JavaScript
2. Pastikan file `get_queue.php` bisa diakses
3. Cek permission folder dan file
4. Clear browser cache

### Notifikasi Tidak Muncul

**Solusi**:
1. Pastikan browser mengizinkan notification
2. Cek console browser untuk error
3. Pastikan JavaScript enabled
4. Test dengan browser berbeda

### AJAX Not Working

**Solusi**:
1. Pastikan mod_rewrite Apache enabled
2. Cek `.htaccess` jika menggunakan
3. Pastikan URL path benar
4. Cek CORS settings jika deploy ke server lain

## 🔒 Security Notes

### Untuk Production

1. **Ganti Database Password**
```php
define('DB_PASS', 'password_yang_kuat');
```

2. **Tambahkan Autentikasi Admin**
```php
// Tambahkan session dan login system
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}
```

3. **Enable HTTPS**
```apache
# .htaccess
RewriteEngine On
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
```

4. **Batasi Akses Admin**
```apache
# .htaccess untuk folder admin
AuthType Basic
AuthName "Admin Area"
AuthUserFile /path/to/.htpasswd
Require valid-user
```

5. **Prepared Statements**
Sudah diimplementasi di semua query untuk mencegah SQL Injection

6. **Input Sanitization**
Fungsi `clean_input()` sudah tersedia di `db_connect.php`

## 📊 Database Schema

### Table: queue

| Column     | Type                          | Description                |
|------------|-------------------------------|----------------------------|
| id         | INT(11) AUTO_INCREMENT        | Primary Key                |
| number     | INT(11) UNIQUE                | Nomor antrian              |
| name       | VARCHAR(100)                  | Nama penumpang             |
| phone      | VARCHAR(20) NULL              | Nomor telepon (opsional)   |
| status     | ENUM('waiting','called','done')| Status antrian            |
| created_at | TIMESTAMP DEFAULT NOW()       | Waktu antrian dibuat       |
| called_at  | TIMESTAMP NULL                | Waktu antrian dipanggil    |

## 🧪 Testing

### Manual Testing

1. **Test Ambil Antrian**
   - Buka `index.php`
   - Isi form dan submit
   - Cek nomor antrian muncul

2. **Test Monitoring**
   - Buka `status.php`
   - Input nomor antrian
   - Biarkan halaman terbuka

3. **Test Admin Panel**
   - Buka `admin.php`
   - Klik "Panggil" pada antrian
   - Cek apakah status berubah

4. **Test Notifikasi**
   - Buka 2 tab: `status.php` (user) dan `admin.php`
   - Panggil antrian dari admin
   - Cek notifikasi muncul di tab user

### Browser Compatibility

- ✅ Chrome 90+
- ✅ Firefox 88+
- ✅ Edge 90+
- ✅ Safari 14+
- ✅ Opera 76+

## 🚀 Performance Tips

1. **Gunakan Index Database**
```sql
CREATE INDEX idx_status ON queue(status);
CREATE INDEX idx_number ON queue(number);
```

2. **Batasi Jumlah Data**
```sql
-- Hapus data lama (>7 hari)
DELETE FROM queue WHERE created_at < DATE_SUB(NOW(), INTERVAL 7 DAY);
```

3. **Enable Caching**
```php
// Di awal file PHP
header("Cache-Control: max-age=10");
```

4. **Compress Assets**
- Minify CSS dan JavaScript
- Optimize images

## 📱 Mobile Optimization

Sistem sudah responsive dan mobile-friendly:
- Touch-friendly buttons
- Readable text sizes
- Optimized layouts
- Fast loading

## 🔄 Future Improvements

- [ ] Login system untuk admin
- [ ] Multi-shuttle support
- [ ] QR Code untuk nomor antrian
- [ ] SMS notification integration
- [ ] Export data ke Excel/PDF
- [ ] Dashboard analytics
- [ ] Multi-language support
- [ ] Dark mode
- [ ] PWA (Progressive Web App)
- [ ] WebSocket untuk real-time update

## 📝 Changelog

### Version 1.0.0 (2024-01-01)
- Initial release
- Basic queue management
- AJAX polling for real-time updates
- Admin panel
- Responsive design

## 🤝 Contributing

Kontribusi sangat diterima! Silakan:

1. Fork repository
2. Buat branch baru (`git checkout -b feature/AmazingFeature`)
3. Commit perubahan (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buat Pull Request

## 📄 License

Project ini dibuat untuk keperluan pembelajaran dan dapat digunakan secara bebas.

## 👨‍💻 Developer

Dibuat dengan ❤️ menggunakan PHP, MySQL, dan JavaScript

## 📞 Support

Jika ada pertanyaan atau masalah:
- Buat issue di repository
- Email: support@shuttlebus.com

## 🎓 Learning Resources

- [PHP Documentation](https://www.php.net/docs.php)
- [MySQL Documentation](https://dev.mysql.com/doc/)
- [JavaScript MDN](https://developer.mozilla.org/en-US/docs/Web/JavaScript)
- [AJAX Tutorial](https://www.w3schools.com/xml/ajax_intro.asp)

---

**Selamat Menggunakan! 🚀**

Jangan lupa ⭐ Star repository ini jika bermanfaat!
```

---

## 🎉 **SISTEM LENGKAP!**

### 📦 Cara Setup Cepat:

1. **Copy semua file** ke `C:\xampp\htdocs\shuttlebus_queue\`

2. **Struktur folder harus seperti ini:**
```
C:\xampp\htdocs\shuttlebus_queue\
├── index.php
├── status.php
├── admin.php
├── call.php
├── get_status.php
├── get_queue.php
├── reset.php
├── db_connect.php
├── assets\
│   ├── css\
│   │   └── style.css
│   └── js\
│       ├── main.js
│       └── admin.js
├── database\
│   └── shuttlebus.sql
└── README.md