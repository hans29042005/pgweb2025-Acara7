<html> 
<body> 
<?php 
    // Script ini digunakan untuk menampilkan deretan angka menggunakan struktur perulangan do...while.

    // Variabel $i digunakan sebagai penghitung awal dengan nilai 0
    $i = 0; 

    // Struktur perulangan do...while akan menjalankan blok perintah minimal satu kali
    // Kemudian memeriksa kondisi di bagian while
    do 
    { 
        $i++; 
        
        echo "Angka " . $i . "<br />"; 
    } 
    // Perulangan akan terus berjalan selama nilai $i kurang dari 4
    while ($i < 4); 
?> 
</body> 
</html>
