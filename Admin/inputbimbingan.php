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
                                $dosen_NIDN = $_POST['nidnDOSEN'];
                                $mhs_NPM = $_POST['npmMHS'];
                                
                                $peserta_JUDUL = $_POST['pesertaJUDUL']; 
                                
                                $bimbingan_Tgl = $_POST['bimbingan_Tgl'];
                                $bimbingan_isi = $_POST['bimbingan_isi'];
                                
                                
                                $bimbingan_Dokumen = $_FILES['bimbinganDokumen']['name']; 
                                $Dokumen_tmp = $_FILES['bimbinganDokumen']['tmp_name']; 
                                $Dokumen_size = $_FILES['bimbinganDokumen']['size']; 
                                
                                $file_valid = true; 

                                if (!empty($bimbingan_Dokumen)) {
                                    $typefoto = strtolower(pathinfo($bimbingan_Dokumen, PATHINFO_EXTENSION));
                                    $path = "images/" . $bimbingan_Dokumen;
                                    $max_size = 4000000; 

                                    if ($typefoto != "pdf") {
                                        echo "<script>alert('Gagal! File HARUS dalam bentuk PDF!');</script>";
                                        $file_valid = false;
                                    } 
                                    else if ($Dokumen_size > $max_size) {
                                        echo "<script>alert('Gagal! Ukuran file terlalu besar (Max 4MB).');</script>";
                                        $file_valid = false;
                                    }
                                    else if (file_exists($path)) {
                                        echo "<script>alert('Gagal: Nama file PDF sudah ada di server. Harap ganti nama file.');</script>";
                                        $file_valid = false;
                                    }

                                    if ($file_valid) {
                                        move_uploaded_file($Dokumen_tmp, $path);
                                    } else {
                                        $bimbingan_Dokumen = ""; 
                                    }

                                } else {
                                    $bimbingan_Dokumen = ""; 
                                }
                                
                                if ($file_valid || empty($_FILES['bimbinganDokumen']['name'])) {
                                    
                                    mysqli_query($conn, "INSERT INTO bimbingan_skripsi 
                                        (dosen_NIDN, mhs_NPM, peserta_JUDUL, bimbingan_tgl, bimbingan_isi, bimbingan_dokumen) 
                                        VALUES('$dosen_NIDN','$mhs_NPM','$peserta_JUDUL', '$bimbingan_Tgl', '$bimbingan_isi','$bimbingan_Dokumen')");

                                    header('Location: inputbimbingan.php');
                                    exit;
                                }
                            }

                            if(isset($_POST["kirim"])) 
                            {
                                $search = $_POST["search"];
                                $query = mysqli_query($conn, "select * from bimbingan_skripsi, dosen, mahasiswa 
                                where mahasiswa.mhs_NPM = bimbingan_skripsi.mhs_NPM and bimbingan_skripsi.dosen_NIDN = dosen.dosen_NIDN and bimbingan_skripsi.mhs_NPM like '%" .$search. "%'");
                            } else
                            {
                                $query = mysqli_query($conn, "select * from bimbingan_skripsi, dosen, mahasiswa 
                                where mahasiswa.mhs_NPM = bimbingan_skripsi.mhs_NPM and bimbingan_skripsi.dosen_NIDN = dosen.dosen_NIDN");
                            }


                            $datajudul = mysqli_query($conn, "select * from peserta_skripsi");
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
                                        <label for="pesertaJUDUL" class="col-sm-2 col-form-label">Judul Skripsi</label>
                                        <div class="col-sm-10">
                                            <select class="form-control" id="pesertaJUDUL" name="pesertaJUDUL">
                                                <option>Cari Judul Skripsi</option>
                                                <?php while ($row = mysqli_fetch_array($datajudul)) 
                                                    { ?>
                                                        <option value="<?php echo $row['peserta_JUDUL']; ?>">
                                                            <?php echo $row['peserta_JUDUL']; ?>
                                                        </option>
                                                    <?php } 
                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="bimbingan_Tgl" class="col-sm-2 col-form-label">Tanggal Bimbingan</label>
                                        <div class="col-sm-10">
                                            <input type="date" class="form-control" id="bimbingan_Tgl" name="bimbingan_Tgl" placeholder="Tanggal Daftar Mahasiswa">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="bimbingan_isi" class="col-sm-2 col-form-label">Isi Bimbingan</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" id="bimbingan_isi" name="bimbingan_isi">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="bimbinganDokumen" class="col-sm-2 col-form-label">Bimbingan Dokumen</label>
                                        <div class="col-sm-10">
                                            <input type="file" class="form-control" id="bimbinganDokumen" name="bimbinganDokumen">
                                            <p class="help-block">Unggah File PDF</p>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group row">
                                        <div class="col-sm-2"></div>
                                        <div class="col-sm-10">
                                            <input type="submit" class="btn btn-success" value="Simpan" name="Simpan">
                                            <a href="inputbimbingan.php" class="btn btn-danger">Batal</a>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div class="row mt-5">
                            <div class="col-lg-10 col-md-10 mx-auto">
                                <div class="jumbotron mb-3">
                                    <h3 class="display-5">Daftar Bimbingan</h3>
                                </div>

                                <form method="POST">
                                    <div class="form-group row mt-5 mb-3"> <label for="search" class="col-sm-2">Cari NPM Mahasiswa</label>
                                        <div class="col-sm-6"> 
                                            <input type="text" name="search" class="form-control" id="search"
                                            value="<?php if (isset($_POST["search"])) echo $_POST["search"]; ?>"
                                            placeholder="Cari NPM Mahasiswa"> 
                                        </div>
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
                                                $path_dokumen = 'images/' . $dokumen_nama;

                                                if (empty($dokumen_nama) || !file_exists($path_dokumen)) {
                                                    echo "<img src='images/nofile.png' width='88' alt='No Document'/>"; 
                                                } else { 
                                                    $dokumen_ext = pathinfo($dokumen_nama, PATHINFO_EXTENSION);
                                                    
                                                    if (strtolower($dokumen_ext) == 'pdf') { 
                                                        echo "<a href='".$path_dokumen."' target='_blank'><img src='images/pdficon.png' width='88' alt='PDF Document'/></a>";
                                                    } else {
                                                        echo "<img src='images/nofile.png' width='88' alt='File Dokumen Tidak Valid'/>"; 
                                                    }
                                                } 
                                            ?>
                                            </td>
                                            <td>
                                                <a href="editbimbingan.php?ubahbimbingan=<?php echo $row ["mhs_NPM"]?>" class="btn btn-success" title="EDIT">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
                                                    <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
                                                    <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/>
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
                                    ?>
                                </table>
                            </div>
                        </div>

                    </div>
                </main>
                <?php
                    include "bagiankode/footer.php";
                ?>
            </div>
        </div>

        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
        <script type="text/javascscript" src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.9/js/select2.min.js"></script>
        <?php
            include "bagiankode/jsscript.php";
        ?>
    </body>
</html>