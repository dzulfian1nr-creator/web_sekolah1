<?php
include "./koneksi.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = mysqli_query($koneksi, "SELECT * FROM artikel WHERE id=$id");
    $data = mysqli_fetch_array($query);
    
    if (!$data) {
        echo "<script>alert('Artikel tidak ditemukan'); window.location.href='?page=artikel';</script>";
        exit();
    }
} else {
    header("Location: ?page=artikel");
    exit();
}
?>

<div class="container my-5">
    <div class="row">
        <div class="col-md-8">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="?page=artikel">Artikel</a></li>
                    <li class="breadcrumb-item active"><?php echo $data['judul']; ?></li>
                </ol>
            </nav>
            
            <div class="card">
                <div class="card-body">
                    <h1 class="card-title"><?php echo $data['judul']; ?></h1>
                    <p class="text-muted">
                        <i class="far fa-user"></i> <?php echo $data['penulis']; ?> | 
                        <i class="far fa-calendar"></i> <?php echo date('d F Y', strtotime($data['tanggal'])); ?>
                    </p>
                    <div class="card-text">
                        <?php echo nl2br($data['konten']); ?>
                    </div>
                </div>
            </div>
            
            <div class="mt-4">
                <a href="?page=artikel" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali ke Artikel
                </a>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Artikel Lainnya</h5>
                </div>
                <div class="card-body">
                    <?php
                    $query_lain = mysqli_query($koneksi, "SELECT * FROM artikel WHERE id != $id ORDER BY id DESC LIMIT 5");
                    if (mysqli_num_rows($query_lain) > 0) {
                        while ($data_lain = mysqli_fetch_array($query_lain)) {
                    ?>
                    <div class="mb-3 pb-3 border-bottom">
                        <h6><a href="?page=detail_artikel&id=<?php echo $data_lain['id']; ?>" class="text-decoration-none"><?php echo $data_lain['judul']; ?></a></h6>
                        <small class="text-muted">Oleh: <?php echo $data_lain['penulis']; ?></small>
                    </div>
                    <?php 
                        }
                    } else {
                        echo "<p>Tidak ada artikel lain</p>";
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>