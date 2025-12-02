<?php
include("koneksi.php");

// Ambil semua data dari tabel tamu
$sql = "SELECT * FROM tamu ORDER BY id DESC";
$result = mysqli_query($db, $sql);
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Buku Tamu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body>
    <div class="container mt-5">
      <h1 class="mb-4 text-center">Daftar Buku Tamu</h1>

      <table class="table table-bordered table-striped align-middle text-center">
        <thead class="table-primary">
          <tr>
            <th>No</th> 
            <th>Nama</th>
            <th>Email</th>
            <th>Komentar</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          if (mysqli_num_rows($result) > 0) {
              $no = 1;
              while ($row = mysqli_fetch_assoc($result)) {
                  echo "<tr>";
                  echo "<td>" . $no++ . "</td>";
                  echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
                  echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                  echo "<td>" . htmlspecialchars($row['komentar']) . "</td>";

                  // Bagian aksi diperbaiki
                  echo "<td>
                          <a href='edit.php?id=" . $row['id'] . "' class='btn btn-primary'>Edit</a>
                          <a href='delete.php?id=" . $row['id'] . "' class='btn btn-primary'
                             onclick=\"return confirm('Yakin mau hapus?')\">Delete</a>
                        </td>";

                  echo "</tr>";
              }
          } else {
              echo "<tr><td colspan='6' class='text-muted'>Belum ada data tamu.</td></tr>";
          }
          ?>
        </tbody>
      </table>

      <div class="mt-3 text-center">
        <a href="index.php" class="btn btn-primary">Kembali ke Form</a>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
