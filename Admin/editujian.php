<!DOCTYPE html>
<html>
    <?php
        ob_start();
        session_start();
        if(!isset($_SESSION['useremail']))
        header("location:login.php"); 
    ?>
    
    <?php include "bagiankode/head.php";?>
    <body class="sb-nav-fixed">
    <?php include "bagiankode/menunav.php";?>
        
        <div id="layoutSidenav">
            
            <?php
                include "bagiankode/menu.php";
            ?>
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">Dashboard</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item active">Dashboard</li>
                        </ol>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title></title>
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.9/css/select2.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.13.1/font/bootstrap-icons.min.css">
</head>
<body>

<?php
include('includes/config.php');

$NPM = $_GET["ubahujian"]; 

$edit = mysqli_query($conn, "SELECT * FROM ujian_skripsi WHERE mhs_NPM ='$NPM'");
$row_edit = mysqli_fetch_array($edit);

$editmhs = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE mhs_NPM ='$NPM'");
$row_edit2 = mysqli_fetch_array($editmhs);



$datadosen = mysqli_query($conn, "SELECT * FROM dosen");
$datamhs = mysqli_query($conn, "SELECT * FROM mahasiswa");

if (isset($_POST['Ubah'])) {
    
    $dosen_NIDN = $_POST['nidnDOSEN'];
    $Tgl_Ujian = $_POST['Tgl_Ujian'];
    $Waktu = $_POST['Waktu'];
    
    $file_lama = $row_edit['Foto_Ujian'];
    
    $Foto_Ujian = $_FILES['Foto_Ujian']['name'];
    $Dokumen_tmp = $_FILES['Foto_Ujian']['tmp_name'];
    
    $file_upload_nama = $file_lama;
    
    if (!empty($Foto_Ujian)) {
        
        $file_ext = strtolower(pathinfo($Foto_Ujian, PATHINFO_EXTENSION));
        $target_path = 'images/' . $Foto_Ujian;

        if ($file_ext == "jpg" || $file_ext == "jpeg") { 
            
            if (move_uploaded_file($Dokumen_tmp, $target_path)) {
                
                if (!empty($file_lama) && file_exists('images/'.$file_lama) && $file_lama != $Foto_Ujian) {
                    unlink('images/'.$file_lama);
                }
                $file_upload_nama = $Foto_Ujian;
            } else {
                echo "<script>alert('Gagal mengunggah foto. Cek izin folder images/! Menggunakan file lama.');</script>";
            }
        } else {
            echo "<script>alert('File HARUS dalam bentuk JPG atau JPEG. Menggunakan file lama.');</script>";
        }
    } 
    
    mysqli_query($conn, "UPDATE ujian_skripsi SET 
        dosen_NIDN = '$dosen_NIDN', 
        Tgl_Ujian = '$Tgl_Ujian', 
        Waktu = '$Waktu', 
        Foto_Ujian = '$file_upload_nama'
    WHERE mhs_NPM='$NPM'");

    header('Location: inputujian.php');
    exit;
}
?>

        <div class="row">
        <div class="col-1"></div>
        <div class="col-10">
        <form method="POST" enctype="multipart/form-data">
        <div class="row mb-3">

            <label for="npmMHS" class="col-sm-2 col-form-label">NPM Mahasiswa</label>
            <div class="col-sm-10">
                <select class="form-control" id="npmMHS" name="npmMHS">
                    <option value="<?php echo $row_edit['mhs_NPM'] ?>">
                        <?php echo $row_edit['mhs_NPM'] ?> - <?php echo $row_edit2['mhs_Nama'] ?>
                    </option>
                    
                    <?php mysqli_data_seek($datamhs, 0); ?>
                    <?php while($row = mysqli_fetch_array($datamhs)) 
                    { 
                        if ($row["mhs_NPM"] != $row_edit['mhs_NPM']) {
                    ?>
                        <option value="<?php echo $row["mhs_NPM"] ?>">
                            <?php echo $row['mhs_NPM'] ?> - <?php echo $row['mhs_Nama'] ?>
                        </option>
                    <?php 
                        }
                    } ?>
                </select>
            </div>
        </div>

        <div class="row mb-3">
                <label for="nidnDOSEN" class="col-sm-2 col-form-label">NIDN Dosen</label>
                    <div class="col-sm-10">
                        <select class="form-control" id="nidnDOSEN" name="nidnDOSEN">
                        <option>Cari NIDN Dosen</option>
                        <?php while ($row = mysqli_fetch_array($datadosen)) { ?>
                        <option value="<?php echo $row['dosen_NIDN']; ?>" 
                            <?php if ($row_edit['dosen_NIDN'] == $row['dosen_NIDN']) echo 'selected'; ?>> 
                            <?php echo $row['dosen_NIDN']; ?> - <?php echo $row['dosen_Nama']; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
        </div>

        <div class="row mb-3">
            <label for="Tgl_Ujian" class="col-sm-2 col-form-label">Tanggal ujian</label>
            <div class="col-sm-10">
                <input type="date" class="form-control" id="Tgl_Ujian" name="Tgl_Ujian" placeholder="Tanggal Ujian"
                value="<?php echo $row_edit["Tgl_Ujian"] ?>">
            </div>
        </div>

        <div class="row mb-3">
            <label for="Waktu" class="col-sm-2 col-form-label">Waktu ujian</label>
            <div class="col-sm-10">
                <input type="time" class="form-control" id="Waktu" name="Waktu" placeholder="Waktu Ujian"
                value="<?php echo $row_edit["Waktu"] ?>">
            </div>
        </div>

        <div class="row mb-3">
            <label for="Foto_Ujian" class="col-sm-2 col-form-label">Foto Ujian</label>
            <div class="col-sm-10">
                <input type="file" class="form-control" id="Foto_Ujian" name="Foto_Ujian">
                <p class="help-block">File lama: **<?php echo $row_edit["Foto_Ujian"]; ?>** (Unggah Foto Baru: JPG/JPEG)</p>
            </div>
        </div>
        
            <div class="form-group row">
                <div class="col-sm-2"></div>
                <div class="col-sm-10">
                    <input type="submit" class="btn btn-success" value="Ubah" name="Ubah">
                    <a href="inputujian.php" class="btn btn-danger">Batal</a>
                </div>
            </div>
        </form>
    </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script type="text/javascscript" src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.9/js/select2.min.js"></script>

    </body>
    </div>
        </main>
            <?php
                include "bagiankode/footer.php";
            ?>
            </div>
        </div>
        <?php
            include "bagiankode/jsscript.php";
        ?>
    </body>
</html>