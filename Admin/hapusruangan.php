<?php

include "includes/config.php"; 

if(isset($_GET['hapusruangan'])) 
{
    $NPM = $_GET["hapusruangan"]; 

    mysqli_query($conn, "DELETE FROM ruangan_skripsi WHERE mhs_NPM = '$NPM'");

    echo "<script>alert('DATA BERHASIL DIHAPUS');
    document.location='inputruangan.php'</script>";
}
?>
