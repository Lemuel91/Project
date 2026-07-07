<?php
// [cite: 438] Awal kode PHP
include "includes/config.php"; // [cite: 439]

if(isset($_GET['hapusujian'])) // [cite: 440]
{
    $NPM = $_GET["hapusujian"]; // [cite: 442]
    
    // Opsional: Hapus file fisik jika ada
    $check_sql = "SELECT Foto_Ujian FROM ujian_skripsi WHERE mhs_NPM = '$NPM'";
    $check_result = mysqli_query($conn, $check_sql);
    $existing_ujian = mysqli_fetch_assoc($check_result);
    if ($existing_ujian && $existing_penasihat['Foto_Ujian'] != '' && file_exists('docsujian/' . $existing_ujian['ujian_FILE'])) {
        unlink('docsujian/' . $existing_ujian['Foto_Ujian']);
    }

    // [cite: 442] Query DELETE
    mysqli_query($conn, "DELETE FROM ujian_skripsi WHERE mhs_NPM = '$NPM'");

    // [cite: 443, 475] Menampilkan alert
    echo "<script>alert('DATA BERHASIL DIHAPUS');
    document.location='inputujian.php'</script>"; // [cite: 444, 476] Redirect ke halaman utama
}
// [cite: 447] Akhir kode PHP
?>