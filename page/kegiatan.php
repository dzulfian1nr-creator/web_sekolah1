<div class="container my-5">
    <h2 class="mb-4">Agenda Kegiatan</h2>
    
    <div class="card">
        <div class="card-body">
            <?php
            $query = mysqli_query($koneksi, "SELECT * FROM kegiatan ORDER BY tanggal ASC");
            if (mysqli_num_rows($query) > 0) {
            ?>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Kegiatan</th>
                            <th>Tanggal</th>
                            <th>Deskripsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($data = mysqli_fetch_array($query)) { ?>
                        <tr>
                            <td><?php echo $data['kegiatan']; ?></td>
                            <td><?php echo date('d F Y', strtotime($data['tanggal'])); ?></td>
                            <td><?php echo $data['deskripsi']; ?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
            <?php 
            } else {
                echo "<p>Belum ada agenda kegiatan</p>";
            }
            ?>
        </div>
    </div>
</div>