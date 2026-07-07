<!DOCTYPE html>
<html>
    <?php
        include "bagiankode/head.php";
    ?>
    <?php
        ob_start();
        session_start();
        if(!isset($_SESSION['useremail']))
        header("location:login.php");
    ?>

    <body class="sb-nav-fixed">
    <?php include "bagiankode/menunav.php" ?>
    <div id="layoutSidenav">
        <?php include "bagiankode/menu.php" ?>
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

$NPM = $_GET["ubahpeserta"];
$edit = mysqli_query($conn, "SELECT * FROM peserta_skripsi WHERE mhs_NPM ='$NPM'");
$row_edit = mysqli_fetch_array($edit);

$editmhs = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE mhs_NPM ='$NPM'");
$row_edit2 = mysqli_fetch_array($editmhs);


if (isset($_POST['Ubah'])) {
    $mhs_NPM = $_POST['npmMHS'];
    $peserta_SMT = $_POST['pesertaSMT'];
    $peserta_THAKD = $_POST['pesertaTHAKD'];
    $peserta_TGLDAFTAR = $_POST['pesertaTGLDAFTAR'];
    $peserta_JUDUL = $_POST['pesertaJUDUL'];
    $peserta_DOKUMEN = $_FILES['pesertaDOKUMEN']['name'];
    $dokumen_tmp = $_FILES['pesertaDOKUMEN']['tmp_name'];
    move_uploaded_file($dokumen_tmp,'Images/'.$peserta_DOKUMEN);
    $Penjelasan_singkat = $_POST['Penjelasan'];
    $dosen_NIDN = $_POST['nidnDOSEN'];

    mysqli_query($conn, "UPDATE peserta_skripsi SET mhs_NPM='$mhs_NPM', peserta_SMT='$peserta_SMT', peserta_THAKD='$peserta_THAKD', peserta_TGLDAFTAR='$peserta_TGLDAFTAR', peserta_JUDUL='$peserta_JUDUL', peserta_DOKUMEN='$peserta_DOKUMEN', Penjelasan_singkat='$Penjelasan_singkat', dosen_NIDN='$dosen_NIDN' WHERE mhs_NPM='$NPM' ");

    header('Location: inputpeserta.php');
    }

    if(isset($_POST["kirim"]))
    {$search = $_POST["search"];
        $query = $query = mysqli_query($conn, "select * from peserta_skripsi, dosen, mahasiswa 
    where mahasiswa.mhs_NPM = peserta_skripsi.mhs_NPM and peserta_skripsi.dosen_NIDN = dosen.dosen_NIDN and peserta.mhs_NPM like '%" .$search. "%'");
    } else
    {
        $query = mysqli_query($conn, "select * from peserta_skripsi, dosen, mahasiswa 
    where mahasiswa.mhs_NPM = peserta_skripsi.mhs_NPM and peserta_skripsi.dosen_NIDN = dosen.dosen_NIDN");
    }
    $datamhs = mysqli_query($conn, "select * from mahasiswa");
    $datadosen = mysqli_query($conn, "select * from dosen");
?>
        <div class="container mt-3 mb-5">
        <h2>Form Edit Peserta Skripsi</h2>
        <div class="row">
        <div class="col-1"></div>
        <div class="col-10">

        <form method="POST" enctype="multipart/form-data">
            <div class="row mb-3 mt-5">
            <label for="npmMHS" class="col-sm-2 col-form-label">NPM Mahasiswa</label>
            <div class="col-sm-10">
                <select class="form-control" id="npmMHS" name="npmMHS">
                    <option>
                        <?php echo $row_edit['mhs_NPM'] ?> - <?php echo $row_edit2['mhs_Nama'] ?>
                    </option>
                    <?php while($row = mysqli_fetch_array($datamhs)) 
                    { ?>
                        <option value="<?php echo $row["mhs_NPM"] ?>">
                            <?php echo $row['mhs_NPM'] ?> - <?php echo $row['mhs_Nama'] ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
        </div>

            <div class="row mb-3">
                <label for="pesertaSMT" class="col-sm-2 col-form-label">Semester Peserta</label>
                <div class="col-sm-10">
                    <select class="form-control" id="pesertaSMT" name="pesertaSMT">   
                </option>
                    <?php while($row = mysqli_fetch_array($datamhs)) 
                    ?>
                    <option><?php echo $row_edit['peserta_SMT']; ?></option>
                        <option value="Ganjil">Ganjil</option>
                        <option value="Genap">Genap</option>
                </select>
                </div>
            </div>

            <div class="row mb-3">
                <label for="pesertaTHAKD" class="col-sm-2 col-form-label">Tahun Ajaran</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="pesertaTHAKD" name="pesertaTHAKD"
                    value="<?php echo $row_edit["peserta_THAKD"] ?>">
                </div>
            </div>

            <div class="row mb-3">
                <label for="pesertaTGLDAFTAR" class="col-sm-2 col-form-label">Tanggal Daftar</label>
                <div class="col-sm-10">
                    <input type="date" class="form-control" id="pesertaTGLDAFTAR" name="pesertaTGLDAFTAR" placeholder="Tanggal Daftar Mahasiswa"
                    value="<?php echo $row_edit["peserta_TGLDAFTAR"] ?>">
                </div>
            </div>
            
            <div class="row mb-3">
                <label for="pesertaJUDUL" class="col-sm-2 col-form-label">Judul Skripsi</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="pesertaJUDUL" name="pesertaJUDUL"
                    value="<?php echo $row_edit["peserta_JUDUL"] ?>">
                </div>
            </div>

            <div class="row mb-3">
                <label for="Penjelasan" class="col-sm-2 col-form-label">Penjelasan Singkat</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="Penjelasan" name="Penjelasan"
                    value="<?php echo $row_edit["Penjelasan_singkat"] ?>">
                </div>
            </div>

            <div class="row mb-3">
                <label for="pesertaDOKUMEN" class="col-sm-2 col-form-label">Unggah Dokumen</label>
                <div class="col-sm-10">
                    <input type="file" class="form-control" id="pesertaDOKUMEN" name="pesertaDOKUMEN" value="<?php echo $row_edit["peserta_DOKUMEN"] ?>">
                    <p class="help-block">Unggah File Gambar</p>
                </div>
            </div>
            
                <div class="row mb-3">
                    <label for="nidnDOSEN" class="col-sm-2 col-form-label">NIDN Dosen</label>
                        <div class="col-sm-10">
                            <select class="form-control" id="nidnDOSEN" name="nidnDOSEN" value="<?php echo $row_edit["dosen_NIDN"] ?>">
                                <option>
                                    <?php echo $row_edit['dosen_NIDN'] ?>
                                </option>
                                <?php while ($row = mysqli_fetch_array($datadosen)) { ?>
                                    <option value="<?php echo $row['dosen_NIDN']; ?>">
                                        <?php echo $row['dosen_NIDN']; ?> - <?php echo $row['dosen_Nama']; ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>

                <div class="form-group row">
                    <div class="col-sm-2"></div>
                    <div class="col-sm-10">
                        <input type="submit" class="btn btn-success" value="Ubah" name="Ubah">
                        <a href="inputpeserta.php" class="btn btn-danger">Cancel</a>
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
                <h3 class="display-5">Form edit peserta skripsi</h3>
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
                    <th>NPM</th>
                    <th>Semester Peserta</th>
                    <th>Tahun Akademik Peserta</th>
                    <th>Tanggal Daftar Peserta</th>
                    <th>Judul Skripsi</th>
                    <th>Dokumen Peserta</th>
                    <th>Penjelasan singkat</th>
                    <th>NIDN</th>
                    <th>Nama Dosen Pembimbing</th>
                    <th colspan="2" style="text-align: center;">Aksi</th>
                </tr>

                <?php
                while ($row = mysqli_fetch_array($query)) {
                ?>
                    <tr class="danger">
                        <td><?php echo $row['mhs_NPM']; ?></td>
                        <td><?php echo $row['peserta_SMT']; ?></td>
                        <td><?php echo $row['peserta_THAKD']; ?></td>
                        <td><?php echo $row['peserta_TGLDAFTAR']; ?></td>
                        <td><?php echo $row['peserta_JUDUL']; ?></td>
                        
                        <td>
                            <?php 
                            if ($row['peserta_DOKUMEN'] == "") {
                                echo "<img src='Images/noimage.png' width='88'/>";
                            } else { 
                            ?>
                                <img src="Images/<?php echo $row['peserta_DOKUMEN']; ?>" width="88" class="img-responsive" />
                                <?php 
                            } 
                            ?>
                        </td>
                        
                        <td><?php echo $row['Penjelasan_singkat']; ?></td>
                        <td><?php echo $row['dosen_NIDN']; ?></td>
                        <td><?php echo $row['dosen_Nama']; ?> </td>

                        <td>
                        <a href="editpeserta.php?ubahpeserta=<?php echo $row ["mhs_NPM"]?>" class="btn btn-success" title="EDIT">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
                            <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
                            <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/>
                        </svg>
                        </a>
                        </td>
                        <td>
                            <a href="hapuspeserta.php?hapuspeserta=<?php echo $row["mhs_NPM"]?>" class="btn btn-danger" title="HAPUS">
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
    </body>
</html>