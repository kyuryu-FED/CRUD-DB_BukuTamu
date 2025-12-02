<?php 
include("koneksi.php");

$id = $_GET['id']; 

$sql = mysqli_query($db, "DELETE FROM tamu WHERE id = '$id'");

if ($sql) {
    header("Location: create.php");
    exit();
} else {
    echo "Gagal menghapus data!";
}
?>
