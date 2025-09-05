<?php
require "konek.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul_buku = $_POST['judul_buku'];
    $penerbit_buku = $_POST['penerbit_buku'];
    $tahun_terbit = $_POST['tahun_terbit'];

    $query = "INSERT INTO buku (judul_buku, penerbit_buku, tahun_terbit, status) VALUES ('$judul_buku', '$penerbit_buku', '$tahun_terbit', 'belum selesai')";
    mysqli_query($conn, $query);
}

header("Location:index.php");
exit;
?>
