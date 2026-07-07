    <!-- <?php
        echo "<h1>Senangnya belajar PHP</h1>";
        echo "<p> Halo echo dan print</p>";
        echo "(echo dalam kurung dan tidak dalam kurung hasilnya sama saja)";
        echo "<p>Halo echo dan print", " ", "halo</p>";

        print "<h2>Senangnya belajar PHP</h2>";
        print "<p> Halo echo dan print</p>";
        print "(print dalam kurung dan tidak dalam kurung hasilnya sama saja)";
        
    ?> -->

    <!-- <?php
    $teks = "Kelas PHP";
    echo "Saya senang belajar di " . $teks . "!";
    ?> -->

    <!-- <?php
    $teks = 'Kelas PHP';
    echo "Saya senang belajar di $teks!";
    ?> -->


    <!-- <?php
    //php_variabel2.php
        $teks = "Berhitung : ";
        $angka1 = 12.4;
        $angka2 = 10;
        $angka = $angka1 + $angka2;
        echo $teks;
        echo "Jumlah dari $angka1 + $angka2 = $angka <br><br>";
    //php_variabel2.php
        $teks = "Berhitung : ";
        $angka1 = 12.4;
        $angka2 = 10;
        echo $teks;
        echo "Jumlah dari $angka1 + $angka2 = ";
        echo $angka1 + $angka2;
    ?> -->

    <!-- <?php
    $A = 15; //variable lokal
    function Test1(){
        // echo"<p> Variable A (local) ada di dalam fungsi $A</p>";//error
    }
    Test1();
    echo"<p> Variable A (global) ada di luar fungsi $A</p>";
    echo"Karena A variable global"
    ?> -->

    <!-- <?php
    $A = 20; // variabel global
    function Test2() {
    $A = 15; // variabel lokal
    echo "<p>Variabel A (local) ada dalam fungsi: $A</p>"; //ini tidak error
    }
    Test2();
    echo "<p>Variabel A berada di luar fungsi: $A</p>"; // ini tidak error
    echo "Karena A variabel di deklarasikan global dan lokal"
    ?> -->

    <!-- <?php
    $y = 5;
    if ($y < 7) {
    echo "lima kurang dari 7!";
    }
    ?>

    <?php
    $a = 100;
    $b = 50;
    $c = 300;
    if ($a > $b && $a < $c ) {
    echo "kondisinya benar";
    }
    ?> -->

   <!-- <?php
    $t = 30;
    $s = 20;
    if ($t < $s)
    {
    echo "$t kurang dari $s";
    } else {
    echo "mungkin $t lebih besar atau sama dengan $s";
    }
    ?> -->

    <?php
    $A = 50;
    $t = 30;
    if ($A > $t) {
    $s = 40;
    if ($t < $s)
    {
    echo "$t kurang dari $s";
    } else {
    echo "mungkin $t lebih besar atau sama dengan $s";
    }
    }
    ?>