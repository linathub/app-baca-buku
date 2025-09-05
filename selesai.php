<?php
require "konek.php";

if (isset($_GET['id_buku'])) {
    $id_buku = $_GET['id_buku'];
    mysqli_query($conn, "UPDATE buku SET status='selesai baca' WHERE id_buku=$id_buku");
}

header("Location: index.php");
exit;
?>
