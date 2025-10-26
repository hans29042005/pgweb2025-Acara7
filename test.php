<?php 
    // Script ini digunakan untuk membuat hyperlink (tautan) dengan variabel yang dikirim melalui URL menggunakan metode GET.

    // Perintah echo digunakan untuk menampilkan elemen HTML <a> (anchor/link)
    // Atribut href berisi nama file tujuan (vars.php) dan variabel yang dikirim melalui URL:
    // ?nama=Merapi&alamat=Sleman artinya mengirim dua variabel, yaitu:
    // - nama dengan nilai "Merapi"
    // - alamat dengan nilai "Sleman"
    echo "<a href=vars.php?nama=Merapi&alamat=Sleman>Gunung</a>"; 
?>
