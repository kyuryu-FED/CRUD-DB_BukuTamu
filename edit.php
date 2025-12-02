<?php
include("koneksi.php");

// Pastikan ID ada
if (!isset($_GET['id'])) {
    die("ID tidak ditemukan!");
}

$id = intval($_GET['id']);

$edit = mysqli_query($db, "SELECT * FROM tamu WHERE id = $id");
$data = mysqli_fetch_array($edit);
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Update Buku Tamu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  </head>

  <body>
    <div class="container mt-4">

      <h1 class="mb-4">Update Buku Tamu</h1>

      <form action="" method="post">

        <!-- kirim ID agar proses update mengenali baris yang benar -->
        <input type="hidden" name="id" value="<?php echo $data['id']; ?>">

        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" class="form-control" name="nama" value="<?php echo $data['nama']; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" name="email" value="<?php echo $data['email']; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Komentar</label>
            <textarea class="form-control" name="komentar" rows="5" required><?php echo $data['komentar']; ?></textarea>
        </div>

        <button type="submit" name="submit" class="btn btn-primary">Update</button>
        <a href="create.php" class="btn btn-primary">Kembali</a>
      </form>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>

<?php
// proses update
if (isset($_POST['submit'])) {

    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $komentar = $_POST['komentar'];
    $id = intval($_POST['id']);

    $query = "UPDATE tamu SET 
                nama='$nama', 
                email='$email', 
                komentar='$komentar'
              WHERE id = $id";

    $update = mysqli_query($db, $query);

    if ($update) {
        header("Location: create.php");
        exit;
    } else {
        echo "<script>alert('Maaf, data gagal diubah');</script>";
    }
}
?>
