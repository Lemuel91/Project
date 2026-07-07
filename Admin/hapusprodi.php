<?php

include "includes/config.php"; 

if(isset($_GET['hapusprodi'])) 
{
    $NPM = $_GET["hapusprodi"]; 

    mysqli_query($conn, "DELETE FROM prodi WHERE mhs_NPM = '$NPM'");

    echo "<script>alert('DATA BERHASIL DIHAPUS');
    document.location='inputprodi.php'</script>";
}
?>
