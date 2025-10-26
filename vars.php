<?php 
    // Script ini digunakan untuk menerima dan menampilkan data yang dikirim melalui URL menggunakan metode GET.

    // digunakan untuk mengambil nilai dari parameter 'nama' yang dikirim lewat URL
    $nama = $_GET['nama']; 

    // digunakan untuk mengambil nilai dari parameter 'alamat' yang dikirim lewat URL
    $alamat = $_GET['alamat']; 

    // Menampilkan hasil data yang diterima dalam bentuk kalimat
    echo "Nama gunung adalah Gunung $nama beralamat di $alamat"; 
?>
