<html> 
<body> 
<?php 
    // Script ini digunakan untuk menampilkan semua elemen dari sebuah array menggunakan perulangan foreach.

    // Membuat array bernama $arr yang berisi tiga elemen string
    $arr = array("satu", "dua", "tiga"); 

    // Struktur foreach digunakan untuk menelusuri setiap elemen dalam array $arr
    // Setiap elemen array akan disimpan sementara ke dalam variabel $nilai
    foreach ($arr as $nilai) 
    { 
        // digunakan untuk Menampilkan teks "Nilai:" diikuti dengan isi dari variabel $nilai
        // dan Tag <br /> digunakan untuk membuat baris baru di browser
        echo "Nilai: " . $nilai . "<br />"; 
    } 
?> 
</body> 
</html>
