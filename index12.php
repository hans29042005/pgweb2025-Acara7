<html> 
<body> 
<?php 
    // Script ini digunakan untuk menampilkan beberapa pesan apabila hari ini adalah hari Sabtu.

    $d = date("D"); 

    // Struktur kondisi if digunakan untuk memeriksa apakah hari ini adalah Sabtu (Sat)
    if ($d == "Sat") 
    { 
        // Jika kondisi benar, maka akan menampilkan tiga baris pesan berikut di halaman web
        echo "Hallo!<br />"; 
        echo "Selamat berakhir pekan! "; 
        echo "Sampai jumpa di hari Senin!"; 
    } 
?> 
</body> 
</html>
