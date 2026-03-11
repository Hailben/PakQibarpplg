<?php
//super global variable
function cek_data($data){
    if(isset($_GET[$data]) == true ){
        return $_GET[$data];
}else{
    return "nodata";
}
}

//KKM 78 keatas lulus
//jadi tampilannya
//nama
//lulus/tidak lulus nilainya = xx

?>
<html>
    <head>
        <title>
            cek nilai USK
        </title>
    </head>
    <body>
        <?php
            $nama = cek_data('nama');
            $nilai = cek_data('nilai');

             if ($nama != "nodata" && $nilai != "nodata") {
                echo "<h1>" . $nama . "</h1>"; //nama orang
                if ($nilai >= 78) {
                    echo "<h1>Lulus! Nilainya = " . $nilai . "</h1>";
                } else {
                    echo "<h1>Tidak Lulus. Nilainya = " . $nilai . "</h1>";
                }
                echo "<hr>";
            }
        ?>

        <form action="" method="get">
            <label for="">Nama</label>
            <input type="text" name="nama">
            <br>
            <label for="">Nilai</label>
            <input type="number" name="nilai" id="">
            <br>
            <input type="submit" value="Cek Nilai">
        </form>
    </body>
</html>


