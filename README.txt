WEBSITE SEWA FASILITAS

fitur-fitur :
1.Manajemen barang: menambah, mengedit dan menghapus data barang
 (ketika ada barang yang dipinjam stok otomatis berkurang dan ketika stok habis/0 maka barang tersebut tidak akan ditampilkan)
2.Manajemen ruangan: menambah, mengedit dan menghapus data ruangan
3.Manajemen user: admin dapat menambah, mengedit dan menghapus user dan juga dapat memberikan akses kepada user
4.Laporan: menampilkan laporan ditiap" menu (barang, ruangan, kerusakan, peminjaman) berupa pdf
5.Import data barang: menggunakan excel (contoh template excel ada difolder contoh file excel)

CARA PENGGUNAAN
1.Migration file database
2.jika sudah jalankan project menggunakan php artisan serve
3.lalu login menggunakan admin dengan username: admin1 dan password:password123
4.Mulai Menggunakan Website.

ALUR PEMINJAMAN BARANG DAN RUANGAN
1.user meminjaman salah satu barang dan mengisi form lainnya
2.setelah selesai mengisi form nanti status peminjaman otomatis menjadi pending
3.lalu nanti dibagian admin, akan muncul peminjaman barang terbaru dan admin bisa melihat dan meng-acc (menerima)
4.setelah diterima maka status peminjaman diuser berubah menjadi diterima
5.setelah itu staff dibagian staff, staff akan mengkonfirmasi peminjaman barang (dan memfoto kondisi barang) sekaligus memberikan barang yang dipinjam oleh user tersebut
6.lalu setelah itu status peminjaman barang diuser dan di yang lainnya berubah menjadi dipinjam dan stok mulai berkurang
7.jika user sudah beres meminjam barang nanti staff akan menkonfirmasi lagi dan memberikan bukti foto
8.jika ada kerusakan staff tinggal melaporkannya di bagian menu kerusakan yang nantinya dikonfirmasi oleh admin
9.jika tidak ada kerusakan, setelah dikonfirmasi stok akan bertambahkan lagi