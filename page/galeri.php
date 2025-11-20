<div class="container my-5">
    <h2 class="mb-4">Galeri Foto</h2>
    
    <div class="row g-3">
        <?php
        $query = mysqli_query($koneksi, "SELECT * FROM galeri ORDER BY id DESC");
        if (mysqli_num_rows($query) > 0) {
            while ($data = mysqli_fetch_array($query)) {
        ?>
        <div class="col-md-3 col-sm-6">
            <div class="card">
                <a href="assets/images/<?php echo $data['foto']; ?>" data-lightbox="galeri" data-title="<?php echo $data['judul']; ?>">
                    <img src="assets/images/<?php echo $data['foto']; ?>" class="card-img-top" alt="<?php echo $data['judul']; ?>">
                </a>
                <div class="card-body">
                    <h6 class="card-title"><?php echo $data['judul']; ?></h6>
                    <p class="card-text text-muted small"><?php echo date('d F Y', strtotime($data['tanggal'])); ?></p>
                </div>
            </div>
        </div>
        <?php 
            }
        } else {
            echo "<div class='col-12'><p>Belum ada foto di galeri</p></div>";
        }
        ?>
    </div>
</div>