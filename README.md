# TPmodul10

1. Pengertian AJAX dan Cara Kerjanya
AJAX (Asynchronous JavaScript and XML) adalah teknik pengembangan web yang memungkinkan halaman web berkomunikasi dengan server di latar belakang (background) secara asinkron tanpa harus memuat ulang (reload) keseluruhan halaman. Meskipun namanya mengandung kata XML, pertukaran data pada AJAX modern lebih sering menggunakan format JSON, teks biasa (plain text), maupun potongan HTML.

Cara kerja AJAX dalam pengembangan web:

1.  Interaksi Pengguna (Event): Pengguna memicu suatu aksi pada halaman web, seperti mengklik tombol, mengirimkan formulir, atau mengetik pada kolom input.

2.  Pembuatan Permintaan (Request): JavaScript menangkap aksi tersebut lalu membuat objek permintaan HTTP (menggunakan fetch() API atau XMLHttpRequest) dan mengirimkannya ke server menggunakan metode seperti GET atau POST.

3.  Pemrosesan di Server: Server (misalnya skrip PHP) menerima permintaan dari browser, memproses data yang dikirim (seperti melakukan validasi atau kueri database), lalu menyiapkan hasil respons.

4.  Pengiriman Respons: Server mengirimkan kembali data hasil pemrosesan tersebut ke browser.

5.  Pembaruan Tampilan (DOM): JavaScript menerima respons dari server dan memperbarui bagian tertentu pada struktur HTML (DOM) secara dinamis tanpa me-refresh halaman utama.

2. Contoh Kasus Nyata Penggunaan AJAX untuk Meningkatkan User Experience (UX)

-  Fitur Auto-Complete / Live Search (seperti pada Google Search atau e-commerce): Saat pengguna mengetikkan kata kunci di kolom pencarian, AJAX mengirimkan karakter yang diketik ke server secara langsung dan menampilkan daftar rekomendasi pencarian secara real-time tanpa memuat ulang halaman.

-  Validasi Ketersediaan Username atau Email saat Registrasi: Ketika pengguna mengisi formulir pendaftaran akun, AJAX langsung mengecek ke database apakah username sudah digunakan sesaat setelah pengguna selesai mengetik, sehingga pengguna tidak perlu menunggu halaman dimuat ulang hanya untuk mengetahui bahwa username tidak tersedia.

-  Tombol Like dan Komentar pada Media Sosial: Saat pengguna menyukai unggahan atau mengirim komentar di Instagram atau X, data dikirim ke server di latar belakang sehingga angka like atau komentar langsung bertambah tanpa menghilangkan posisi scroll pengguna.
