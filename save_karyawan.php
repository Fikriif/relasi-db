<?php
session_start();
include 'config.php';

$user_id = $_SESSION['user_id'];
$nama    = $_POST['nama'];
$jabatan = $_POST['jabatan'];
$gaji    = $_POST['gaji'];

mysqli_query($conn, "INSERT INTO karyawan (user_id, nama, jabatan, gaji)
                     VALUES ('$user_id', '$nama', '$jabatan', '$gaji')");

header("Location: dashboard.php");
exit;
