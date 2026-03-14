# Retur System (Golang)

## Deskripsi Proyek

Retur System merupakan aplikasi sederhana berbasis Golang yang digunakan untuk mengelola data retur produk secara terstruktur.

Sistem ini dibuat untuk menggantikan proses pencatatan retur yang sebelumnya dilakukan secara manual, seperti melalui pesan atau pencatatan yang tidak terstruktur.

Dengan adanya sistem ini, data retur dapat:

* Dicatat secara terstruktur
* Dikelola dengan lebih mudah
* Dicari dengan cepat
* Disimpan secara sistematis

Project ini dibuat dengan pendekatan **struktur kode modular** agar lebih mudah dikembangkan dan dipelajari.

---

# Tujuan Proyek

Tujuan dari pengembangan sistem ini adalah:

* Membuat sistem pencatatan retur yang sederhana
* Mempelajari arsitektur project Golang
* Memisahkan struktur kode berdasarkan tanggung jawab
* Membuat kode lebih rapi dan mudah dirawat

---

# Teknologi yang Digunakan

* Bahasa Pemrograman : Golang
* Arsitektur : Modular Structure
* Data Storage : In-Memory (sementara)

---

# Struktur Proyek

Struktur folder project dibuat sederhana namun mengikuti prinsip pemisahan tanggung jawab (**Separation of Concerns**).

```
retur-system/
│
├── main.go
│
├── models/
│   └── retur.go
│
├── services/
│   └── retur_service.go
│
├── handlers/
│   └── retur_handler.go
│
└── data/
    └── data.go
```

---

# Penjelasan Struktur Folder

## main.go

File utama yang digunakan untuk menjalankan program.

Biasanya berfungsi untuk:

* Menjalankan aplikasi
* Menghubungkan handler dengan service
* Mengatur alur utama program

---

## models/

Folder ini berisi **struktur data (struct)** yang digunakan dalam sistem.

Contoh:

* Struktur data retur
* Struktur data user
* Struktur data lainnya

Tujuan:

* Menyimpan definisi model data
* Menjadi blueprint data dalam aplikasi

---

## services/

Folder ini berisi **logika bisnis (business logic)** dari aplikasi.

Contohnya:

* Menambahkan data retur
* Menghapus data retur
* Mengubah data retur
* Mengambil daftar retur

Dengan memisahkan service, kode menjadi lebih **rapi, reusable, dan mudah diuji**.

---

## handlers/

Folder ini berfungsi untuk menangani **input dari user**.

Handler bertugas untuk:

* Menerima request
* Memanggil service yang diperlukan
* Mengembalikan response ke user

Handler menjadi penghubung antara **user interface** dan **business logic**.

---

## data/

Folder ini digunakan untuk **penyimpanan data sementara (in-memory storage)**.

Biasanya digunakan untuk:

* Menyimpan data dalam bentuk array / slice
* Simulasi database
* Penyimpanan data selama program berjalan

Data akan hilang ketika aplikasi dihentikan.

---

# Alur Kerja Sistem

Secara sederhana alur sistem bekerja seperti berikut:

```
User → Handler → Service → Data
```

Penjelasan:

1. User memberikan input ke sistem
2. Handler menerima input tersebut
3. Handler memanggil service
4. Service menjalankan logika program
5. Data disimpan atau diambil dari storage

---

# Contoh Fitur Sistem

Beberapa fitur dasar yang dapat dikembangkan:

* Menambahkan data retur
* Melihat daftar retur
* Menghapus data retur
* Mengubah data retur

---

# Pengembangan Selanjutnya

Beberapa pengembangan yang dapat dilakukan:

* Menambahkan database (MySQL / PostgreSQL)
* Membuat REST API
* Menambahkan autentikasi user
* Menambahkan dashboard admin
* Menambahkan analisis data retur

---

# Lisensi

Project ini dibuat untuk tujuan pembelajaran dan pengembangan sistem menggunakan Golang.
