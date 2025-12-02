<?php 
include("koneksi.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama = $_POST['nama'] ?? '';
    $email = $_POST['email'] ?? '';
    $komentar = $_POST['komentar'] ?? '';


    if (!empty($nama) && !empty($email) && !empty($komentar)) {
        $sql = mysqli_query($db, "INSERT INTO tamu (nama, email, komentar)
                                  VALUES ('$nama', '$email', '$komentar')");

        if ($sql) {
            echo "Data sudah berhasil diinputkan.<br>";
            echo "<a href='create.php'>Tampilkan List Tamu</a>";
        } else {
            echo "Gagal menyimpan data: " . mysqli_error($db);
        }
    } else {
        echo "Semua field (nama, email, komentar) wajib diisi!";
    }
} else {
    echo "Form belum dikirim.";
}
?>
