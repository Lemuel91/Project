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
    <title>INPUT PENASIHAT</title>
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.9/css/select2.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>
<body>

    <?php
    include('includes/config.php');

        if (isset($_POST['Save'])) {
            $mhs_NPM    = $_POST['npmMHS'];
            $dosen_NIDN = $_POST['nidnDOSEN'];
            
            // Variabel Keterangan harus diambil dari form input
            $penasihat_KET = $_POST['penasihatKET']; // <= AMBIL DARI INPUT KETERANGAN

            $penasihat_FILE = $_FILES['penasihatFILE']['name'];
            $dokumen_tmp = $_FILES['penasihatFILE']['tmp_name'];
            
            // image conditions
            $typefoto = pathinfo($penasihat_FILE, PATHINFO_EXTENSION);
            $ukuranfoto = $_FILES["penasihatFILE"]["size"];
            $path = "images/" .$penasihat_FILE;

            // jika user memasukkan file baru
            if (!empty($penasihat_FILE)) {
                $typefoto = pathinfo($penasihat_FILE, PATHINFO_EXTENSION);
                $ukuranfoto = $_FILES["penasihatFILE"]["size"];

                // jika ukuran foto kurang atau sama dengan 500KB
                if($ukuranfoto <= 500000){
                    // jika tipe foto adalah png atau jpg
                    if($typefoto == "png" || $typefoto == "jpg" || $typefoto == "jpeg"){
                        // jika file ada di dalam folder
                        if(!file_exists($path)){
                            //maka masukkan file ke folder, semua data ke database
                            move_uploaded_file($dokumen_tmp,'images/'.$penasihat_FILE);

                            // PERBAIKAN PENTING: Gunakan $penasihat_KET untuk kolom ke-4
                            mysqli_query($conn, "INSERT INTO penasihat VALUES('$mhs_NPM', '$dosen_NIDN',
                                                '$penasihat_FILE', '$penasihat_KET')"); // <= DIPERBAIKI

                            header('Location: inputpenasihat.php');
                            exit;
                        } else {
                            // Menangani kasus jika file sudah ada
                            echo "<script>alert('File sudah ada! Silakan ganti nama file.');</script>";
                        }
                    } else {
                        echo "<script>alert('File HARUS dalam bentuk PNG, JPG, atau JPEG!');</script>";
                    }
                } else {
                    echo "<script>alert('Ukuran Foto TIDAK boleh lebih dari 500KB!');</script>";
                }
            } else { //jika user tidak upload gambar
                $penasihat_FILE = "nofile.png";
                
                // PERBAIKAN PENTING: Gunakan $penasihat_KET untuk kolom ke-4
                mysqli_query($conn, "INSERT INTO penasihat VALUES(
                        '$mhs_NPM',
                        '$dosen_NIDN',
                        '$penasihat_FILE',
                        '$penasihat_KET' // <= DIPERBAIKI
                )");

                header('Location: inputpenasihat.php');
                exit;
            }
        }

        $datamhs = mysqli_query($conn, "SELECT * FROM mahasiswa");
        $datadosen = mysqli_query($conn, "SELECT * FROM dosen");

        $query = mysqli_query($conn, "SELECT * FROM penasihat
            INNER JOIN mahasiswa ON mahasiswa.mhs_NPM = penasihat.mhs_NPM
            INNER JOIN dosen ON dosen.dosen_NIDN = penasihat.dosen_NIDN");

        if(isset($_POST["search"]) && $_POST["search"] != ""){
            $search = $_POST["search"];
            $query = mysqli_query($conn, "SELECT * FROM penasihat
                INNER JOIN mahasiswa ON mahasiswa.mhs_NPM = penasihat.mhs_NPM
                INNER JOIN dosen ON dosen.dosen_NIDN = penasihat.dosen_NIDN
                WHERE penasihat.mhs_NPM LIKE '%$search%'");
        }
        ?>

        <div class="row">
            <div class="col-1"></div>
            <div class="col-10">
                <form method="POST" enctype="multipart/form-data">

                    <div class="row mb-3 mt-5">
                        <label for="npmMHS" class="col-sm-2 col-form-label">NPM Mahasiswa</label>
                        <div class="col-sm-10">
                            <select class="form-control" id="npmMHS" name="npmMHS" required>  
                                <option>Input NPM Mahasiswa</option>
                                <?php while ($row = mysqli_fetch_array($datamhs))
                                { ?>
                                <option value="<?php echo $row['mhs_NPM']; ?>">
                                    <?php echo $row['mhs_NPM']; ?> - <?php echo $row['mhs_Nama']; ?>
                                </option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <label for="nidnDOSEN" class="col-sm-2 col-form-label">NIDN Dosen</label>
                        <div class="col-sm-10">
                            <select class="form-control" id="nidnDOSEN" name="nidnDOSEN" required>
                                <option>Input NIDN Dosen</option>
                                <?php while ($row = mysqli_fetch_array($datadosen)) { ?>
                                    <option value="<?php echo $row['dosen_NIDN']; ?>">
                                        <?php echo $row['dosen_NIDN']; ?> - <?php echo $row['dosen_Nama']; ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <label for="penasihatFILE" class="col-sm-2 col-form-label">Unggah Dokumen</label>
                        <div class="col-sm-10">
                            <input type="file" class="form-control" id="penasihatFILE" name="penasihatFILE">
                            <p class="help-block">Unggah File Document (Max 500KB, PNG/JPG/JPEG)</p>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <label for="penasihatKET" class="col-sm-2 col-form-label">Keterangan</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="penasihatKET" name="penasihatKET" placeholder="Masukkan Keterangan Penasihat/SK">
                        </div>
                    </div>
                    
                    <div class="form-group row">
                        <div class="col-sm-2"></div>
                        <div class="col-sm-10">
                            <input type="submit" class="btn btn-success" value="Save" name="Save">
                            <input type="submit" class="btn btn-danger" value="Cancel" name="Cancel">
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
                    <h3 class="display-5">Daftar Penasehat Akademik</h3>
                </div>
                <form method="POST">
                    <div class="form-group row mt-5 mb-3">
                    <label for="search" class="col-sm-2">Cari NPM Mahasiswa</label>
                    <div class="col-sm-6">
                        <input type="text" name="search" class="form-control" id="search"
                                value="<?php if(isset($_POST['search'])){ echo $_POST['search']; } ?>"
                                placeholder="Cari NPM Mahasiswa">
                    </div>
                    <button type="submit" class="col-sm-1 btn btn-primary">Search</button>
                    </div>
                </form>



                <table class="table table-striped table-success table-hover">
                    <tr>
                        <th>NPM</th>
                        <th>Nama Mahasiswa</th>
                        <th>NIDN</th>
                        <th>Nama Dosen</th>
                        <th>Dokumen</th>
                        <th>Keterangan</th>
                        <th colspan="2" style="text-align:center;">Aksi</th>
                    </tr>

                    <?php
                    while ($row = mysqli_fetch_array($query)) {
                    ?>
                        <tr class="danger">
                            <td><?php echo $row['mhs_NPM']; ?></td>
                            <td><?php echo $row['mhs_Nama']; ?> </td>
                            <td><?php echo $row['dosen_NIDN']; ?></td>
                            <td><?php echo $row['dosen_Nama']; ?> </td>
                            
                            <td>
                                <?php 
                                if ($row['penasihat_FILE'] == "" || $row['penasihat_FILE'] == "nofile.png") {
                                    echo "<img src='images/nofile.png' width='88'/>";
                                } else { 
                                ?>
                                    <img src="images/<?php echo $row['penasihat_FILE']; ?>" width="88" class="img-responsive" />
                                <?php } ?>
                            </td>
                            <td><?php echo $row['penasihat_KET']; ?></td> 
                            <td>
                                <a href="editpenasihat.php?editpenasihat=<?php echo $row["mhs_NPM"]?>" class="btn btn-success" title="Edit">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                            </td>
                            <td>
                                <a href="hapuspenasihat.php?hapuspenasihat=<?php echo $row["mhs_NPM"] ?>" class="btn btn-danger" title="Delete">
                                    <i class="bi bi-trash3-fill"></i>
                                </a>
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
            <?php include "bagiankode/footer.php"; ?>
        </div>
    </div>
    <?php include "bagiankode/jsscript.php"; ?>
</body>
</html>