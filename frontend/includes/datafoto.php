<?php
include 'includes/config.php';

    $sql = "SELECT ujian_skripsi.*, bimbingan_skripsi.peserta_JUDUL
            FROM ujian_skripsi
            LEFT JOIN bimbingan_skripsi ON ujian_skripsi.mhs_NPM = bimbingan_skripsi.mhs_NPM";

    $query = mysqli_query($conn, $sql);
    $data_ujian = [];
    while ($row = mysqli_fetch_assoc($query)){
        $data_ujian[] = $row;
    }
?>

<?php foreach ($data_ujian as $d) : ?>

    <figure class="col-lg-4 col-sm-6 col-xs-12">
        <img src="../admin/images/<?php echo $d['Foto_Ujian'];?>" width="360px" height="auto" style="object-fit: cover;" alt="Document">
        <figcaption class="figure-caption">
            <?php echo $d['peserta_JUDUL'];?>
        </figcaption>
    </figure>


<?php endforeach; ?>