<?php

function db(){
    $koneksi = mysqli_connect(
    "localhost",    
    "root",
    "",
    "xii_pplg2"
    );
    //apakah koneksi error?
    if($koneksi->connect_errno == 1){ //if ya
        return $koneksi->connect_error;//return errornya
    } else {
        return $koneksi;//return nilai connect
    }
}

function tampil() {
    $query = "SELECT * FROM sayur"; //perintah
    $data = mysqli_query(db(), $query); //fungsi sql
    return $data; //give data
}

?>