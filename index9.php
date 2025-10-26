<?php 
    // Script ini digunakan untuk menampilkan data nama dan umur yang disimpan dalam array numerik dan asosiatif.

    // digunakan untuk Membuat array numerik untuk menyimpan nama
    $nama[0] = "Jan"; 
    $nama[1] = "No"; 
    $nama[2] = "Ko"; 

    // digunakan untuk Membuat array asosiatif untuk menyimpan umur berdasarkan nama
    $umur['Jan'] = "25"; 
    $umur['No'] = "8"; 
    $umur['Ko'] = "5"; 

    // digunakan untuk menampilkan kalimat yang memadukan data dari kedua array
    echo $nama[1]." (".$umur[$nama[1]]." tahun) dan ".$nama[2]." (".$umur[$nama[2]]." tahun) adalah tetangga Pak "
    .$nama[0]." (".$umur[$nama[0]]." tahun)."; 
?>
