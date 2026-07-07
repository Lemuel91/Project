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

$NIDN = $_GET["ubahcuti"]; 

$edit = mysqli_query($conn, "SELECT * FROM cuti_Dosen WHERE dosen_NIDN ='$NIDN'");
$row_edit_cuti = mysqli_fetch_array($edit);

$edit_dosen = mysqli_query($conn, "SELECT * FROM dosen WHERE dosen_NIDN ='$NIDN'");
$row_edit_dosen = mysqli_fetch_array($edit_dosen);

if (isset($_POST['Ubah'])) {
    $dosen_NIDN = $_POST['nidnDOSEN'];
    $tgl_mulai = $_POST['tglMulai'];
    $tgl_selesai = $_POST['tglSelesai'];
    $keterangan_cuti = $_POST['KeteranganCuti'];

    mysqli_query($conn, "UPDATE cuti_Dosen SET dosen_NIDN ='$dosen_NIDN', tgl_mulai ='$tgl_mulai', tgl_selesai ='$tgl_selesai', keterangan_cuti ='$keterangan_cuti' WHERE dosen_NIDN='$NIDN'");

    header('Location: inputcutidosen.php'); 
}

if(isset($_POST["kirim"]))
{
    $search = $_POST["search"];
    $query = mysqli_query($conn, "select * from cuti_Dosen, dosen 
    where cuti_Dosen.dosen_NIDN = dosen.dosen_NIDN and cuti_Dosen.dosen_NIDN like '%" .$search. "%'");
} else
{
    $query = mysqli_query($conn, "select * from cuti_Dosen, dosen 
    where cuti_Dosen.dosen_NIDN = dosen.dosen_NIDN");
}
$datadosen = mysqli_query($conn, "select * from dosen");
?>
    <div class="container mt-3 mb-5">
        <h2>Form Edit Cuti Dosen</h2>
        <div class="row">
        <div class="col-1"></div>
        <div class="col-10">

        <form method="POST" enctype="multipart/form-data">
        <div class="row mb-3 mt-5">

            <div class="row mb-3">
            <label for="nidnDOSEN" class="col-sm-2 col-form-label">NIDN Dosen</label>
            <div class="col-sm-10">
                <select class="form-control" id="nidnDOSEN" name="nidnDOSEN">
                    <option value="<?php echo $row_edit_cuti['dosen_NIDN'] ?>">
                        <?php echo $row_edit_cuti['dosen_NIDN'] ?> - <?php echo $row_edit_dosen['dosen_Nama'] ?> 
                    </option>
                    <?php 
                    mysqli_data_seek($datadosen, 0); 
                    while ($row = mysqli_fetch_array($datadosen)) { ?>
                        <option value="<?php echo $row['dosen_NIDN']; ?>">
                        <?php echo $row['dosen_NIDN']; ?> - <?php echo $row['dosen_Nama']; ?>
                    </option>
                    <?php } ?>
                </select>
            </div>
            </div>

            <div class="row mb-3">
            <label for="tglMulai" class="col-sm-2 col-form-label">Tanggal Mulai Cuti</label>
                <div class="col-sm-10">
                    <input type="date" class="form-control" id="tglMulai" name="tglMulai"
                    value="<?php echo $row_edit_cuti["tgl_mulai"] ?>">
                </div>
            </div>

            <div class="row mb-3">
            <label for="tglSelesai" class="col-sm-2 col-form-label">Tanggal Selesai Cuti</label>
                <div class="col-sm-10">
                    <input type="date" class="form-control" id="tglSelesai" name="tglSelesai"
                    value="<?php echo $row_edit_cuti["tgl_selesai"] ?>">
                </div>
            </div>

            <div class="row mb-3">
            <label for="KeteranganCuti" class="col-sm-2 col-form-label">Keterangan Cuti</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="KeteranganCuti" name="KeteranganCuti"
                    value="<?php echo $row_edit_cuti["keterangan_cuti"] ?>">
                </div>
            </div>
            
                <div class="form-group row">
                    <div class="col-sm-2"></div>
                    <div class="col-sm-10">
                        <input type="submit" class="btn btn-success" value="Ubah" name="Ubah">
                        <a href="inputcutidosen.php" class="btn btn-danger">Cancel</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="row">
        <div class="col-1"></div>
        <div class="col-10">
            <div class="jumbotron mt-5 mb-3">
                <h3 class="display-5">Daftar Cuti Dosen</h3>
            </div>

            <form method="POST">
                <div class="form-group row mt-5 mb-3"> <label for="search" class="col-sm-2">Cari NIDN Dosen</label>
                <div class="col-sm-6"> <input type="text" name="search" class="form-control" id="search"
                value="<?php if (isset($_POST["search"]))
                    echo $_POST["search"]; ?>"
                    placeholder="Cari NIDN Dosen"> </div>
                    <input type="submit" name="kirim" value="Cari" class="col-sm-1 btn btn-primary">
                </div>
            </form>

            <table class="table table-striped table-success table-hover">
                <tr>
                    <th>NIDN</th>
                    <th>Nama Dosen</th>
                    <th>Tanggal Mulai</th>
                    <th>Tanggal Selesai</th>
                    <th>Keterangan Cuti</th>
                    <th colspan="2" style="text-align: center;">Aksi</th>
                </tr>

                <?php
                mysqli_data_seek($query, 0); 
                while ($row = mysqli_fetch_array($query)) {
                ?>
                    <tr class="danger">
                        <td><?php echo $row['dosen_NIDN']; ?></td>
                        <td><?php echo $row['dosen_Nama']; ?> </td>
                        <td><?php echo $row['tgl_mulai']; ?></td>
                        <td><?php echo $row['tgl_selesai']; ?></td>
                        <td><?php echo $row['keterangan_cuti']; ?> </td>
                        <td>
                        <a href="editcuti.php?ubahcuti=<?php echo $row ["dosen_NIDN"]?>" class="btn btn-success" title="EDIT">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
                            <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
                            <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/>
                        </svg>
                        </a>
                        </td>
                        <td>
                            <a href="hapuscuti.php?hapuscuti=<?php echo $row["dosen_NIDN"]?>" class="btn btn-danger" title="HAPUS">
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