<?php
include "includes/config.php"; 
if(isset($_GET['hapuspenasihat'])) 
{
    $NPM = $_GET["hapuspenasihat"]; 
    
    $check_sql = "SELECT penasihat_FILE FROM penasihat WHERE mhs_NPM = '$NPM'";
    $check_result = mysqli_query($conn, $check_sql);
    $existing_penasihat = mysqli_fetch_assoc($check_result);
    if ($existing_penasihat && $existing_penasihat['penasihat_FILE'] != '' && file_exists('images/' . $existing_penasihat['penasihat_FILE'])) {
        unlink('images/' . $existing_penasihat['penasihat_FILE']);
    }

    mysqli_query($conn, "DELETE FROM penasihat WHERE mhs_NPM = '$NPM'");

    echo "<script>alert('DATA BERHASIL DIHAPUS');
    document.location='inputpenasihat.php'</script>"; 
}
?>