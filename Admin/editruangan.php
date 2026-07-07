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

$NPM = $_GET["ubahruangan"];
$edit = mysqli_query($conn, "SELECT * FROM ruangan_skripsi WHERE mhs_NPM ='$NPM'");
$row_edit = mysqli_fetch_array($edit);

$editmhs = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE mhs_NPM ='$NPM'");
$row_edit2 = mysqli_fetch_array($editmhs);


if (isset($_POST['Ubah'])) {
    $ruangan_id = $_POST['ruanganid'];
    $mhs_NPM = $_POST['npmMHS'];
    $dosen_NIDN = $_POST['nidnDOSEN'];
    $Nama_Ruangan = $_POST['NamaRuangan'];

    mysqli_query($conn, "UPDATE ruangan_skripsi SET ruangan_id ='$ruangan_id', mhs_NPM='$mhs_NPM', dosen_NIDN='$dosen_NIDN', Nama_Ruangan='$Nama_Ruangan' WHERE mhs_NPM='$NPM'");

    header('Location: inputruangan.php');
    }

    if(isset($_POST["kirim"]))
    {$search = $_POST["search"];
        $query = $query = mysqli_query($conn, "select * from ruangan_skripsi, dosen, mahasiswa 
    where mahasiswa.mhs_NPM = ruangan_skripsi.mhs_NPM and ruangan_skripsi.dosen_NIDN = dosen.dosen_NIDN and ruangan.mhs_NPM like '%" .$search. "%'");
    } else
    {
        $query = mysqli_query($conn, "select * from ruangan_skripsi, dosen, mahasiswa 
    where mahasiswa.mhs_NPM = ruangan_skripsi.mhs_NPM and ruangan_skripsi.dosen_NIDN = dosen.dosen_NIDN");
    }
    $datamhs = mysqli_query($conn, "select * from mahasiswa");
    $datadosen = mysqli_query($conn, "select * from dosen");
?>
    <div class="container mt-3 mb-5">
        <h2>Form Edit ruangan Skripsi</h2>
        <div class="row">
        <div class="col-1"></div>
        <div class="col-10">

        <form method="POST" enctype="multipart/form-data">
        <div class="row mb-3 mt-5">

        <div class="row mb-3">
        <label for="ruanganid" class="col-sm-2 col-form-label">ID</label>
            <div class="col-sm-10">
                <input type="text" class="form-control" id="ruanganid" name="ruanganid"
                value="<?php echo $row_edit["ruangan_id"] ?>">
            </div>
        </div>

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

        <div class="row mb-3">
        <label for="NamaRuangan" class="col-sm-2 col-form-label">Nama Ruangan</label>
            <div class="col-sm-10">
                <input type="text" class="form-control" id="NamaRuangan" name="NamaRuangan"
                value="<?php echo $row_edit["Nama_Ruangan"] ?>">
            </div>
        </div>

                <div class="form-group row">
                    <div class="col-sm-2"></div>
                    <div class="col-sm-10">
                        <input type="submit" class="btn btn-success" value="Ubah" name="Ubah">
                        <a href="inputruangan.php" class="btn btn-danger">Cancel</a>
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
                <h3 class="display-5">Form edit ruangan skripsi</h3>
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
                    <th>ID Ruangan</th>
                    <th>NPM</th>
                    <th>Nama Mahasiswa</th>
                    <th>NIDN</th>
                    <th>Nama Dosen Pembimbing</th>
                    <th>Nama Ruangan</th>
                    <th colspan="2" style="text-align: center;">Aksi</th>
                </tr>

                <?php
                while ($row = mysqli_fetch_array($query)) {
                ?>
                    <tr class="danger">
                        <td><?php echo $row['ruangan_id']; ?></td>
                        <td><?php echo $row['mhs_NPM']; ?></td>
                        <td><?php echo $row['mhs_Nama']; ?> </td>
                        <td><?php echo $row['dosen_NIDN']; ?></td>
                        <td><?php echo $row['dosen_Nama']; ?> </td>
                        <td><?php echo $row['Nama_Ruangan']; ?> </td>
                        <td>
                        <a href="editruangan.php?ubahruangan=<?php echo $row ["mhs_NPM"]?>" class="btn btn-success" title="EDIT">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
                            <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
                            <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/>
                        </svg>
                        </a>
                        </td>
                        <td>
                            <a href="hapusruangan.php?hapusruangan=<?php echo $row["mhs_NPM"]?>" class="btn btn-danger" title="HAPUS">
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