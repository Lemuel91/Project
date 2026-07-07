<?php

include "includes/config.php"; 

if(isset($_GET['hapuspeserta'])) 
{
    $NPM = $_GET["hapuspeserta"]; 
    
    $check_sql = "SELECT peserta_DOKUMEN FROM peserta_skripsi WHERE mhs_NPM = '$NPM'";
    $check_result = mysqli_query($conn, $check_sql);
    $existing_peserta = mysqli_fetch_assoc($check_result);
    if ($existing_peserta && $existing_peserta['peserta_DOKUMEN'] != '' && file_exists('images/' . $existing_peserta['peserta_DOKUMEN'])) {
        unlink('images/' . $existing_peserta['peserta_DOKUMEN']);
    }

    mysqli_query($conn, "DELETE FROM peserta_skripsi WHERE mhs_NPM = '$NPM'");

    echo "<script>alert('DATA BERHASIL DIHAPUS');
    document.location='inputpeserta.php'</script>";
}
?>