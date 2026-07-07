<?php
include 'includes/config.php';

    $query_prodi = mysqli_query($conn, "SELECT * FROM prodi");
    $data_prodi = [];
    while ($row = mysqli_fetch_assoc($query_prodi)){
        $data_prodi[] = $row;
    }
?>


<?php foreach ($data_prodi as $pro) : ?>
    <div class="card mb-3">
        <div class="card-body">
            <h5 class="card-title text-danger mb-3">
                Prodi: <?php echo $pro['nama_prodi']; ?> 
                (<?php echo $pro['kode_prodi']; ?>)
            </h5>
            
            <ul class="list-unstyled mb-0">
                <li class="mb-1">
                    Kode Prodi: <?php echo $pro['kode_prodi']; ?>
                </li>
                <li class="mb-1">
                    NPM Mahasiswa: <?php echo $pro['mhs_NPM']; ?>
                </li>
                <li class="mb-1">
                    Ketua Prodi: <?php echo $pro['ketua_prodi']; ?>
                </li>
                <li class="mb-1">
                    Fakultas: <?php echo $pro['fakultas_prodi']; ?>
                </li>
            </ul>

        </div>
    </div>
<?php endforeach; ?>