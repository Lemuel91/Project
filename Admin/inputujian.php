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
                        
                        <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
                        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.9/css/select2.min.css">
                        <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.13.1/font/bootstrap-icons.min.css">
                        
<?php
include('includes/config.php');

if (isset($_POST['Simpan'])) {
    $mhs_NPM = $_POST['npmMHS'];
    $dosen_NIDN = $_POST['nidnDOSEN'];
    $Tgl_Ujian = $_POST['Tgl_Ujian'];
    $Waktu = $_POST['Waktu'];
    $Foto_Ujian = $_FILES['Foto_Ujian']['name'];
    $Dokumen_tmp = $_FILES['Foto_Ujian']['tmp_name'];
    
    $file_valid = true; 
    
    if (!empty($Foto_Ujian)) {
        $file_ext = strtolower(pathinfo($Foto_Ujian, PATHINFO_EXTENSION));
        $target_path = 'images/' . $Foto_Ujian;
        
        if ($file_ext == "jpg" || $file_ext == "jpeg") {
            if (move_uploaded_file($Dokumen_tmp, $target_path)) {
                
            } else {
                echo "<script>alert('Gagal mengunggah foto. Periksa izin folder images/.');</script>";
                $Foto_Ujian = ""; 
                $file_valid = false;
            }
        } else {
            echo "<script>alert('File HARUS dalam bentuk JPG atau JPEG!');</script>";
            $Foto_Ujian = ""; 
            $file_valid = false;
        }
    } else {
        $Foto_Ujian = ""; 
    }
    
    if ($file_valid) {
        $insert_success = mysqli_query($conn, "INSERT INTO ujian_skripsi (mhs_NPM, dosen_NIDN, Tgl_Ujian, Waktu, Foto_Ujian) 
        VALUES ('$mhs_NPM', '$dosen_NIDN', '$Tgl_Ujian', '$Waktu', '$Foto_Ujian')");
        
        if ($insert_success) {
            header('location: inputujian.php');
            exit;
        }
    }
}

if(isset($_POST["kirim"])) {
    $search = $_POST["search"];
    $query = mysqli_query($conn, "select * from ujian_skripsi, dosen, mahasiswa 
    where mahasiswa.mhs_NPM = ujian_skripsi.mhs_NPM and ujian_skripsi.dosen_NIDN = dosen.dosen_NIDN and ujian_skripsi.mhs_NPM like '%" .$search. "%'");
} else {
    $query = mysqli_query($conn, "select * from ujian_skripsi, dosen, mahasiswa 
    where mahasiswa.mhs_NPM = ujian_skripsi.mhs_NPM and ujian_skripsi.dosen_NIDN = dosen.dosen_NIDN");
}

$datamhs = mysqli_query($conn, "select * from mahasiswa");
$datadosen = mysqli_query($conn, "select * from dosen");
?>

        <div class="row">
        <div class="col-lg-10 col-md-10 mx-auto"> 
        <form method="POST" enctype="multipart/form-data">
        <div class="row mb-3">

                <label for="nidnDOSEN" class="col-sm-2 col-form-label">NIDN Dosen</label>
                    <div class="col-sm-10">
                        <select class="form-control" id="nidnDOSEN" name="nidnDOSEN">
                        <option>Cari NIDN Dosen</option>
                        <?php while ($row = mysqli_fetch_array($datadosen)) { ?>
                        <option value="<?php echo $row['dosen_NIDN']; ?>">
                            <?php echo $row['dosen_NIDN']; ?> - <?php echo $row['dosen_Nama']; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
        </div>

            <div class="row mb-3">
                <label for="npmMHS" class="col-sm-2 col-form-label">NPM Mahasiswa</label>
                <div class="col-sm-10">
                    <select class="form-control" id="npmMHS" name="npmMHS">   
                <option>Cari NPM Mahasiswa</option>
                <?php mysqli_data_seek($datamhs, 0); ?> 
                <?php while ($row = mysqli_fetch_array($datamhs))
                { ?>
                    <option value="<?php echo $row['mhs_NPM']; ?>">
                        <?php echo $row['mhs_NPM']; ?> 
                        <?php echo $row['mhs_Nama']; ?>
                    </option>
                    <?php } ?>
                </select>
                </div>
            </div>

            <div class="row mb-3">
                <label for="Tgl_Ujian" class="col-sm-2 col-form-label">Tanggal ujian</label>
                <div class="col-sm-10">
                    <input type="date" class="form-control" id="Tgl_Ujian" name="Tgl_Ujian" placeholder="Tanggal Ujian">
                </div>
            </div>

            <div class="row mb-3">
                <label for="Waktu" class="col-sm-2 col-form-label">Waktu ujian</label>
                <div class="col-sm-10">
                    <input type="time" class="form-control" id="Waktu" name="Waktu" placeholder="Waktu Ujian">
                </div>
            </div>

            <div class="row mb-3">
                <label for="Foto_Ujian" class="col-sm-2 col-form-label">Foto Ujian</label>
                <div class="col-sm-10">
                    <input type="file" class="form-control" id="Foto_Ujian" name="Foto_Ujian">
                    <p class="help-block">Unggah Foto Anda (Format JPG/JPEG)</p>
                </div>
            </div>
            
                <div class="form-group row">
                    <div class="col-sm-2"></div>
                    <div class="col-sm-10">
                        <input type="submit" class="btn btn-success" value="Simpan" name="Simpan">
                        <a href="inputujian.php" class="btn btn-danger">Batal</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <div class="row">
        <div class="col-lg-10 col-md-10 mx-auto">
            <div class="jumbotron mt-5 mb-3">
                <h3 class="display-5">Daftar ujian</h3>
            </div>

            <form method="POST">
                <div class="form-group row mt-5 mb-3"> <label for="search" class="col-sm-2">Cari NPM Mahasiswa</label>
                <div class="col-sm-6"> <input type="text" name="search" class="form-control" id="search"
                value="<?php if (isset($_POST["search"]))
                    echo $_POST["search"]; ?>"
                    placeholder="Cari NPM Mahasiswa"> </div>
                    <input type="submit" name="kirim" value="Cari" class="col-sm-1 btn btn-primary">
                </div>
            </form>

            <table class="table table-striped table-success table-hover">
                <tr>
                    <th>NIDN</th>
                    <th>Nama Dosen</th>
                    <th>NPM</th>
                    <th>Nama Mahasiswa</th>
                    <th>Tanggal ujian</th>
                    <th>Waktu ujian</th>
                    <th>Dokumen Peserta</th>
                    <th colspan="2" style="text-align: center;">Aksi</th>
                </tr>

                <?php
                while ($row = mysqli_fetch_array($query)) {
                ?>
                    <tr class="danger">
                        <td><?php echo $row['dosen_NIDN']; ?></td>
                        <td><?php echo $row['dosen_Nama']; ?></td>
                        <td><?php echo $row['mhs_NPM']; ?></td>
                        <td><?php echo $row['mhs_Nama']; ?></td>
                        <td><?php echo $row['Tgl_Ujian']; ?></td>
                        <td><?php echo $row['Waktu']; ?></td>
                        <td>
                                <?php 
                                    $foto_nama = $row['Foto_Ujian'];
                                    $path_foto = 'images/' . $foto_nama;

                                    if (empty($foto_nama) || !file_exists($path_foto)) {
                                        echo "<img src='images/nofile.png' width='88' alt='No Image Found'/>"; 
                                    } else { 
                                        ?>
                                        <img src="<?php echo $path_foto; ?>" width="88" class="img-responsive" alt="Foto Ujian"/>
                                        <?php 
                                    } 
                                ?>
                        </td>
                        <td>
                        <a href="editujian.php?ubahujian=<?php echo $row ["mhs_NPM"]?>" class="btn btn-success" title="EDIT">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
                            <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
                            <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/>
                        </svg>
                        </a>
                        </td>
                        <td>
                            <a href="hapusujian.php?hapusujian=<?php echo $row["mhs_NPM"]?>" class="btn btn-danger" title="HAPUS">
                            <i class="bi bi-trash"></i>
                        </td>  
                    </tr>
                <?php
                }
                ?>
            </table>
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