<!DOCTYPE html>
<?php
include 'includes/config.php';

$query = mysqli_query($conn, "SELECT * FROM peserta_skripsi");
$mahasiswa = [];
while ($row = mysqli_fetch_assoc($query)) {
    $mahasiswa[] = $row;
}
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Frontpage</title>
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
</head>
<body>
    <!-- membuat tampilan menu -->
    <?php include "includes/frontmenu.php";?>
    <!-- akhir tampilan menu -->
     

    <!-- carausel -->
    <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
            <img src="images/4k Genshi.jpg" class="d-block w-100" alt="...">
            <div class="carousel-caption d-none d-md-block">
                <h5>Genshin Impact</h5>
                <p>The RPG Game</p>
            </div>
            </div>
            <div class="carousel-item">
            <img src="images/Xiao.jpg" class="d-block w-100" alt="...">
            <div class="carousel-caption d-none d-md-block">
                <h5>Xiao the Yaksha</h5>
                <p>Xiao is one of the Yaksha (ancient adepti) who fought in the Archon War,He is also called the “Vigilant Yaksha”, guarding Liyue.</p>
            </div>
            </div>
            <div class="carousel-item">
            <img src="images/Flinsss.jpg" class="d-block w-100" alt="...">
            <div class="carousel-caption d-none d-md-block">
                <h5>FLINS</h5>
                <p>Flins is a Lightkeeper from Nod-Krai — he guards a lighthouse and a graveyard.</p>
            </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
    <!-- akhir dari carausel -->



    <!-- front page-1-->
    <div class="container">
        <div class="row atas mt-5">
            <div class="col-sm-8">  <!-- KIRI ATAS -->
                <?php include "includes/dataskripsi.php";?>
            </div>

            <div class="col-sm-4"> <!-- KANAN ATAS -->
                <div class="list-group">
                    <?php include "includes/dataujian.php";?>
            </div>
        </div>
        
        <div class="row tengah mt-5">
            <div class="galerifoto row g-4">
            <?php include "includes/datafoto.php";?>
            </div>
        </div>    


            <div class="col-md-4 mb-3">
                <div class="card h-100 border-info">
                    <div class="card-header bg-info text-light">Data Ruangan Skripsi</div>
                    <div class="card-body">
                    <?php include "includes/dataruangan.php";?>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card h-100 border-danger">
                    <div class="card-header bg-danger text-light">Program Studi (Prodi)</div>
                    <div class="card-body">
                        <?php include "includes/dataprodi.php";?>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card h-100 border-secondary">
                    <div class="card-header bg-secondary text-white">Data Cuti Dosen</div>
                    <div class="card-body">
                        <?php include "includes/datacuti.php";?>
                    </div>
                </div>
            </div>
    
        <div class="row atas mt-5">
            <div class="col-sm-4"> <!-- KIRI BAWAH -->
                <div class="card" style="width: 18rem;">
                <img src="images/lunar.webp" class="card-img-top" alt="...">
                <div class="card-body">
                    <h5 class="card-title">Lunar Genshin</h5>
                    <p class="card-text">Update Genshin 6.2</p>
                    <a href="https://www.youtube.com/watch?v=x-8hTneUDlY" target="_blank">Link Youtube</a>
                </div>
                </div>                
            </div>

            <div class="col-sm-8"> <!-- KANAN BAWAH -->
                    <div class="dropdown">
                    <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                        Dropdown Gundam button
                    </button>
                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                        <li><a class="dropdown-item" href="https://id.wikipedia.org/wiki/RX-78-2_Gundam">rx-78-2</a></li>
                        <li><a class="dropdown-item" href="https://en.wikipedia.org/wiki/Mobile_Suit_Zeta_Gundam">Zeta</a></li>
                        <li><a class="dropdown-item" href="https://en.wikipedia.org/wiki/Mobile_Suit_Gundam_0083:_Stardust_Memory">0083_Stardust</a></li>
                    </ul>
                    </div>

                <div class="row">
                    <div class="col-sm-8"> <!-- KOTAK BAWAH 1 -->
                        <div class="card" style="width: 18rem;">
                        <div class="card-body">
                            <h5 class="card-title">Gundam</h5>
                            <h6 class="card-subtitle mb-2 text-muted">Category</h6>
                            <p class="card-text">This are the few of Gundam</p>
                            <a href="https://youtu.be/pv_LZrrmwYo?si=2xXrfEx62aInDm_M" class="card-link">Gundam link</a>
                            <a href="https://youtu.be/wYB_S0TBNow?si=_ss2mVa_IR8_FvLu" class="card-link">Custom link</a>
                        </div>
                        </div>
                    </div>
                    <div class="col-sm-4"> <!-- KOTAK BAWAH 2 -->
                        <div class="card" style="width: 150px;">
                            <img src="images/My Face.jpeg" class="card-img-top" alt="...">
                                <p class="card-text">
                                   NIM  : 825240034<br>
                                   Nama : Lemuel Yosia Nikodemus<br>
                                   Kelas: SI-A<br>
                                </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- akhir front page-1-->
     


</body>
<script type="text/javascript" src="js/bootstrap.bundle.min.js"></script>
<script>
document.querySelectorAll('.nav-item.dropdown').forEach(function(item) {
    item.addEventListener('mouseover', function() {
        let menu = this.querySelector('.dropdown-menu');
        menu.classList.add('show');
    });

    item.addEventListener('mouseout', function() {
        let menu = this.querySelector('.dropdown-menu');
        menu.classList.remove('show');
    });
});
</script>
</html>