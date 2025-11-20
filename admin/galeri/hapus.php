<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}
include "../../koneksi.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Hapus foto terkait
    $query = mysqli_query($koneksi, "SELECT foto FROM galeri WHERE id=$id");
    $data = mysqli_fetch_array($query);
    if (file_exists("../../assets/images/" . $data['foto'])) {
        unlink("../../assets/images/" . $data['foto']);
    }
    
    mysqli_query($koneksi, "DELETE FROM galeri WHERE id=$id");
    header("Location: index.php");
    exit();
} else {
    header("Location: index.php");
    exit();
}
?>