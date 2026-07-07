<?php

include "includes/config.php"; 

if(isset($_GET['hapuscuti'])) 
{
    $NPM = $_GET["hapuscuti"]; 

    mysqli_query($conn, "DELETE FROM cuti_dosen WHERE mhs_NPM = '$NPM'");

    echo "<script>alert('DATA BERHASIL DIHAPUS');
    document.location='inputcuti.php'</script>";
}
?>
