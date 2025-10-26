<?php 
    // Script ini digunakan untuk menampilkan teks yang memanfaatkan file eksternal dengan fungsi include.

    // Menampilkan teks dengan variabel $buah dan $warna sebelum file vars.php disertakan
    // Karena variabel belum didefinisikan, hasilnya hanya akan menampilkan "Sebuah "
    echo "Sebuah $buah $warna"; // Output: "Sebuah "

    // Fungsi include digunakan untuk memasukkan dan menjalankan isi dari file vars.php
    // File vars.php berisi definisi variabel $buah dan $warna
    include 'vars.php'; 

    // Setelah file vars.php dimasukkan, variabel $buah dan $warna sudah tersedia
    // Sekarang teks akan menampilkan "Sebuah apel hijau"
    echo "Sebuah $buah $warna"; // Output: "Sebuah apel hijau"
?>
