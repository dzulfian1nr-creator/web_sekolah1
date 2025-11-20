<div class="container my-5">
    <h2 class="mb-4">Berita Terkini</h2>
    
    <div class="row">
        <?php
        $query = mysqli_query($koneksi, "SELECT * FROM berita ORDER BY id DESC");
        if (mysqli_num_rows($query) > 0) {
            while ($data = mysqli_fetch_array($query)) {
        ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <img src="assets/images/<?php echo $data['gambar']; ?>" class="card-img-top" alt="<?php echo $data['judul']; ?>">
                <div class="card-body">
                    <h5 class="card-title"><?php echo $data['judul']; ?></h5>
                    <p class="card-text"><?php echo substr($data['isi'], 0, 150); ?>...</p>
                    <a href="?page=detail_berita&id=<?php echo $data['id']; ?>" class="btn btn-sm btn-success">Baca Selengkapnya</a>
                </div>
                <div class="card-footer text-muted">
                    <small><?php echo date('d F Y', strtotime($data['tanggal'])); ?></small>
                </div>
            </div>
        </div>
        <?php 
            }
        } else {
            echo "<div class='col-12'><p>Belum ada berita</p></div>";
        }
        ?>
    </div>
</div>