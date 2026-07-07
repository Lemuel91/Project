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
    <meta Nama="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Mahasiswa</title>
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.9/css/select2.min.css" rel="stylesheet" />
</head>
<body>
    <script src="js/bootstrap.min.js"></script>
    
    <?php
    include("includes/config.php"); 
    
    $NPM = $_GET["editmhs"];
    $edit = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE mhs_NPM = '$NPM'");
    $row_edit = mysqli_fetch_array($edit);

    $editmhs = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE mhs_NPM ='$NPM'");
    $row_edit2 = mysqli_fetch_array($editmhs);

    if (isset($_POST['edit'])) {
        $mhs_NPM = $_POST['npmMHS'];
        $mhs_Nama   = $_POST['namaMHS'];
        $mhs_Alamat = $_POST['alamatMHS'];
        $mhs_DOB    = $_POST['dobMHS'];
        $mhs_Ket    = $_POST['ketMHS'];
    
        mysqli_query($conn, "UPDATE mahasiswa SET mhs_NPM = '$mhs_NPM', mhs_Nama = '$mhs_Nama', mhs_Alamat = '$mhs_Alamat', mhs_DOB = '$mhs_DOB', mhs_Ket = '$mhs_Ket' WHERE mhs_NPM = '$NPM'");
        header("location: inputmhs.php");
    }
    ?>

    <div class="container mt-3 mb-5">
        <h2>Form Edit Mahasiswa</h2>
        
        <form method="POST">
    <div class="row mb-3 mt-5">
        <label for="npmMHS" class="col-sm-2 col-form-label">NPM Mahasiswa</label>
            <div class="col-sm-10">
            <input type="text" class="form-control" id="npmMHS" name="npmMHS" placeholder="Nomor Pokok Mahasiswa">
            </div>
    </div>
    <div class="row mb-3">
        <label for="namaMHS" class="col-sm-2 col-form-label">Nama Mahasiswa</label>
        <div class="col-sm-10">
        <input type="text" class="form-control" id="namaMHS" name="namaMHS" placeholder="Isikan Nama Mahasiswa">
        </div>
    </div>
  <div class="row mb-3">
    <label for="alamatMHS" class="col-sm-2 col-form-label">Alamat Mahasiswa</label>
    <div class="col-sm-10">
      <input type="text" class="form-control" id="alamatMHS" name="alamatMHS">
    </div>
  </div>
  <div class="row mb-3">
    <label for="dobMHS" class="col-sm-2 col-form-label">Tanggal lahir Mahasiswa</label>
    <div class="col-sm-10">
      <input type="date" class="form-control" id="dobMHS" name="dobMHS">
    </div>
  </div>
  <div class="row mb-3">
    <label for="ketMHS" class="col-sm-2 col-form-label">Keterangan Mahasiswa</label>
    <div class="col-sm-10">
      <input type="text" class="form-control" id="ketMHS" name="ketMHS">
    </div>

    </div>
            <button type="submit" class="btn btn-success" name="edit">Edit</button>
            <a href="inputmhs.php" class="btn btn-danger">Cancel</a>
        </form>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.9/js/select2.min.js"></script>

</body>

                </div>
            </main>
            <?php include "bagiankode/footer.php"; ?>
        </div>
    </div>
    <?php include "bagiankode/jsscript.php"; ?>
</body>
</html>