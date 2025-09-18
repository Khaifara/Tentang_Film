<?php
include "koneksi.php";

$statusFilter = "";
if (isset($_GET['status'])) {
  $statusFilter = $_GET['status'];
}

// cek filter
if ($statusFilter == "upcoming" || $statusFilter == "now playing") {
  $sql = "SELECT * FROM movie WHERE status='$statusFilter'";
} else {
  $sql = "SELECT * FROM movie";
}

$result = mysqli_query($koneksi, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Film</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light">

  <div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h1>Daftar Film</h1>
      <div>
        <a href="index.php" class="btn btn-outline-light <?php if($statusFilter==""){echo "active";} ?>">Semua</a>
        <a href="index.php?status=now playing" class="btn btn-outline-success <?php if($statusFilter=="now playing"){echo "active";} ?>">Now Playing</a>
        <a href="index.php?status=upcoming" class="btn btn-outline-warning <?php if($statusFilter=="upcoming"){echo "active";} ?>">Upcoming</a>
        <a href="tambahkan_film.php" class="btn btn-success">+ Tambah Film</a>
      </div>
    </div>

    <div class="row g-4">
      <?php
      if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_array($result)) {
      ?>
          <div class="col-md-3">
            <div class="card h-100 shadow-lg">
              <img src="<?php echo $row['poster']; ?>" class="card-img-top" alt="<?php echo $row['nama_film']; ?>">
              <div class="card-body">
                <h5 class="card-title"><?php echo $row['nama_film']; ?></h5>
                <p class="card-text"><strong>Genre:</strong> <?php echo $row['genre']; ?></p>
                <p class="card-text"><strong>Sutradara:</strong> <?php echo $row['sutradara']; ?></p>
                <p class="card-text"><strong>Durasi:</strong> <?php echo $row['durasi']; ?> menit</p>
                <p class="card-text"><strong>Status:</strong> 
                  <span class="badge <?php echo ($row['status'] == 'now playing') ? 'bg-success' : 'bg-warning'; ?>">
                    <?php echo ucfirst($row['status']); ?>
                  </span>
                </p>
                <p class="card-text small text-muted">
                  <?php echo substr($row['sinopsis'], 0, 100); ?>...
                </p>
              </div>
            </div>
          </div>
      <?php
        }
      } else {
        echo "<p class='text-center'>Belum ada film.</p>";
      }
      ?>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>