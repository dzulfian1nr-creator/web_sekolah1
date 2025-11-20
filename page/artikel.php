<div class="container my-5">
    <h2 class="mb-4">Artikel</h2>
    
    <div class="row">
        <?php
        $query = mysqli_query($koneksi, "SELECT * FROM artikel ORDER BY id DESC");
        if (mysqli_num_rows($query) > 0) {
            while ($data = mysqli_fetch_array($query)) {
        ?>
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title"><?php echo $data['judul']; ?></h5>
                    <p class="card-text"><?php echo substr($data['konten'], 0, 200); ?>...</p>
                    <p class="text-muted">Oleh: <?php echo $data['penulis']; ?></p>
                    <a href="?page=detail_artikel&id=<?php echo $data['id']; ?>" class="btn btn-sm btn-success">Baca Selengkapnya</a>
                </div>
                <div class="card-footer text-muted">
                    <small><?php echo date('d F Y', strtotime($data['tanggal'])); ?></small>
                </div>
            </div>
        </div>
        <?php 
            }
        } else {
            echo "<div class='col-12'><p>Belum ada artikel</p></div>";
        }
        ?>
    </div>
</div>