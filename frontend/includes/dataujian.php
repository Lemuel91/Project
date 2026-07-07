<?php
include 'includes/config.php';

    $sql = "SELECT ujian_skripsi.*, dosen.dosen_Nama, mahasiswa.mhs_Nama
            FROM ujian_skripsi
            INNER JOIN dosen ON ujian_skripsi.dosen_NIDN = dosen.dosen_NIDN
            INNER JOIN mahasiswa ON ujian_skripsi.mhs_NPM = mahasiswa.mhs_NPM";

    $query = mysqli_query($conn, $sql);
    $data_ujian = [];
    while ($row = mysqli_fetch_assoc($query)){
        $data_ujian[] = $row;
    }
?>

<?php foreach ($data_ujian as $d) : ?>

    <a href="#" class="list-group-item list-group-item-action" aria-current="true">
        <div class="d-flex w-100 justify-content-between">
            <h5 class="mb-1">Jadwal Ujian Skripsi</h5> 
            
            <small>Tanggal Ujian: <?= $d['Tgl_Ujian']; ?> | Waktu: <?= $d['Waktu']; ?></small>
        </div>

        <p class="mb-1">NPM & Nama Mahasiswa: [<?= $d['mhs_NPM']; ?>] - **<?= $d['mhs_Nama']; ?>**</p>
        
        <small>Pembimbing: [<?= $d['dosen_NIDN']; ?>] - **<?= $d['dosen_Nama']; ?>**</small>
    </a>
        
<?php endforeach; ?>