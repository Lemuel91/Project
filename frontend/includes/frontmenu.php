<?php
include 'includes/config.php';

    $query = mysqli_query($conn, "SELECT dosen_nama FROM dosen");
    $dosen = [];
    while ($row = mysqli_fetch_assoc($query)){
        $dosen[] = $row;
    }
?>

<?php
include 'includes/config.php';

    $query = mysqli_query($conn, "SELECT mhs_Nama FROM mahasiswa");
    $mahasiswa = [];
    while ($row = mysqli_fetch_assoc($query)){
        $mahasiswa[] = $row;
    }
?>   
    <!-- nav bar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid">
            <img src=images/Logo.png width="150" height="50" alt="Logo">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="#">Home</a>
                </li>
                <li class="nav-item">
                        <a class="nav-link" href="map.html" >Link</a>
                </li>
                <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    Dosen
                </a>
                <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                    <?php foreach ($dosen as $d) : ?>
                        <li><a class="dropdown-item" href="#"><?= $d['dosen_nama']; ?></a></li>
                    <?php endforeach; ?>
                </ul>
                </li>
                <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    Mahasiswa
                </a>
                <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                    <?php foreach ($mahasiswa as $m) : ?>
                        <li><a class="dropdown-item" href="#"><?= $m['mhs_Nama']; ?></a></li>
                    <?php endforeach; ?>
                </ul>
                </li>
                <li class="nav-item">
                <a class="nav-link" href="http://localhost/webdev/admin/dashboard.php">Dashboard</a>
                </li>
            </ul>
            <form class="d-flex">
                <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
                <button class="btn btn-outline-success" type="submit">Search</button>
            </form>
            </div>
        </div>
    </nav>
    <!-- akhir dari nav bar -->

    