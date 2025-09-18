<?php
include "koneksi.php";

// Proses simpan
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_film = $_POST['nama_film'];
    $genre     = $_POST['genre'];
    $sutradara = $_POST['sutradara'];
    $durasi    = $_POST['durasi'];
    $sinopsis  = $_POST['sinopsis'];
    $status    = $_POST['status'];

    // Upload gambar
    $targetDir = "uploads/";
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }
    $fileName = time() . "_" . basename($_FILES["poster"]["name"]);
    $targetFilePath = $targetDir . $fileName;

    if(move_uploaded_file($_FILES["poster"]["tmp_name"], $targetFilePath)){
        $poster = $targetFilePath;

        $sql = "INSERT INTO movie (nama_film, genre, sutradara, durasi, poster, sinopsis, status)
                VALUES ('$nama_film', '$genre', '$sutradara', '$durasi', '$poster', '$sinopsis', '$status')";

        if (mysqli_query($koneksi, $sql)) {
        header("Location: index.php");
        exit;
        } else {
            echo "Error: " . mysqli_error($koneksi);
        }
        } else {
            echo "Gagal upload poster.";
        }

        }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Film</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light">
  <div class="container py-5">
    <h1 class="mb-4">Tambah Film</h1>
    <form method="post" enctype="multipart/form-data">
      <div class="mb-3">
        <label class="form-label">Nama Film</label>
        <input type="text" name="nama_film" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Genre</label>
        <input type="text" name="genre" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Sutradara</label>
        <input type="text" name="sutradara" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Durasi (menit)</label>
        <input type="number" name="durasi" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Poster (gambar)</label>
        <input type="file" name="poster" class="form-control" accept="image/*" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Sinopsis</label>
        <textarea name="sinopsis" class="form-control" rows="4" required></textarea>
      </div>
      <div class="mb-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-select" required>
          <option value="upcoming">Upcoming</option>
          <option value="now playing">Now Playing</option>
        </select>
      </div>
      <button type="submit" class="btn btn-primary">Simpan</button>
      <a href="index.php" class="btn btn-secondary">Kembali</a>
    </form>
  </div>
</body>
</html>