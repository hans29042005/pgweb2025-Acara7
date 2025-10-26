<?php
    // Script ini digunakan untuk menampilkan salah satu elemen dari array multidimensi di PHP.

    // digunkana untuk Membuat array multidimensi bernama $keluarga
    // Setiap elemen utama ($keluarga["A"], $keluarga["aw"], $keluarga["jan"]) berisi array lain di dalamnya
    $keluarga = array(
        "A" => array(
            "O",
            "U",
            "E"
        ),
        "aw" => array(
            "uw"
        ),
        "jan" => array(
            "no",
            "ko",
            "ya"
        )
    );

    // digunakan untuk menampilkan elemen array indeks ke-2 dari array "A"
    echo $keluarga["A"][2] . " adalah anggota keluarga Joko";
?>
