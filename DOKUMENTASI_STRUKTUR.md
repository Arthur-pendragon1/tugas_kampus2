# 📚 DOKUMENTASI STRUKTUR APLIKASI HELPDESK IT KAMPUS

## 🏗️ STRUKTUR FOLDER BARU (REFACTORED)

```
sks1/
├── index.php                           # Entry point aplikasi (Router)
│
├── config/
│   ├── database.php                   # Konfigurasi database
│   ├── constants.php                  # Konstanta aplikasi
│   └── functions.php                  # Helper functions global
│
├── controllers/
│   ├── AuthController.php            # Logika login/logout
│   ├── DashboardController.php        # Logika dashboard
│   ├── UserController.php             # Logika pengguna
│   ├── TekniusiController.php         # Logika teknisi
│   ├── TicketController.php           # Logika tiket
│   └── ReportController.php           # Logika laporan
│
├── models/
│   ├── Database.php                   # Database connection
│   ├── User.php                       # Model pengguna
│   ├── Ticket.php                     # Model tiket
│   ├── Teknisi.php                    # Model teknisi
│   ├── Category.php                   # Model kategori
│   ├── Location.php                   # Model lokasi
│   └── Device.php                     # Model perangkat
│
├── routes/
│   └── web.php                        # Route definitions
│
├── views/
│   ├── layouts/
│   │   ├── app.php                   # Master layout (wrapper)
│   │   ├── navbar.php                # Navigation bar
│   │   ├── sidebar.php               # Sidebar menu
│   │   └── footer.php                # Footer
│   │
│   ├── pages/
│   │   ├── dashboard.php             # Dashboard page
│   │   │
│   │   ├── users/
│   │   │   ├── index.php            # Daftar pengguna
│   │   │   ├── create.php           # Form tambah pengguna
│   │   │   ├── edit.php             # Form edit pengguna
│   │   │   └── detail.php           # Detail pengguna
│   │   │
│   │   ├── technicians/
│   │   │   ├── index.php            # Daftar teknisi
│   │   │   ├── create.php           # Form tambah teknisi
│   │   │   └── edit.php             # Form edit teknisi
│   │   │
│   │   ├── tickets/
│   │   │   ├── index.php            # Daftar semua tiket
│   │   │   ├── create.php           # Form buat tiket baru
│   │   │   ├── detail.php           # Detail tiket
│   │   │   └── my-tickets.php        # Tiket milik saya
│   │   │
│   │   ├── locations/
│   │   │   ├── index.php            # Daftar lokasi
│   │   │   ├── create.php           # Form tambah lokasi
│   │   │   └── edit.php             # Form edit lokasi
│   │   │
│   │   ├── categories/
│   │   │   ├── index.php            # Daftar kategori
│   │   │   ├── create.php           # Form tambah kategori
│   │   │   └── edit.php             # Form edit kategori
│   │   │
│   │   ├── devices/
│   │   │   ├── index.php            # Daftar perangkat
│   │   │   ├── create.php           # Form tambah perangkat
│   │   │   └── edit.php             # Form edit perangkat
│   │   │
│   │   └── reports/
│   │       ├── index.php            # Laporan
│   │       └── detail.php           # Detail laporan
│   │
│   └── components/
│       ├── alert.php                # Alert component
│       ├── breadcrumb.php           # Breadcrumb component
│       ├── modal.php                # Modal template
│       ├── pagination.php           # Pagination component
│       └── form-group.php           # Form group wrapper
│
├── assets/
│   ├── css/
│   │   ├── styles.css              # Main stylesheet
│   │   ├── utilities.css           # Utility classes
│   │   └── responsive.css          # Responsive design
│   │
│   ├── js/
│   │   ├── app.js                  # Main application script
│   │   ├── form-validation.js      # Form validation
│   │   └── datatable-config.js     # DataTable configuration
│   │
│   └── images/
│       ├── logo.png
│       └── icons/
│
├── uploads/
│   ├── avatars/                     # Avatar pengguna
│   ├── attachments/                 # Lampiran tiket
│   └── reports/                     # File laporan
│
├── database/
│   ├── schema.sql                   # Database schema
│   └── seeder.sql                   # Sample data
│
├── helper/
│   ├── functions.php                # Global helper functions
│   └── constants.php                # Global constants
│
├── .gitignore
├── README.md
└── DOKUMENTASI.md
```

---

## 🔄 ALUR ROUTING & STRUKTUR HALAMAN

### Contoh Alur: Membuka Halaman Daftar Pengguna

```
1. User klik menu "Pengguna" di sidebar
   ↓
2. URL → index.php?route=master/user
   ↓
3. index.php memanggil routes/web.php untuk parse route
   ↓
4. Router menjalankan UserController@index()
   ↓
5. UserController mengambil data dari UserModel
   ↓
6. Mengirim data ke views/pages/users/index.php
   ↓
7. views/pages/users/index.php me-render dengan layout app.php
   ↓
8. app.php menginclude: navbar.php, sidebar.php, footer.php
   ↓
9. Halaman lengkap dikirim ke browser
```

---

## 📄 TEMPLATE HALAMAN STANDAR

Setiap halaman harus mengikuti struktur ini:

```php
<?php
/**
 * File: views/pages/[feature]/[action].php
 * Description: [Deskripsi halaman]
 * Path: /index.php?route=[feature]/[action]
 * Role: [Siapa yang boleh akses]
 */

if (!session_id()) session_start();

// Check auth
if (empty($_SESSION['user'])) {
    header('Location: index.php?route=auth/login');
    exit;
}

// Setup page variables
$title = 'Judul Halaman';
$breadcrumbs = ['Parent', 'Current'];
$pageClass = 'page-identifier';

$headerAction = '<button class="btn btn-primary">Aksi</button>';

// Page logic
$data = [];

// Render content
$content = ob_get_clean() . <<<'HTML'

<!-- HTML Content di sini -->

HTML;

// Load layout
require_once __DIR__ . '/../../layouts/app.php';
?>
```

---

## 📋 COPYWRITING GUIDELINES - BAHASA INDONESIA PROFESIONAL

### Judul Halaman
- ✅ **Baik**: "Kelola Pengguna" (Jelas, singkat, action-oriented)
- ❌ **Buruk**: "Manajemen Data User Sistem Aplikasi Helpdesk IT"

### Label Input
- ✅ **Baik**: "Nama Lengkap" atau "Nomor Telepon"
- ❌ **Buruk**: "Masukkan nama user Anda di sini"

### Placeholder Text
- ✅ **Baik**: `placeholder="contoh@kampus.id"`
- ❌ **Buruk**: `placeholder="Silakan masukkan data Anda"`

### Tombol
- ✅ **Baik**: "Simpan Pengguna", "Kirim Tiket", "Hapus"
- ❌ **Buruk**: "Submit", "OK", "Proses Data"

### Pesan Sukses
- ✅ **Baik**: "Data pengguna berhasil disimpan"
- ❌ **Buruk**: "Success! Data has been saved successfully"

### Pesan Error
- ✅ **Baik**: "Email sudah digunakan. Silakan gunakan email lain"
- ❌ **Buruk**: "Email is already in use"

### Pesan Konfirmasi
- ✅ **Baik**: "Apakah Anda yakin ingin menghapus pengguna ini? Tindakan ini tidak dapat dibatalkan."
- ❌ **Buruk**: "Delete?"

### Form Helper Text
- ✅ **Baik**: "Format: 08xx xxxx xxxx"
- ❌ **Buruk**: "Input phone number format"

---

## 🎨 CSS UTILITIES & CLASSES

### Alert Classes
```html
<!-- Success -->
<div class="alert alert-success">✓ Data berhasil disimpan</div>

<!-- Danger -->
<div class="alert alert-danger">✗ Terjadi kesalahan</div>

<!-- Info -->
<div class="alert alert-info">ℹ Informasi penting</div>

<!-- Warning -->
<div class="alert alert-warning">⚠ Perhatian</div>
```

### Badge Classes
```html
<!-- Status Active -->
<span class="badge bg-success">Aktif</span>

<!-- Status Inactive -->
<span class="badge bg-secondary">Nonaktif</span>

<!-- Role Admin -->
<span class="badge bg-danger">Administrator</span>

<!-- Priority High -->
<span class="badge bg-warning">Tinggi</span>
```

### Button Classes
```html
<!-- Primary Action -->
<button class="btn btn-primary">Simpan</button>

<!-- Secondary Action -->
<button class="btn btn-secondary">Batal</button>

<!-- Danger Action -->
<button class="btn btn-danger">Hapus</button>

<!-- Outline Style -->
<button class="btn btn-outline-secondary">Kembali</button>
```

---

## 🔐 ROLE & PERMISSION MAPPING

| Menu | Admin | Teknisi | User |
|------|-------|---------|------|
| Dasbor | ✓ | ✓ | ✓ |
| **Data Master** | | | |
| - Pengguna | ✓ | ✗ | ✗ |
| - Teknisi | ✓ | ✗ | ✗ |
| - Lokasi | ✓ | ✗ | ✗ |
| - Kategori | ✓ | ✗ | ✗ |
| - Perangkat | ✓ | ✓ | ✗ |
| **Tiket** | | | |
| - Buat Tiket | ✓ | ✓ | ✓ |
| - Semua Tiket | ✓ | ✓ | ✗ |
| - Tiket Saya | ✓ | ✓ | ✓ |
| **Laporan** | ✓ | ✓ | ✗ |
| **Pengaturan** | ✓ | ✗ | ✗ |
| **Profil Saya** | ✓ | ✓ | ✓ |

---

## 🚀 LANGKAH IMPLEMENTASI BERTAHAP

### Phase 1: Setup Layout (Sudah Selesai)
- [x] Buat folder struktur
- [x] Buat layout files (app.php, navbar, sidebar, footer)
- [x] Setup routing system

### Phase 2: Implementasi Pages (Sedang Berjalan)
- [x] Dashboard page
- [x] Users: List, Create
- [ ] Users: Edit, Detail
- [x] Tickets: Create
- [ ] Tickets: List, Detail
- [ ] Locations: List, Create, Edit
- [ ] Categories: List, Create, Edit
- [ ] Devices: List, Create, Edit
- [ ] Reports: List, Detail

### Phase 3: Enhancement
- [ ] Form validation
- [ ] File upload
- [ ] Search & Filter
- [ ] Export to PDF
- [ ] Email notifications

### Phase 4: Security & Optimization
- [ ] CSRF protection
- [ ] Input sanitization
- [ ] Performance optimization
- [ ] Caching

---

## 📝 NOTES PENTING

1. **DRY Principle**: Gunakan `require_once` untuk menghindari duplikasi kode
2. **Responsive**: Semua halaman harus responsive di mobile (< 480px)
3. **Accessibility**: Gunakan semantic HTML dan ARIA labels
4. **Performance**: Minimal request ke database
5. **Security**: Always sanitize & validate input
6. **Consistency**: Ikuti naming convention yang sama
7. **Copywriting**: Gunakan bahasa Indonesia yang profesional dan ramah pengguna

---

**Last Updated**: 2024-07-27
**Version**: 1.0
**Author**: Development Team
