# 🎯 SISTEM HELPDESK IT KAMPUS

**Versi:** 2.0  
**Last Updated:** 2026-07-28  
**Status:** ✅ Siap untuk GitHub

> Sistem manajemen tiket helpdesk kampus yang dibangun dengan PHP Native dan Bootstrap.

---

## 📌 Kontak
- Email: rifqirifky2@gmail.com

---

## 📖 Daftar Isi

1. [Deskripsi](#deskripsi)
2. [Quick Start](#quick-start)
3. [Struktur Proyek](#struktur-proyek)
4. [Fitur Utama](#fitur-utama)
5. [Kontribusi](#kontribusi)
6. [Keamanan](#keamanan)
7. [Lisensi](#lisensi)

---

## � Deskripsi

Aplikasi ini adalah sistem helpdesk IT kampus yang mendukung pembuatan tiket, manajemen teknisi, pelaporan, dan manajemen data pengguna.

## 🚀 Quick Start

### Setup Awal
```bash
1. Salin folder `sks1` ke `C:\xampp\htdocs\`
2. Buka `http://localhost/sks1/index.php`
3. Login dengan akun default (lihat di bawah)
```

### Akun Default
| Role | Email | Password |
|------|----------|----------|
| Admin | `admin@kampus.id` | `admin123` |
| Teknisi | `tek1@kampus.id` | `teknisi123` |
| User | `user1@kampus.id` | `user123` |

---

## 📁 Struktur Proyek

```
sks1/
├── LICENSE
├── README.md
├── SECURITY.md
├── CONTRIBUTING.md
├── database.sql
├── DOKUMENTASI_STRUKTUR.md
├── index.php
├── login.php
├── logout.php
├── dashboard.php
├── profile.php
├── user.php
├── teknisi.php
├── lokasi.php
├── kategori.php
├── tiket-saya.php
├── semua-tiket.php
├── buat-tiket.php
├── detail-tiket.php
├── laporan.php
├── koneksi.php
├── sidebar.php
└── uploads/
```

---

## ✨ Fitur Utama

- Login multi-role (Admin, Teknisi, User)
- Dashboard statistik tiket
- Pembuatan tiket baru
- Daftar tiket semua user dan tiket saya
- Edit profil pengguna
- Master data: pengguna, teknisi, lokasi, kategori
- Cetak laporan tiket

---

## 🤝 Kontribusi
Lihat `CONTRIBUTING.md` untuk panduan kontribusi.

---

## 🔒 Keamanan
Lihat `SECURITY.md` untuk cara melaporkan masalah keamanan.

---

## 📄 Lisensi
Lisensi proyek ini adalah `MIT`. Lihat file `LICENSE`.

### Konsep Dasar

Aplikasi menggunakan **MVC + Modular Page System**:
- ✅ **1 Fitur = 1 File** - Setiap halaman/aksi ada file terpisah
- ✅ **DRY Principle** - Hindari duplikasi kode dengan include/require
- ✅ **Layout Modular** - Reusable navbar, sidebar, footer
- ✅ **Responsive Design** - Mobile-first approach

### Struktur Folder

```
sks1/
├── views/
│   ├── layouts/              ← Layout & komponen
│   │   ├── app.php          ← Master layout (wrapper)
│   │   ├── navbar.php       ← Navigation bar
│   │   ├── sidebar.php      ← Sidebar menu
│   │   └── footer.php       ← Footer
│   │
│   ├── pages/               ← SEMUA HALAMAN DI SINI
│   │   ├── dashboard.php    ← Halaman dashboard
│   │   ├── users/           ← Fitur pengguna
│   │   │   ├── index.php
│   │   │   ├── create.php
│   │   │   └── edit.php
│   │   ├── technicians/
│   │   ├── tickets/
│   │   ├── locations/
│   │   ├── categories/
│   │   └── devices/
│   │
│   └── components/          ← Komponen reusable
│       ├── alert.php
│       ├── breadcrumb.php
│       └── pagination.php
│
├── assets/
│   ├── css/
│   │   ├── styles.css       ← Main stylesheet
│   │   └── utilities.css    ← Helper classes (BARU)
│   └── js/
│       └── app.js           ← Main JavaScript
│
├── config/
│   └── database.php
│
├── models/
│   ├── User.php
│   ├── Ticket.php
│   └── ...
│
├── controllers/
│   ├── AuthController.php
│   ├── UserController.php
│   └── ...
│
├── DOKUMENTASI_STRUKTUR.md  ← Dokumentasi lengkap
└── README.md               ← File ini
```

---

## 📝 PANDUAN IMPLEMENTASI HALAMAN

### Template Halaman Standar

```php
<?php
/**
 * Halaman Daftar [Fitur]
 * Path: /index.php?route=master/[feature]
 */

if (!session_id()) session_start();

// 1. Check auth
if (empty($_SESSION['user'])) {
    header('Location: index.php?route=auth/login');
    exit;
}

// 2. Setup page variables
$title = 'Kelola [Fitur]';
$breadcrumbs = ['Data Master', '[Fitur]'];
$pageClass = 'page-[feature]';

$headerAction = <<<HTML
<a href="index.php?route=master/[feature]/create" class="btn btn-primary">
    <i class="fas fa-plus me-2"></i>Tambah [Fitur]
</a>
HTML;

// 3. Fetch data
$items = getAllItems(); // dari controller/model

// 4. Setup HTML content
$content = ob_get_clean() . <<<'HTML'

<!-- HTML di sini -->

HTML;

// 5. Load master layout
require_once __DIR__ . '/../../layouts/app.php';
?>
```

### Template Form Standar

```php
$content = <<<'HTML'

<div class="row">
    <div class="col-lg-8 offset-lg-2">
        <div class="card shadow-sm">
            <!-- Header -->
            <div class="card-header bg-primary">
                <h3 class="card-title">
                    <i class="fas fa-icon me-2"></i>
                    Form Tambah [Fitur]
                </h3>
            </div>
            
            <!-- Form -->
            <form method="POST" action="">
                <div class="card-body">
                    
                    <!-- Input 1 -->
                    <div class="mb-3">
                        <label for="field1" class="form-label">
                            <i class="fas fa-icon text-primary me-1"></i>
                            Label Field <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" id="field1" name="field1"
                               placeholder="Placeholder teks"
                               value="<?= htmlspecialchars($_POST['field1'] ?? '') ?>" required>
                        <div class="form-text">Helper text untuk bantuan</div>
                    </div>

                    <!-- Input 2 -->
                    <div class="mb-4">
                        <label for="field2" class="form-label">
                            <i class="fas fa-icon text-primary me-1"></i>
                            Label Field
                        </label>
                        <select class="form-select" id="field2" name="field2">
                            <option>-- Pilih --</option>
                            <option>Option 1</option>
                        </select>
                    </div>

                </div>

                <!-- Footer -->
                <div class="card-footer bg-light d-flex justify-content-between">
                    <a href="index.php?route=master/[feature]" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Kembali
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

HTML;
```

---

## 🎨 COPYWRITING GUIDELINES (BAHASA INDONESIA)

### Rule 1: Judul Halaman

```
✅ BAIK:      "Kelola Pengguna", "Buat Tiket Baru", "Edit Profil"
❌ BURUK:     "User Management System", "Silakan buat tiket support baru"

TIPS:
- Action-oriented (verba di awal jika perlu)
- Singkat (max 5 kata)
- Formal tapi friendly
```

### Rule 2: Label Input

```
✅ BAIK:      "Nama Lengkap", "Email", "No. Telepon", "Peran"
❌ BURUK:     "Enter your name", "Please input email address"

TIPS:
- Gunakan singular (bukan plural)
- Jangan ada "Masukkan", "Silakan", "Enter"
```

### Rule 3: Placeholder Text

```html
✅ BAIK:
<input placeholder="contoh@kampus.id">
<input placeholder="08123456789">
<input placeholder="Lab Komputer Gedung A">

❌ BURUK:
<input placeholder="Masukkan email Anda di sini">
<input placeholder="Please enter phone number">
```

### Rule 4: Tombol (Button)

```
✅ BAIK:      "Simpan", "Hapus", "Kirim Tiket", "Tambah Pengguna"
❌ BURUK:     "Submit", "OK", "Yes", "Process Data", "Done"

TIPS:
- Verb action yang jelas
- Spesifik (bukan hanya "OK" atau "Yes")
- Lowercase (Simpan, bukan SIMPAN)
```

### Rule 5: Pesan Notifikasi

```php
// SUCCESS
✅ "Data pengguna berhasil disimpan"
✅ "Tiket support telah dibuat dengan nomor #TIK-2024-001"
❌ "Success!", "OK", "Data saved"

// ERROR
✅ "Email sudah terdaftar. Silakan gunakan email lain"
✅ "Nama pengguna wajib diisi"
❌ "Error!", "Invalid input", "Gagal"

// CONFIRMATION
✅ "Apakah Anda yakin ingin menghapus pengguna ini? Tindakan ini tidak dapat dibatalkan."
❌ "Delete?", "Are you sure?"

// INFO
✅ "Format: 08xx xxxx xxxx"
✅ "Kata sandi sementara telah dikirim ke email"
❌ "Input phone number format", "OK"
```

### Rule 6: Menu & Navigation

```
✅ BAIK:          ❌ BURUK:
- Dasbor          - Dashboard
- Data Master     - Master Data
- Pengguna        - User
- Teknisi IT      - Technician
- Buat Tiket Baru - Create Ticket
- Semua Tiket     - All Tickets
- Keluar          - Logout
```

### Rule 7: Status & Badge

```
✅ BAIK:
- Status: "Aktif", "Nonaktif", "Pending"
- Peran: "Administrator", "Teknisi IT", "Pengguna"
- Priority: "Rendah", "Sedang", "Tinggi", "Kritis"
- Aksi: "Edit", "Lihat", "Hapus", "Buat"

❌ BURUK:
- Status: "Active", "Inactive", "Processing"
- Peran: "Admin", "Tech", "User"
- Priority: "Low", "Medium", "High"
```

### Checklist Copywriting ✓

```markdown
□ Semua text: Bahasa Indonesia (tidak ada campur English)
□ Formal tapi friendly (professional)
□ Label input: singular, jelas, tanpa instruksi
□ Placeholder: contoh real-world (bukan instruksi)
□ Tombol: verb spesifik, action-oriented
□ Helper text: bantuan praktis (format, contoh, tips)
□ Alert message: spesifik, actionable, bukan generic
□ Pesan error: jelaskan apa yang salah + solusi
□ Tidak ada: "Please", "Enter", "Submit", "OK", "Yes/No"
```

---

## 🏆 BEST PRACTICES

### 1. Security - Sanitize Input

```php
// ✅ BAIK
$email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
$name = htmlspecialchars($_POST['name'], ENT_QUOTES, 'UTF-8');
$id = intval($_GET['id']);

// ❌ BURUK
echo $_POST['name'];
$id = $_GET['id'];
SELECT * FROM users WHERE id = {$_GET['id']}
```

### 2. Error Handling

```php
// ✅ BAIK
if (!empty($users)) {
    foreach ($users as $user) { }
} else {
    echo renderAlert('info', 'Tidak ada data pengguna');
}

// ❌ BURUK
foreach ($_POST['users'] as $user) { }  // Bisa error
```

### 3. File Organization

```
✅ BAIK:
- 1 halaman = 1 file (views/pages/users/index.php)
- 1 fitur = 1 folder (views/pages/users/)
- Reusable code = components (views/components/)

❌ BURUK:
- Multiple pages dalam 1 file
- Code yang diulang di banyak tempat
- Tidak ada struktur folder yang jelas
```

### 4. Responsive Design

```html
<!-- ✅ BAIK: Mobile First -->
<div class="col-12 col-md-6 col-lg-4">
    <!-- Akan 100% di mobile, 50% di tablet, 33% di desktop -->
</div>

<!-- ❌ BURUK: Desktop Only -->
<div class="col-lg-4">
    <!-- Hanya responsif di lg dan atas -->
</div>
```

### 5. Naming Convention

```php
// ✅ BAIK: Clear, Descriptive
$allUsers = getAllUsers();
$isActive = true;
function getFormattedDate($date) { }
$userEmail = htmlspecialchars($_POST['email']);

// ❌ BURUK: Unclear
$u = $db->query("SELECT * FROM users");
$a = 1;
function fmt($d) { }
$e = $_POST['email'];
```

---

## 🔧 TROUBLESHOOTING

### Q: Halaman tidak muncul / 404
**A:** 
1. Periksa route di browser: `/index.php?route=master/user`
2. Pastikan file ada: `views/pages/users/index.php`
3. Check routing logic di routes/web.php
4. Pastikan nama file sesuai (case-sensitive di Linux!)

### Q: Layout tidak tampil (hanya HTML kosong)
**A:**
1. Pastikan file `views/layouts/app.php` ada
2. Check include path di akhir page file
3. Pastikan variabel `$content` sudah di-set

### Q: CSS/JS tidak load
**A:**
1. Buka browser console (F12) - lihat error
2. Periksa base_url() function
3. Path harus relative: `assets/css/styles.css`
4. Buka View Page Source - lihat path yang benar

### Q: Form tidak submit
**A:**
1. Periksa method: `method="POST"`
2. Periksa action: `action=""`atau URL yang tepat
3. Validasi input di server-side
4. Check database connection

---

## 📚 DOKUMENTASI LENGKAP

Lihat file-file dokumentasi:
- **DOKUMENTASI_STRUKTUR.md** - Detail struktur folder & role mapping
- **views/pages/users/index.php** - Contoh halaman list
- **views/pages/users/create.php** - Contoh halaman form
- **views/pages/tickets/create.php** - Contoh halaman kompleks

---

## ✅ CHECKLIST MEMBUAT HALAMAN BARU

Untuk setiap halaman baru yang dibuat, pastikan:

```markdown
□ File di lokasi: views/pages/[feature]/[action].php
□ Session check di awal file
□ Setup variables: $title, $breadcrumbs, $pageClass
□ Load app.php di akhir: require_once __DIR__ . '/../../layouts/app.php'
□ Semua text: Bahasa Indonesia profesional
□ Security: htmlspecialchars() untuk output
□ Responsive: test di mobile (< 480px)
□ Forms: validation, error messages, helper text
□ Tables: sorted, pagination, search (jika banyak data)
□ Buttons: icon + text, use correct class (btn-primary, dll)
□ Icons: Font Awesome (class: fas fa-icon-name)
□ Colors: gunakan color classes dari utilities.css
□ Layout: gunakan card component, proper spacing
```

---

## 📞 KONTAK & SUPPORT

Untuk bantuan atau pertanyaan:
1. Baca dokumentasi terlebih dahulu (link di atas)
2. Lihat contoh di `views/pages/`
3. Cek troubleshooting section
4. Hubungi tim development

---

**Versi:** 2.0  
**Last Updated:** 2026-07-27  
**Status:** ✅ Production Ready

🚀 **Happy Coding!**

