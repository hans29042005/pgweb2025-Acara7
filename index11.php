<html> 
<body> 
<?php 
    // Script ini digunakan untuk menampilkan pesan berbeda berdasarkan hari saat ini.

    // digunakan untuk mengambil tiga huruf pertama dari nama hari saat ini (misalnya: Mon, Tue, Wed, Thu, Fri, Sat, Sun)
    $d = date("D"); 

    // Struktur kondisi if...else digunakan untuk menentukan pesan yang akan ditampilkan
    // Jika hari adalah Sabtu (Sat), maka akan menampilkan pesan "Selamat berakhir pekan!"
    // Jika bukan, maka akan menampilkan pesan "Semoga hari anda menyenangkan!"
    if ($d == "Sat") 
        echo "Selamat berakhir pekan!"; 
    else 
        echo "Semoga hari anda menyenangkan!"; 
?> 
</body> 
</html>
