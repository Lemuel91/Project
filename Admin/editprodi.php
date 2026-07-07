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

$NPM = $_GET["ubahprodi"];
$edit = mysqli_query($conn, "SELECT * FROM prodi WHERE mhs_NPM ='$NPM'");
$row_edit = mysqli_fetch_array($edit);

$editmhs = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE mhs_NPM ='$NPM'");
$row_edit2 = mysqli_fetch_array($editmhs);


if (isset($_POST['Ubah'])) {
    $kode_prodi = $_POST['kodeProdi'];
    $mhs_NPM = $_POST['npmMHS'];
    $nama_prodi = $_POST['namaProdi'];
    $ketua_prodi = $_POST['ketuaProdi'];
    $fakultas_prodi = $_POST['fakultasProdi']; 

    mysqli_query($conn, "UPDATE prodi SET kode_prodi='$kode_prodi', mhs_NPM='$mhs_NPM', nama_prodi='$nama_prodi',ketua_prodi='$ketua_prodi',fakultas_prodi='$fakultas_prodi' WHERE mhs_NPM='$NPM'");

    header('Location: inputprodi.php');
    }

    if(isset($_POST["kirim"]))
    {$search = $_POST["search"];
        $query = $query = mysqli_query($conn, "select * from prodi, mahasiswa 
    where mahasiswa.mhs_NPM = prodi.mhs_NPM and prodi.mhs_NPM like '%" .$search. "%'");
    } else

    {
        $query = mysqli_query($conn, "select * from prodi, mahasiswa 
    where mahasiswa.mhs_NPM = prodi.mhs_NPM");
    }
    
    $datamhs = mysqli_query($conn, "select mhs_NPM, mhs_Nama from mahasiswa");
?>
    <div class="container mt-3 mb-5">
        <h2>Form Edit Kaprodi</h2>
        <div class="row">
        <div class="col-1"></div>
        <div class="col-10">

        <form method="POST" enctype="multipart/form-data">
        <div class="row mb-3 mt-5">

        <div class="row mb-3">
            <div class="row mb-3 mt-5">
                <label for="kodeProdi" class="col-sm-2 col-form-label">Kode Program Studi</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="kodeProdi" name="kodeProdi"
                    value="<?php echo $row_edit["kode_prodi"] ?>">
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
                <label for="namaProdi" class="col-sm-2 col-form-label">Nama Program Studi</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="namaProdi" name="namaProdi"
                    value="<?php echo $row_edit["nama_prodi"] ?>">
                </div>
            </div>

            <div class="row mb-3">
                <label for="ketuaProdi" class="col-sm-2 col-form-label">Nama Ketua Prodi</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="ketuaProdi" name="ketuaProdi"
                    value="<?php echo $row_edit["ketua_prodi"] ?>">
                </div>
            </div>

            <div class="row mb-3">
                <label for="fakultasProdi" class="col-sm-2 col-form-label">Nama Fakultas Prodi</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="fakultasProdi" name="fakultasProdi"
                    value="<?php echo $row_edit["fakultas_prodi"] ?>"> 
                </div>
            </div>

                <div class="form-group row">
                    <div class="col-sm-2"></div>
                    <div class="col-sm-10">
                        <input type="submit" class="btn btn-success" value="Ubah" name="Ubah">
                        <a href="inputprodi.php" class="btn btn-danger">Cancel</a>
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
                <h3 class="display-5">Form edit Prodi</h3>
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
                    <th>Kode Prodi</th>
                    <th>NPM mahasiswa</th>
                    <th>Nama Mahasiswa</th>
                    <th>Nama Program Studi</th>
                    <th>Nama Ketua Prodi</th>
                    <th>Nama Fakultas Prodi</th>
                    <th colspan="2" style="text-align: center;">Aksi</th>
                </tr>

                <?php
                while ($row = mysqli_fetch_array($query)) {
                ?>
                    <tr class="danger">
                        <td><?php echo $row['kode_prodi']; ?></td>
                        <td><?php echo $row['mhs_NPM']; ?></td>
                        <td><?php echo $row['mhs_Nama']; ?> </td>
                        <td><?php echo $row['nama_prodi']; ?></td>
                        <td><?php echo $row['ketua_prodi']; ?> </td>
                        <td><?php echo $row['fakultas_prodi']; ?></td>
                        <td>
                        <a href="editprodi.php?ubahprodi=<?php echo $row ["mhs_NPM"]?>" class="btn btn-success" title="EDIT">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
                            <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
                            <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/>
                        </svg>
                        </a>
                        </td>
                        <td>
                            <a href="hapusprodi.php?hapusprodi=<?php echo $row["mhs_NPM"]?>" class="btn btn-danger" title="HAPUS">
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