# 📚 Aplikasi Website Perpustakaan Sederhana

## 🧩 Deskripsi

Aplikasi ini merupakan **website perpustakaan sederhana** yang dibuat menggunakan **Laravel** dan **Tailwind CSS**.
Website ini memiliki fitur utama seperti **login, dashboard, pengelolaan koleksi buku, dan profil pengguna**, dengan tampilan modern dan responsif.

---

## 🚀 Fitur Utama

* **Login Page**
  Halaman login dengan desain modern.
  Setelah login berhasil, user diarahkan ke **dashboard** dengan username ditampilkan di halaman dashboard dan profil.
  Jika login gagal, akan muncul alert pesan error.

* **Dashboard**
  Menampilkan sambutan dan ringkasan fitur aplikasi.
  Username dari user yang login akan muncul di halaman ini.

* **Koleksi Buku**
  Menampilkan daftar buku dalam bentuk **card** yang rapi dan responsif.
  Data buku diambil dari controller dan ditampilkan menggunakan Blade.

* **Profil Pengguna**
  Menampilkan informasi user yang sedang login (termasuk username).
  Desain mengikuti tema dashboard utama.

* **Navbar dan Footer Komponen**
  Menggunakan Blade Component (`@include`) agar layout lebih rapi dan konsisten di semua halaman.

* **Logout System**
  User dapat logout dengan aman, session dihapus, dan diarahkan kembali ke halaman login dengan notifikasi berhasil logout.

---

## 🧱 Struktur Project (Singkat)

```
resources/
 ├── views/
 │    ├── layouts/
 │    │    ├── app.blade.php       # Layout utama (navbar + footer)
 │    │    └── auth.blade.php      # Layout login tanpa navbar/footer
 │    ├── components/
 │    │    ├── navbar.blade.php
 │    │    └── footer.blade.php
 │    ├── dashboard.blade.php
 │    ├── koleksi.blade.php
 │    └── profile.blade.php
 │    └── login.blade.php
```

---

## ⚙️ Teknologi yang Digunakan

* **Framework Backend:** Laravel 12
* **Frontend Styling:** Tailwind CSS
* **Template Engine:** Blade
* **Session Management:** Laravel Session
* **Routing:** Laravel Web Routes

---

## 🧠 Cara Menjalankan

1. Clone repository ini

   ```bash
   git clone https://github.com/username/perpustakaan.git
   ```
2. Masuk ke folder project

   ```bash
   cd perpustakaan
   ```
3. Install dependencies

   ```bash
   composer install
   npm install && npm run dev
   ```
4. Jalankan server lokal

   ```bash
   php artisan serve
   ```
5. Akses di browser:
   👉 [http://localhost:8000/login](http://localhost:8000/login)

---

## 💡 Catatan

* Username & Password contoh:

  * **Username:** `admin`
  * **Password:** `password`
* Username akan ditampilkan di **Dashboard** dan **Profil** setelah login.

