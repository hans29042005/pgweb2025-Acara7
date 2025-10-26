<!DOCTYPE html>
<html>
<head>
    <title>Daftar Kecamatan</title>
    <style>
        /* digunakan untuk mengatur tampilan tabel agar rapi dan mudah dibaca */
        table {
            border-collapse: collapse;
            width: 220px; /* ukuran tabel tetap sempit */
            margin-left: 20px; /* posisi tabel rata kiri */
            font-family: Arial, sans-serif;
            border: 3px double black; /* garis ganda di tepi luar tabel */
        }
        th, td {
            border: 2px double black; /* garis ganda di setiap sel */
            padding: 4px 8px;
            text-align: left; /* teks dalam sel rata kiri */
        }
        th {
            background-color: #f2f2f2; /* warna latar untuk judul kolom */
        }
        h3 {
            margin-left: 20px;
            font-family: Arial, sans-serif;
        }
    </style>
</head>
<body>

<h3>Daftar Kecamatan</h3>

<?php 
    // digunakan untuk menampilkan daftar nama kecamatan dalam bentuk tabel HTML.

    // Membuat array yang berisi daftar nama kecamatan
    $kecamatan = array(
        "Karangjati",
        "Kedondong",
        "Mlayang",
        "Munggu",
        "Sengguruh",
        "Miri",
        "Tlogowaru",
        "Punten",
        "Puntenbaru",
        "Kalasan",
        "Ngargadadi",
        "Ngrojo",
        "Simoan",
        "Gompyok",
        "Turki",
        "Palem",
        "Cungkuprejo"
    );

    // Membuka elemen tabel HTML dan membuat baris judul kolom
    echo "<table>";
    echo "<tr><th>No</th><th>Kecamatan</th></tr>";

    // Perulangan for digunakan untuk menampilkan setiap elemen array dalam baris tabel
    for ($i = 0; $i < count($kecamatan); $i++) {
        echo "<tr>";
        // Kolom pertama berisi nomor urut
        echo "<td>".($i + 1)."</td>";
        // Kolom kedua berisi nama kecamatan dari array
        echo "<td>".$kecamatan[$i]."</td>";
        echo "</tr>";
    }

    // Menutup elemen tabel HTML
    echo "</table>";
?>

</body>
</html>
