<html> 
<body> 
    <!-- Script ini digunakan untuk menampilkan data yang dikirim dari form HTML menggunakan metode POST. -->

    <!-- Menampilkan teks "Selamat datang" diikuti dengan nilai yang dikirim melalui input bernama 'nama' -->
    Selamat datang <?php echo $_POST["nama"]; ?>.<br/> 

    <!-- Menampilkan teks "Umur anda" diikuti dengan nilai yang dikirim melalui input bernama 'umur' -->
    Umur anda <?php echo $_POST["umur"]; ?> tahun. 
</body> 
</html>
