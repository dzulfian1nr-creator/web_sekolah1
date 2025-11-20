<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}
include "../../koneksi.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Hapus gambar terkait
    $query = mysqli_query($koneksi, "SELECT gambar FROM berita WHERE id=$id");
    $data = mysqli_fetch_array($query);
    if (file_exists("../../assets/images/" . $data['gambar'])) {
        unlink("../../assets/images/" . $data['gambar']);
    }
    
    mysqli_query($koneksi, "DELETE FROM berita WHERE id=$id");
    header("Location: index.php");
    exit();
} else {
    header("Location: index.php");
    exit();
}
?>