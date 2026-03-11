<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calc</title>
</head>
<body>
    <?php
        function cek_data($data){
            if(isset($_GET[$data]) == true ){
                if($_GET[$data] == NULL){
                    return 0;
        }else{
            $_GET[$data];
        }
        }else{
            return 0;
        }
    }
    ?>
    <h1>Angka 1 =</h1>
    <h1>Angka 2 =</h1>
    <h1>Hasil =</h1>
    <form action="" method="get">
        <label for="">Angka1</label>
        <input type="text" name="angka1">
        <br>
        <label for="">Angka2</label>
        <input type="text" name="angka2">
        <br>
        <input type="submit" value="tambah">
    </form>
</body>
</html>