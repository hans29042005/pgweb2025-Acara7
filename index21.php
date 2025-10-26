<html> 
<body> 
    <!-- Script ini digunakan untuk membuat form input data yang akan dikirim ke file PHP lain menggunakan metode POST. -->

    <!-- Tag <form> digunakan untuk membuat formulir, dengan atribut:
        - action="welcome.php" artinya data form akan dikirim ke file welcome.php
        - method="post" artinya data dikirim secara tersembunyi (tidak tampil di URL) -->
    <form action="welcome.php" method="post"> 

        <!-- Input pertama digunakan untuk memasukkan nama pengguna -->
        Nama: <input type="text" name="nama" /> 

        <!-- Input kedua digunakan untuk memasukkan umur pengguna -->
        Umur: <input type="text" name="umur" /> 

        <!-- Tombol submit digunakan untuk mengirim data ke file welcome.php -->
        <input type="submit" value="Kirim"/> 
    </form> 
</body> 
</html>
