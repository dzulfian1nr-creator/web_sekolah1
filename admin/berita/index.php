<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}
include "../../koneksi.php";

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    
    // Hapus gambar terkait
    $query = mysqli_query($koneksi, "SELECT gambar FROM berita WHERE id=$id");
    $data = mysqli_fetch_array($query);
    if (file_exists("../../assets/images/" . $data['gambar'])) {
        unlink("../../assets/images/" . $data['gambar']);
    }
    
    mysqli_query($koneksi, "DELETE FROM berita WHERE id=$id");
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Berita - MTsN 1 Lumajang</title>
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
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-3 col-lg-2 px-0 sidebar">
                <div class="d-flex flex-column p-3 text-white">
                    <a href="../dashboard.php" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
                        <img src="../../assets/images/logo.png" alt="Logo" height="30" class="me-2">
                        <span class="fs-4">Admin</span>
                    </a>
                    <hr>
                    <ul class="nav nav-pills flex-column mb-auto">
                        <li class="nav-item">
                            <a href="../dashboard.php" class="nav-link">
                                <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                            </a>
                        </li>
                        <li>
                            <a href="index.php" class="nav-link active">
                                <i class="fas fa-newspaper me-2"></i> Berita
                            </a>
                        </li>
                        <li>
                            <a href="../artikel/" class="nav-link">
                                <i class="fas fa-file-alt me-2"></i> Artikel
                            </a>
                        </li>
                        <li>
                            <a href="../galeri/" class="nav-link">
                                <i class="fas fa-images me-2"></i> Galeri
                            </a>
                        </li>
                        <li>
                            <a href="../kegiatan/" class="nav-link">
                                <i class="fas fa-calendar-alt me-2"></i> Kegiatan
                            </a>
                        </li>
                    </ul>
                    <hr>
                    <div class="dropdown">
                        <a href="../logout.php" class="d-flex align-items-center text-white text-decoration-none">
                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-9 col-lg-10 content">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>Kelola Berita</h2>
                    <a href="tambah.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Tambah Berita
                    </a>
                </div>
                
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Gambar</th>
                                        <th>Judul</th>
                                        <th>Tanggal</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $query = mysqli_query($koneksi, "SELECT * FROM berita ORDER BY id DESC");
                                    $no = 1;
                                    if (mysqli_num_rows($query) > 0) {
                                        while ($data = mysqli_fetch_array($query)) {
                                    ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td>
                                            <img src="../../assets/images/<?php echo $data['gambar']; ?>" width="80" alt="<?php echo $data['judul']; ?>">
                                        </td>
                                        <td><?php echo $data['judul']; ?></td>
                                        <td><?php echo date('d F Y', strtotime($data['tanggal'])); ?></td>
                                        <td>
                                            <a href="edit.php?id=<?php echo $data['id']; ?>" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <a href="index.php?hapus=<?php echo $data['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus berita ini?')">
                                                <i class="fas fa-trash"></i> Hapus
                                            </a>
                                        </td>
                                    </tr>
                                    <?php 
                                        }
                                    } else {
                                        echo "<tr><td colspan='5' class='text-center'>Belum ada berita</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>