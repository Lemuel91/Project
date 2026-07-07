<?php
// [cite: 438] Awal kode PHP
include "includes/config.php"; // [cite: 439]

if(isset($_GET['hapusbimbingan'])) // [cite: 440]
{
    $NPM = $_GET["hapusbimbingan"]; // [cite: 442]
    
    // Opsional: Hapus file fisik jika ada
    $check_sql = "SELECT bimbingan_Dokumen FROM bimbingan_skripsi WHERE mhs_NPM = '$NPM'";
    $check_result = mysqli_query($conn, $check_sql);
    $existing_bimbingan = mysqli_fetch_assoc($check_result);
    if ($existing_bimbingan && $existing_penasihat['bimbingan_Dokumen'] != '' && file_exists('docsbimbingan/' . $existing_bimbingan['bimbingan_FILE'])) {
        unlink('docsbimbingan/' . $existing_bimbingan['bimbingan_Dokumen']);
    }

    // [cite: 442] Query DELETE
    mysqli_query($conn, "DELETE FROM bimbingan_skripsi WHERE mhs_NPM = '$NPM'");

    // [cite: 443, 475] Menampilkan alert
    echo "<script>alert('DATA BERHASIL DIHAPUS');
    document.location='inputbimbingan.php'</script>"; // [cite: 444, 476] Redirect ke halaman utama
}
// [cite: 447] Akhir kode PHP
?>