<html> 
<body> 
<?php 
    // Script ini digunakan untuk menampilkan pesan berbeda berdasarkan hari saat ini menggunakan struktur kondisi if...elseif...else.

    $d = date("D"); 

    // Struktur kondisi if...elseif...else digunakan untuk menentukan pesan berdasarkan hari
    if ($d == "Sat") 
        // Jika hari Sabtu
        echo "Selamat berakhir pekan!"; 
    elseif ($d == "Sun") 
        // Jika hari Minggu
        echo "Semoga hari Minggu anda menyenangkan!"; 
    else 
        // Jika hari selain Sabtu dan Minggu
        echo "Semoga hari anda menyenangkan!"; 
?> 
</body> 
</html>
