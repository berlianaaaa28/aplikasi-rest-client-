<?php
// API Key kamu
$api_key = "2594ff6f";

// Cek apakah ada pencarian
$hasil = [];
$error = "";

if (isset($_GET['judul'])) {
    $judul = urlencode($_GET['judul']);
    $url = "https://www.omdbapi.com/?s={$judul}&apikey={$api_key}";

    $data = file_get_contents($url);
    $hasil = json_decode($data, true);

    if ($hasil["Response"] === "False") {
        $error = $hasil["Error"];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cari Film dengan OMDb API</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h1 class="text-center mb-4">Cari Film dengan OMDb API</h1>

    <form class="d-flex justify-content-center mb-4" method="GET">
        <input type="text" name="judul" class="form-control w-50" placeholder="Masukkan judul film..." required>
        <button class="btn btn-primary ms-2">Cari</button>
    </form>

    <?php if (!empty($error)): ?>
        <p class="text-center text-danger">❌ <?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <div class="row">
        <?php
        if (!empty($hasil["Search"])) {
            foreach ($hasil["Search"] as $film) { ?>
                <div class="col-md-3 mb-4">
                    <div class="card shadow-sm">
                        <img src="<?= $film["Poster"] != "N/A" ? $film["Poster"] : 'https://via.placeholder.com/300x445?text=No+Image'; ?>"
                             class="card-img-top" alt="<?= htmlspecialchars($film["Title"]) ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($film["Title"]) ?></h5>
                            <p class="card-text text-muted">Tahun: <?= htmlspecialchars($film["Year"]) ?></p>
                            <a href="https://www.imdb.com/title/<?= $film["imdbID"] ?>" target="_blank" class="btn btn-sm btn-outline-primary">Lihat di IMDb</a>
                        </div>
                    </div>
                </div>
        <?php }
        }
