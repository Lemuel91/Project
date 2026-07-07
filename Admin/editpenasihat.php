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
    <title>Edit Penasihat Mahasiswa</title>
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.9/css/select2.min.css" rel="stylesheet" />
</head>
<body>
    <script src="js/bootstrap.min.js"></script>
    
    <?php
    include("includes/config.php"); 

    $NPM = $_GET["editpenasihat"];

    $edit = mysqli_query($conn, "SELECT * FROM penasihat WHERE mhs_NPM = '$NPM'");
    $row_edit = mysqli_fetch_array($edit);

    $editmhs = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE mhs_NPM = '$NPM'");
    $row_edit2 = mysqli_fetch_array($editmhs);

    
    $datadosen = mysqli_query($conn, "SELECT * FROM dosen ORDER BY dosen_NIDN");
    $datamhs = mysqli_query($conn, "SELECT * FROM mahasiswa ORDER BY mhs_NPM");

    if (isset($_POST['edit'])) {
        $mhs_NPM = $_POST['npmMHS'];
        $nidnDOSEN = $_POST['nidnDOSEN']; 
        $penasihat_KET = $_POST['penasihat_KET'];

        $current_file = $row_edit['penasihat_FILE'];
        $penasihat_FILE = $_FILES['penasihatFILE']['name'];

        $dokumen_tmp = $_FILES['penasihatFILE']['tmp_name'];
        $path = "images/" .$penasihat_FILE;

        // file gambar lama
        $file_to_save = $current_file;

        // jika user memasukkan file baru
        if (!empty($penasihat_FILE)) {
            $typefoto = pathinfo($penasihat_FILE, PATHINFO_EXTENSION);
            $ukuranfoto = $_FILES["penasihatFILE"]["size"];

            //pengecekkan
            if ($ukuranfoto <= 500000) {
                if ($typefoto == "png" || $typefoto == "jpg" || $typefoto == "jpeg") {
                    // hapus file lama
                    if ($current_file != '' && file_exists('images/' . $current_file)) {
                        unlink('images/' . $current_file);
                    }
                    // upload file baru
                    move_uploaded_file($dokumen_tmp, 'images/' . $penasihat_FILE);
                    $file_to_save = $penasihat_FILE;

                } else {
                    echo "<script>alert('File HARUS PNG atau JPG!');</script>";
                    exit;
                }
            } else {
                echo "<script>alert('Ukuran Foto TIDAK boleh lebih dari 500KB!');</script>";
                exit;
            }
        }

        mysqli_query($conn, "UPDATE penasihat SET
            mhs_NPM = '$mhs_NPM',
            dosen_NIDN = '$nidnDOSEN',
            penasihat_FILE = '$file_to_save',
            penasihat_KET = '$penasihat_KET'
            WHERE mhs_NPM = '$NPM'");

        header("location: inputpenasihat.php");
    }
    ?>

    <div class="container mt-3 mb-5">
        <h2>Form Edit Penasihat Mahasiswa</h2>
        
        <form method="POST" enctype="multipart/form-data">
            
            <div class="mb-3 row">
                <label for="npmMHS" class="col-sm-3 col-form-label">NPM Mahasiswa</label>
                <div class="col-sm-9">
                    <select class="form-control" id="npmMHS" name="npmMHS" required>

                        <?php while($dsn = mysqli_fetch_array($datamhs)) { 
                            $selected = ($dsn['mhs_NPM'] == $row_edit['mhs_NPM']) ? 'selected' : '';
                        ?>
                            <option value="<?php echo $dsn['mhs_NPM']; ?>" <?php echo $selected; ?>>
                                <?php echo $dsn['mhs_NPM']; ?> - <?php echo $dsn['mhs_Nama']; ?>
                            </option>
                        <?php } ?>                        
                    </select>
                </div>
            </div>
            
            <div class="mb-3 row">
                <label for="nidnDOSEN" class="col-sm-3 col-form-label">NIDN Dosen</label>
                <div class="col-sm-9">
                    <select class="form-control" id="nidnDOSEN" name="nidnDOSEN" required>
                        <option value="">-- Pilih NIDN Dosen --</option>
                        <?php while($dsn = mysqli_fetch_array($datadosen)) { 
                            // Menambahkan 'selected' untuk data yang sedang diedit
                            $selected = ($dsn['dosen_NIDN'] == $row_edit['dosen_NIDN']) ? 'selected' : '';
                        ?>
                            <option value="<?php echo $dsn['dosen_NIDN']; ?>" <?php echo $selected; ?>>
                                <?php echo $dsn['dosen_NIDN']; ?> - <?php echo $dsn['dosen_Nama']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
            </div>
            
            <div class="mb-3 row">
                <label for="penasihatFILE" class="col-sm-3 col-form-label">Unggah Dokumen</label>
                <div class="col-sm-9">
                    <input type="file" class="form-control" id="penasihatFILE" name="penasihatFILE"> <p class="help-block">File saat ini: <?php echo $row_edit['penasihat_FILE'] ?? 'Tidak ada'; ?></p>
                    <?php if($row_edit['penasihat_FILE'] != '' && file_exists('images/' . $row_edit['penasihat_FILE'])) { ?>
                        <img src="images/<?php echo $row_edit['penasihat_FILE']; ?>" width="100" height="100" alt="dokumen">
                    <?php } else { ?>
                        <img src="images/nofile.png" width="100" height="100" alt="nofile">
                    <?php } ?>
                </div>
            </div>
            
            <div class="mb-3 row">
                <label for="penasihat_KET" class="col-sm-3 col-form-label">Keterangan</label>
                <div class="col-sm-9">
                    <input type="text" class="form-control" id="penasihat_KET" name="penasihat_KET" placeholder="Masukkan keterangan" value="<?php echo $row_edit["penasihat_KET"]; ?>">
                </div>
            </div>

            <button type="submit" class="btn btn-success" name="edit">Edit</button>
            <a href="inputpenasihat.php" class="btn btn-danger">Cancel</a>
        </form>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.9/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.select2-single').select2({
                theme: 'classic',
                width: '100%'
            });
        });
    </script>
</body>

                </div>
            </main>
            <?php include "bagiankode/footer.php"; ?>
        </div>
    </div>
    <?php include "bagiankode/jsscript.php"; ?>
</body>
</html>