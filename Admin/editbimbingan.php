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

$NPM = $_GET["ubahbimbingan"]; 

$edit = mysqli_query($conn, "SELECT * FROM bimbingan_skripsi WHERE mhs_NPM ='$NPM'");
$row_edit = mysqli_fetch_array($edit);

$editmhs = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE mhs_NPM ='$NPM'");
$row_edit2 = mysqli_fetch_array($editmhs);

if (isset($_POST['Ubah'])) {
    $dosen_NIDN = $_POST['nidnDOSEN'];
    $mhs_NPM = $_POST['npmMHS'];
    $peserta_JUDUL = $_POST['pesertaJUDUL'];
    $bimbingan_Tgl = $_POST['bimbingan_Tgl'];
    $bimbingan_isi = $_POST['bimbingan_isi'];
    
    $file_lama = $row_edit['bimbingan_Dokumen'];
    
    $bimbingan_Dokumen = $_FILES['bimbingan_Dokumen']['name'];
    $Dokumen_tmp = $_FILES['bimbingan_Dokumen']['tmp_name'];
    
    if (!empty($bimbingan_Dokumen)) {
        $typefoto = pathinfo($bimbingan_Dokumen, PATHINFO_EXTENSION);
        
        if ($typefoto == "pdf") { 
            
            if (move_uploaded_file($Dokumen_tmp, 'images/'.$bimbingan_Dokumen)) {
                if (!empty($file_lama) && file_exists('images/'.$file_lama) && $file_lama != $bimbingan_Dokumen) {
                    unlink('images/'.$file_lama);
                }
            } else {
                echo "<script>alert('Gagal mengunggah file PDF. Cek izin folder images/!');</script>";
                $bimbingan_Dokumen = $file_lama;
            }
        } else {
            echo "<script>alert('File HARUS dalam bentuk PDF. Menggunakan file lama.');</script>";
            $bimbingan_Dokumen = $file_lama;
        }
    } else {
        $bimbingan_Dokumen = $file_lama;
    }
    
    
    mysqli_query($conn, "UPDATE bimbingan_skripsi SET 
        dosen_NIDN = '$dosen_NIDN', 
        mhs_NPM = '$mhs_NPM', 
        peserta_JUDUL='$peserta_JUDUL', 
        bimbingan_Tgl = '$bimbingan_Tgl', 
        bimbingan_isi = '$bimbingan_isi', 
        bimbingan_Dokumen = '$bimbingan_Dokumen'
    WHERE mhs_NPM='$NPM'");

    header('Location: inputbimbingan.php');
    exit;
}

if (isset($_POST['Batal'])) {
    header('Location: inputbimbingan.php');
    exit;
}

        $datajudul = mysqli_query($conn, "select * from peserta_skripsi");
        $datamhs = mysqli_query($conn, "select * from mahasiswa");
        $datadosen = mysqli_query($conn, "select * from dosen");
        ?>

        <div class="row">
        <div class="col-1"></div>
        <div class="col-10">
        <form method="POST" enctype="multipart/form-data">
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
                <label for="npmMHS" class="col-sm-2 col-form-label">NPM Mahasiswa</label>
                <div class="col-sm-10">
                    <select class="form-control" id="npmMHS" name="npmMHS">   
                <?php mysqli_data_seek($datamhs, 0); ?> 
                <?php while ($row = mysqli_fetch_array($datamhs))
                { ?>
                    <option value="<?php echo $row['mhs_NPM']; ?>"
                        <?php if ($row_edit['mhs_NPM'] == $row['mhs_NPM']) echo 'selected'; ?>>
                    <?php echo $row['mhs_NPM'] ?> - <?php echo $row['mhs_Nama'] ?>
                    </option>
                    <?php } ?>
                </select>
                </div>
            </div>

            <div class="row mb-3">
                <label for="pesertaJUDUL" class="col-sm-2 col-form-label">Judul Skripsi</label>
                <div class="col-sm-10">
                    <select class="form-control" id="pesertaJUDUL" name="pesertaJUDUL">
                <?php mysqli_data_seek($datajudul, 0); ?>
                <?php while ($row = mysqli_fetch_array($datajudul)) 
                    { ?>
                        <option value="<?php echo $row['peserta_JUDUL']; ?>"
                            <?php if ($row_edit['peserta_JUDUL'] == $row['peserta_JUDUL']) echo 'selected'; ?>>
                            <?php echo $row['peserta_JUDUL']; ?>
                        </option>
                    <?php } ?>
                </select>
                </div>
            </div>
        
            <div class="row mb-3">
                <label for="bimbingan_Tgl" class="col-sm-2 col-form-label">Tanggal Bimbingan</label>
                <div class="col-sm-10">
                    <input type="date" class="form-control" id="bimbingan_Tgl" name="bimbingan_Tgl"
                    value="<?php echo $row_edit["bimbingan_Tgl"] ?>">
                </div>
            </div>

            <div class="row mb-3">
                <label for="bimbingan_isi" class="col-sm-2 col-form-label">Isi Bimbingan</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="bimbingan_isi" name="bimbingan_isi"
                    value="<?php echo $row_edit["bimbingan_isi"] ?>">
                </div>
            </div>

            <div class="row mb-3">
                <label for="bimbingan_Dokumen" class="col-sm-2 col-form-label">Unggah Dokumen Baru (PDF)</label>
                <div class="col-sm-10">
                    <input type="file" class="form-control" id="bimbingan_Dokumen" name="bimbingan_Dokumen">
                    <p class="help-block">File lama: **<?php echo $row_edit["bimbingan_Dokumen"]; ?>**</p>
                </div>
            </div>
            
                <div class="form-group row">
                    <div class="col-sm-2"></div>
                    <div class="col-sm-10">
                        <input type="submit" class="btn btn-success" value="Ubah" name="Ubah">
                        <input type="submit" class="btn btn-danger" value="Batal" name="Batal">
                    </div>
                </div>
            </form>
        </div>
        </div>

        <div class="row">
            <div class="col-1"></div>
        </div>

        <div class="row">
            <div class="col-1"></div>
            <div class="col-10">
                <div class="jumbotron mt-5 mb-3">
                    <h3 class="display-5">Daftar Bimbingan</h3>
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
                        <th>Judul Skripsi</th>
                        <th>Tanggal Bimbingan</th>
                        <th>Isi Bimbingan</th>
                        <th>Dokumen Peserta</th>
                        <th colspan="2" style="text-align: center;">Aksi</th>
                    </tr>

                    <?php
                    if (isset($query)) {
                        while ($row = mysqli_fetch_array($query)) {
                        ?>
                            <tr class="danger">
                                <td><?php echo $row['dosen_NIDN']; ?></td>
                                <td><?php echo $row['dosen_Nama']; ?></td>
                                <td><?php echo $row['mhs_NPM']; ?></td>
                                <td><?php echo $row['mhs_Nama']; ?></td>
                                <td><?php echo $row['peserta_JUDUL']; ?></td>
                                <td><?php echo $row['bimbingan_Tgl']; ?></td>
                                <td><?php echo $row['bimbingan_isi']; ?></td>
                                <td>
                                    <?php 
                                    $dokumen_nama = $row['bimbingan_Dokumen'];
                                    if (empty($dokumen_nama)) {
                                        echo "<img src='images/noimage.png' width='88'/>";
                                    } else { 
                                        $dokumen_ext = pathinfo($dokumen_nama, PATHINFO_EXTENSION);
                                        
                                        if ($dokumen_ext == 'pdf') { 
                                            echo "<a href='images/".$dokumen_nama."' target='_blank'><img src='images/pdficon.png' width='88' alt='PDF Document'/></a>";
                                        } else {
                                            echo "<img src='images/".$dokumen_nama."' width='88' class='img-responsive' />";
                                        }
                                    } 
                                    ?>
                                </td>
                                <td>
                                <a href="editbimbingan.php?ubahbimbingan=<?php echo $row ["mhs_NPM"]?>" class="btn btn-success" title="EDIT">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
                                    <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
                                    <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/>
                                </svg>
                                </a>
                                </td>
                                <td>
                                    <a href="hapusbimbingan.php?hapusbimbingan=<?php echo $row["mhs_NPM"]?>" class="btn btn-danger" title="HAPUS">
                                    <i class="bi bi-trash"></i>
                                </td>   
                            </tr>
                        <?php
                        }
                    } 
                    ?>
                </table>
            </div>
        </div>


        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
        <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.9/js/select2.min.js"></script>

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