<?php
include 'includes/config.php';

    $query_ruangan = mysqli_query($conn, "SELECT * FROM ruangan_skripsi");
    $data_skripsi = [];
    while ($row = mysqli_fetch_assoc($query_ruangan)){
        $data_skripsi[] = $row;
    }
?>

<?php foreach ($data_skripsi as $R) : ?>
    <div class="card mb-3">
        <div class="card-body">
            <h5 class="card-title text-info mb-3">
                Ruangan: <?php echo $R['Nama_Ruangan']; ?>
            </h5>
            
            <ul class="list-unstyled mb-0">
                <li class="mb-1">
                    NPM Mahasiswa: <?php echo $R['mhs_NPM']; ?>
                </li>
                <li class="mb-1">
                    NIDN Dosen: <?php echo $R['dosen_NIDN']; ?>
                </li>
            </ul>

        </div>
    </div>
<?php endforeach; ?>
