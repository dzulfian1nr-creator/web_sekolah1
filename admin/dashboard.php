<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
include "../koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - MTsN 1 Lumajang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .sidebar {
            min-height: 100vh;
            background-color: #343a40;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,.75);
        }
        .sidebar .nav-link:hover {
            color: white;
        }
        .sidebar .nav-link.active {
            color: white;
            background-color: #0d6efd;
        }
        .content {
            padding: 20px;
        }
        .stat-card {
            border-left: 4px solid;
        }
        .stat-card.berita {
            border-left-color: #0d6efd;
        }
        .stat-card.artikel {
            border-left-color: #198754;
        }
        .stat-card.galeri {
            border-left-color: #dc3545;
        }
        .stat-card.kegiatan {
            border-left-color: #fd7e14;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-3 col-lg-2 px-0 sidebar">
                <div class="d-flex flex-column p-3 text-white">
                    <a href="dashboard.php" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
                        <img src="../assets/images/logo.png" alt="Logo" height="30" class="me-2">
                        <span class="fs-4">Admin</span>
                    </a>
                    <hr>
                    <ul class="nav nav-pills flex-column mb-auto">
                        <li class="nav-item">
                            <a href="dashboard.php" class="nav-link active">
                                <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                            </a>
                        </li>
                        <li>
                            <a href="berita/" class="nav-link">
                                <i class="fas fa-newspaper me-2"></i> Berita
                            </a>
                        </li>
                        <li>
                            <a href="artikel/" class="nav-link">
                                <i class="fas fa-file-alt me-2"></i> Artikel
                            </a>
                        </li>
                        <li>
                            <a href="galeri/" class="nav-link">
                                <i class="fas fa-images me-2"></i> Galeri
                            </a>
                        </li>
                        <li>
                            <a href="kegiatan/" class="nav-link">
                                <i class="fas fa-calendar-alt me-2"></i> Kegiatan
                            </a>
                        </li>
                    </ul>
                    <hr>
                    <div class="dropdown">
                        <a href="logout.php" class="d-flex align-items-center text-white text-decoration-none">
                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-9 col-lg-10 content">
                <h2 class="mb-4">Dashboard</h2>
                
                <div class="row mb-4">
                    <div class="col-md-3 mb-3">
                        <div class="card stat-card berita">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6>Total Berita</h6>
                                        <h3>
                                            <?php 
                                            $query = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM berita");
                                            $result = mysqli_fetch_array($query);
                                            echo $result['total'];
                                            ?>
                                        </h3>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-newspaper fa-2x text-primary"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <div class="card stat-card artikel">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6>Total Artikel</h6>
                                        <h3>
                                            <?php 
                                            $query = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM artikel");
                                            $result = mysqli_fetch_array($query);
                                            echo $result['total'];
                                            ?>
                                        </h3>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-file-alt fa-2x text-success"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <div class="card stat-card galeri">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6>Total Galeri</h6>
                                        <h3>
                                            <?php 
                                            $query = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM galeri");
                                            $result = mysqli_fetch_array($query);
                                            echo $result['total'];
                                            ?>
                                        </h3>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-images fa-2x text-danger"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <div class="card stat-card kegiatan">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6>Total Kegiatan</h6>
                                        <h3>
                                            <?php 
                                            $query = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM kegiatan");
                                            $result = mysqli_fetch_array($query);
                                            echo $result['total'];
                                            ?>
                                        </h3>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-calendar-alt fa-2x text-warning"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">Berita Terbaru</h5>
                            </div>
                            <div class="card-body">
                                <?php
                                $query = mysqli_query($koneksi, "SELECT * FROM berita ORDER BY id DESC LIMIT 5");
                                if (mysqli_num_rows($query) > 0) {
                                    echo "<ul class='list-group list-group-flush'>";
                                    while ($data = mysqli_fetch_array($query)) {
                                        echo "<li class='list-group-item d-flex justify-content-between align-items-center'>";
                                        echo "<div>";
                                        echo "<h6 class='mb-1'>" . $data['judul'] . "</h6>";
                                        echo "<small class='text-muted'>" . date('d F Y', strtotime($data['tanggal'])) . "</small>";
                                        echo "</div>";
                                        echo "<a href='berita/edit.php?id=" . $data['id'] . "' class='btn btn-sm btn-outline-primary'><i class='fas fa-edit'></i></a>";
                                        echo "</li>";
                                    }
                                    echo "</ul>";
                                } else {
                                    echo "<p>Belum ada berita</p>";
                                }
                                ?>
                                <div class="mt-3">
                                    <a href="berita/" class="btn btn-sm btn-primary">Lihat Semua</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">Kegiatan Mendatang</h5>
                            </div>
                            <div class="card-body">
                                <?php
                                $query = mysqli_query($koneksi, "SELECT * FROM kegiatan WHERE tanggal >= CURDATE() ORDER BY tanggal ASC LIMIT 5");
                                if (mysqli_num_rows($query) > 0) {
                                    echo "<ul class='list-group list-group-flush'>";
                                    while ($data = mysqli_fetch_array($query)) {
                                        echo "<li class='list-group-item d-flex justify-content-between align-items-center'>";
                                        echo "<div>";
                                        echo "<h6 class='mb-1'>" . $data['kegiatan'] . "</h6>";
                                        echo "<small class='text-muted'>" . date('d F Y', strtotime($data['tanggal'])) . "</small>";
                                        echo "</div>";
                                        echo "<a href='kegiatan/edit.php?id=" . $data['id'] . "' class='btn btn-sm btn-outline-primary'><i class='fas fa-edit'></i></a>";
                                        echo "</li>";
                                    }
                                    echo "</ul>";
                                } else {
                                    echo "<p>Belum ada kegiatan mendatang</p>";
                                }
                                ?>
                                <div class="mt-3">
                                    <a href="kegiatan/" class="btn btn-sm btn-primary">Lihat Semua</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>