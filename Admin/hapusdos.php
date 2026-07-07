<?php
include "includes/config.php"; 

if (isset($_GET['hapusprodi'])) {
    $kode_prodi = $_GET["hapusprodi"];

    mysqli_query($conn, "DELETE FROM prodi WHERE kode_prodi = '$kode_prodi'");

    echo "<script>
        alert('DATA PROGRAM STUDI BERHASIL DIHAPUS');
        document.location='inputprodi.php';
    </script>";
}

?>