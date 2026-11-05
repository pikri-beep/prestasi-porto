<?php

if (session_status() === PHP_SESSION_NONE){
    session_start();
}

function cekLogin(){
    
    if(!isset($_SESSION['id_user'])){
        header("location: ../auth/login.php");
        exit;
    }
}

function cekAdmin(){
    
    cekLogin();

    if($_SESSION['role'] !== 'admin'){
        header("location: ../siswa/dashboard.php");
        exit;
    }
}

function cekSiswa(){

    cekLogin();

    if($_SESSION['role'] !== 'user'){
        header("location: ../admin/dashboard.php");
        exit;
    }
}