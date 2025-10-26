<html>
<body>
<?php
    // Script ini digunakan untuk menampilkan deretan angka dari 1 sampai 5 menggunakan perulangan while.

    // digunakan sebagai penghitung awal dengan nilai 1
    $i = 1;

    // sebagai Struktur perulangan while yang akan terus berjalan selama kondisi ($i <= 5) bernilai benar
    while ($i <= 5) {
        // Menampilkan teks "Angka" diikuti nilai variabel $i
        echo "Angka $i <br />";
        
        // Menambahkan nilai $i sebanyak 1 setiap kali perulangan dijalankan
        $i++;
    }
?>
</body>
</html>
