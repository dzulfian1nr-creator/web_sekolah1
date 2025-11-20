<div class="hero-section">
    <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="assets/images/slide1.jpg" class="d-block w-100" alt="Slide 1">
                <div class="carousel-caption d-none d-md-block">
                    <h2>Selamat Datang di MTsN 1 Lumajang</h2>
                    <p>Madrasah Hebat, Bermartabat, dan Religius</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="assets/images/slide2.jpg" class="d-block w-100" alt="Slide 2">
                <div class="carousel-caption d-none d-md-block">
                    <h2>Prestasi Gemilang Siswa-Siswi</h2>
                    <p>Mengukir prestasi di berbagai bidang akademik dan non-akademik</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="assets/images/slide3.jpg" class="d-block w-100" alt="Slide 3">
                <div class="carousel-caption d-none d-md-block">
                    <h2>Fasilitas Pembelajaran Modern</h2>
                    <p>Mendukung proses belajar mengajar yang efektif dan menyenangkan</p>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>
</div>

<div class="container my-5">
    <div class="row">
        <div class="col-md-8">
            <h3 class="mb-4">Berita Terbaru</h3>
            <div class="row">
                <?php
                $query = mysqli_query($koneksi, "SELECT * FROM berita ORDER BY id DESC LIMIT 3");
                while ($data = mysqli_fetch_array($query)) {
                ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <img src="assets/images/<?php echo $data['gambar']; ?>" class="card-img-top" alt="<?php echo $data['judul']; ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $data['judul']; ?></h5>
                            <p class="card-text"><?php echo substr($data['isi'], 0, 100); ?>...</p>
                            <a href="?page=detail_berita&id=<?php echo $data['id']; ?>" class="btn btn-sm btn-success">Baca Selengkapnya</a>
                        </div>
                        <div class="card-footer text-muted">
                            <small><?php echo date('d F Y', strtotime($data['tanggal'])); ?></small>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
            
            <h3 class="mb-4 mt-5">Artikel Terkini</h3>
            <div class="row">
                <?php
                $query = mysqli_query($koneksi, "SELECT * FROM artikel ORDER BY id DESC LIMIT 2");
                while ($data = mysqli_fetch_array($query)) {
                ?>
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $data['judul']; ?></h5>
                            <p class="card-text"><?php echo substr($data['konten'], 0, 150); ?>...</p>
                            <p class="text-muted">Oleh: <?php echo $data['penulis']; ?></p>
                            <a href="?page=detail_artikel&id=<?php echo $data['id']; ?>" class="btn btn-sm btn-success">Baca Selengkapnya</a>
                        </div>
                        <div class="card-footer text-muted">
                            <small><?php echo date('d F Y', strtotime($data['tanggal'])); ?></small>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Agenda Kegiatan</h5>
                </div>
                <div class="card-body">
                    <?php
                    $query = mysqli_query($koneksi, "SELECT * FROM kegiatan ORDER BY tanggal ASC LIMIT 5");
                    if (mysqli_num_rows($query) > 0) {
                        while ($data = mysqli_fetch_array($query)) {
                    ?>
                    <div class="mb-3 pb-3 border-bottom">
                        <h6><?php echo $data['kegiatan']; ?></h6>
                        <p class="mb-1"><i class="far fa-calendar"></i> <?php echo date('d F Y', strtotime($data['tanggal'])); ?></p>
                        <p class="mb-0"><?php echo substr($data['deskripsi'], 0, 50); ?>...</p>
                    </div>
                    <?php 
                        }
                    } else {
                        echo "<p>Belum ada agenda kegiatan</p>";
                    }
                    ?>
                    <a href="?page=kegiatan" class="btn btn-sm btn-outline-success">Lihat Semua</a>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Galeri Foto</h5>
                </div>
                <div class="card-body">
                    <div class="row g-2">
                        <?php
                        $query = mysqli_query($koneksi, "SELECT * FROM galeri ORDER BY id DESC LIMIT 6");
                        while ($data = mysqli_fetch_array($query)) {
                        ?>
                        <div class="col-4">
                            <a href="assets/images/<?php echo $data['foto']; ?>" data-lightbox="galeri" data-title="<?php echo $data['judul']; ?>">
                                <img src="assets/images/<?php echo $data['foto']; ?>" class="img-fluid rounded" alt="<?php echo $data['judul']; ?>">
                            </a>
                        </div>
                        <?php } ?>
                    </div>
                    <div class="text-center mt-3">
                        <a href="?page=galeri" class="btn btn-sm btn-outline-success">Lihat Semua</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>