<?php
include 'includes/config.php';

    $sql = "SELECT * FROM peserta_skripsi ps
                JOIN dosen d ON ps.dosen_NIDN = d.dosen_NIDN
                JOIN mahasiswa m ON ps.mhs_NPM = m.mhs_NPM";

    $query = mysqli_query($conn, $sql);
    $data_skripsi = [];
    while ($row = mysqli_fetch_assoc($query)){
        $data_skripsi[] = $row;
    }
?>


<?php foreach ($data_skripsi as $d) : ?>
    
    <div class="d-flex" style="margin-top: 15px;">
        <div class="flex-shrink-0">
            <img src="../admin/images/<?php echo $d['peserta_DOKUMEN'];?>" width="110" height="85" style="object-fit: cover;" alt="Document">

        </div>
        <div class="flex-grow-1 ms-3">
            <h3 style="margin-bottom: 5px; font-size: 1.25rem;"><?= $d['peserta_JUDUL']; ?></h3>
            <p>
                Peserta Skripsi dengan NPM - [<?= $d['mhs_NPM']; ?>]
                berada pada Semester <?= $d['peserta_SMT']; ?>
                dengan tahun akademik <?= $d['peserta_THAKD']; ?>.
                Mahasiswa ini dibimbing oleh <?= $d['dosen_Nama']; ?>
                dengan NIDN - [<?= $d['dosen_NIDN']; ?>].
            </p>
        </div>
    </div>

<?php endforeach; ?>