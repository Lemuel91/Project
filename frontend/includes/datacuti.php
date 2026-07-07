<?php
include 'includes/config.php';
    $query_cuti = mysqli_query($conn, "SELECT * FROM cuti_dosen");
    $data_cuti = [];
    while ($row = mysqli_fetch_assoc($query_cuti)){
        $data_cuti[] = $row;
    }
?>

<?php foreach ($data_cuti as $cuti) : ?>
    <div class="card mb-3">
        <div class="card-body">
            <h5 class="card-title text-secondary mb-3">
                DENGAN NIDN DOSEN: <?php echo $cuti['dosen_NIDN']; ?> 
            </h5>
            
            <ul class="list-unstyled mb-0">
                <li class="mb-1">
                    Tanggal Mulai: <?php echo $cuti['tgl_mulai']; ?>
                </li>
                <li class="mb-1">
                    Tanggal Selesai: <?php echo $cuti['tgl_selesai']; ?>
                </li>
                <li class="mb-1">
                    Keterangan Cuti: <?php echo $cuti['keterangan_cuti']; ?>
                </li>
            </ul>

        </div>
    </div>
<?php endforeach; ?>