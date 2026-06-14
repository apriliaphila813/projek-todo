<?php
require_once '../config/database.php';

session_start();
    if(!isset($_SESSION['admin_id'])){
        header("Location: login.php");
        exit;
    }

$id = $_GET['id'];
mysqli_query($koneksi, "UPDATE todo 
SET status='selesai'
WHERE id='$id'");

header("Location:  dashboard.php");
?>