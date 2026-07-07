<?php
        $teks = "Latihan 1";
        $bilang1 = 35
        // $bilang2 = $bilang1 + 30;
        // echo $teks;
        // echo "Jumlah Bilangan = $bilang2";
        ?>
        <!--  -->
    <?php
        $teks = "Latihan 1 <br>";
        $bilang1 = 35;
        $bilang2 = 30;
        $jumlah = $bilang1 + $bilang2;
        echo $teks;
        echo "Jumlah Bilangan = $jumlah <br>";
    ?>

    <?php
    print "<h2>Latihan 2</h2>";
    function FA(){
        $F = "Test1";
        $A = "Test2";
        $FA = "$F + $A";
        echo $F,"<br>";
        echo $A,"<br>";
        echo "Gabungan F dan A = $F + $A<br>";
    }
        FA();
        $F = "10";
        $A = "25";
        $G = 0;
        $FA = $F + $A;
        echo "Hasil penjumlahan F dan A = $G<br>";
        echo "Hasil Penjumlahan F dan A = $FA";
    ?>
    
    <?php
    print "<h2>Latihan 3</h2>";
    $No = 70;
    if ($No >= 79)
    {
        $num = "A"; 
    }else
    if ($No >= 69)
    {
       $num = "B"; 
    }else 
    if ($No >= 55)
    {
       $num = "C"; 
    }
    else{
        $num = "D";
    }
    echo "Nilai Anda = $No <br>";
    echo "Grade Anda = $num";
    ?>