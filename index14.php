<html> 
<body> 
<?php 
    // Script ini digunakan untuk menampilkan hasil pengecekan nilai variabel menggunakan struktur kontrol switch.

    // digunakan untuk menyimpan nilai numerik yang akan diuji
    $x = 2; 

    // digunakan untuk memilih salah satu blok perintah berdasarkan nilai variabel $x
    switch ($x) 
    { 
        case 1: 
            // Jika nilai $x sama dengan 1, maka akan menampilkan "Angka 1"
            echo "Angka 1"; 
            break; 

        case 2: 
            // Jika nilai $x sama dengan 2, maka akan menampilkan "Angka 2"
            echo "Angka 2"; 
            break; 

        case 3: 
            // Jika nilai $x sama dengan 3, maka akan menampilkan "Angka 3"
            echo "Angka 3"; 
            break; 

        default: 
            // Jika tidak ada kondisi yang cocok, maka akan menampilkan pesan berikut
            echo "Bukan angka antara 1 sampai 3"; 
    } 
?> 
</body> 
</html>
