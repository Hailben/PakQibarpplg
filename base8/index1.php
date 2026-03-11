<?php

function angka1(){
    echo 17; //echo berfungsi utk menampilkan
}

function angka2(){
    return 17; // return = menjadikan fungsi 
}

function angka3( $data ){
    echo "<br>";
    echo "dataku =", $data;
}

$umur = 17;
if(angka1() >= 17){
    echo "dapat ktp";
}else{
    echo " g dpt ktp";
}

angka3("too cool");

?>