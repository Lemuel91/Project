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
    <title>Edit Dosen</title>
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.9/css/select2.min.css" rel="stylesheet" />
</head>
<body>
    <script src="js/bootstrap.min.js"></script>
    
    <?php
    include("includes/config.php"); 

    $NIDN = $_GET["editdos"];

    $edit = mysqli_query($conn, "SELECT * FROM dosen WHERE dosen_NIDN = '$NIDN'");
    $row_edit = mysqli_fetch_array($edit);

    // $editmhs = mysqli_query($conn, "SELECT * FROM dosen WHERE mhs_NPM = '$NPM'");
    // $row_edit2 = mysqli_fetch_array($editmhs);

    
    $datadosen = mysqli_query($conn, "SELECT * FROM dosen ORDER BY dosen_NIDN");

    if (isset($_POST['edit'])) {
        $dosen_NIDN   = $_POST['dosNIDN'];
        $dosen_NIK   = $_POST['dosNIK'];
        $dosen_Nama  = $_POST['dosNama'];
        $dosen_Ket   = $_POST['ketDOS'];
    
        mysqli_query($conn, "UPDATE dosen SET   
                    dosen_NIDN = '$dosen_NIDN',
                    dosen_NIK = '$dosen_NIK',
                    dosen_Nama = '$dosen_Nama',
                    dosen_Ket = '$dosen_Ket'
                    WHERE dosen_NIDN = '$NIDN'");
        header("location: inputdos.php");

    }
    ?>

    <div class="container mt-3 mb-5">
        <h2>Form Edit Dosen</h2>
        
        <form method="POST" enctype="multipart/form-data">

            <form method="POST">
    <div class="row mb-3 mt-5">
        <label for="dosNIDN" class="col-sm-2 col-form-label">NIDN Dosen</label>
            <div class="col-sm-10">
            <input type="text" class="form-control" id="dosNIDN" name="dosNIDN" placeholder="Nomor Induk Dosen Nasional Dosen">
            </div>
    </div>
    <div class="row mb-3">
        <label for="dosNIK" class="col-sm-2 col-form-label">NIK Dosen</label>
        <div class="col-sm-10">
        <input type="text" class="form-control" id="dosNIK" name="dosNIK" placeholder="Isikan NIK Dosen">
        </div>
    </div>
  <div class="row mb-3">
    <label for="dosNama" class="col-sm-2 col-form-label">Nama Dosen</label>
    <div class="col-sm-10">
      <input type="text" class="form-control" id="dosNama" name="dosNama">
    </div>
  </div>
  <div class="row mb-3">
    <label for="ketDOS" class="col-sm-2 col-form-label">Keterangan Dosen</label>
    <div class="col-sm-10">
      <input type="text" class="form-control" id="ketDOS" name="ketDOS">
    </div>
  </div>

            <button type="submit" class="btn btn-success" name="edit">Edit</button>
            <a href="inputmhs.php" class="btn btn-danger">Cancel</a>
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