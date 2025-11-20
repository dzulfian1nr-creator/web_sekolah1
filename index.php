<?php 
include "koneksi.php";
include "navbar.php";

 $page = isset($_GET['page']) ? $_GET['page'] : 'home';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MTsN 1 Lumajang - Madrasah Hebat, Bermartabat, dan Religius</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container-fluid p-0">
        <?php
        if ($page == 'home') {
            include "page/home.php";
        } elseif ($page == 'berita') {
            include "page/berita.php";
        } elseif ($page == 'artikel') {
            include "page/artikel.php";
        } elseif ($page == 'galeri') {
            include "page/galeri.php";
        } elseif ($page == 'kegiatan') {
            include "page/kegiatan.php";
        } elseif ($page == 'detail_berita') {
            include "page/detail_berita.php";
        } elseif ($page == 'detail_artikel') {
            include "page/detail_artikel.php";
        }
        ?>
    </div>
    
    <?php include "footer.php"; ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>