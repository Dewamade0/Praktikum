<?php
require "koneksi.php";

$daftarKategori = $pdo->query("SELECT * FROM kategori ORDER BY nama")->fetchAll();

$judul = $penulis = $tahun = $stok = "";
$kategoriId = 0;
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul      = trim($_POST["judul"] ?? "");
    $penulis    = trim($_POST["penulis"] ?? "");
    $tahun      = trim($_POST["tahun"] ?? "");
    $stok       = trim($_POST["stok"] ?? "");
    $kategoriId = (int) ($_POST["kategori_id"] ?? 0);

    // array_column mengambil semua id kategori yang sah
    if ($judul === "" || $penulis === "" || $tahun === "" || $stok === "") {
        $error = "Semua isian wajib diisi.";
    } elseif (!in_array($kategoriId, array_column($daftarKategori, "id"))) {
        $error = "Pilih kategori.";
    } elseif (!ctype_digit($tahun) || $tahun < 1000 || $tahun > date("Y")) {
        $error = "Tahun tidak valid.";
    } elseif (!ctype_digit($stok) || $stok > 10000) {
        $error = "Stok harus angka 0 sampai 10000.";
    } else {
        $st = $pdo->prepare(
            "INSERT INTO buku (judul, penulis, tahun, stok, kategori_id)
             VALUES (:judul, :penulis, :tahun, :stok, :kategori_id)"
        );
        $st->execute([
            "judul"       => $judul,
            "penulis"     => $penulis,
            "tahun"       => $tahun,
            "stok"        => $stok,
            "kategori_id" => $kategoriId,
        ]);

        header("Location: index.php?pesan=tambah");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Tambah Buku</h1>

    <?php if ($error !== ""): ?>
        <p class="error"><?= e($error) ?></p>
    <?php endif; ?>

    <form method="post">
        <label for="judul">Judul</label>
        <input type="text" id="judul" name="judul" maxlength="150" value="<?= e($judul) ?>">

        <label for="kategori_id">Kategori</label>
        <select id="kategori_id" name="kategori_id">
            <option value="">-- Pilih --</option>
            <?php foreach ($daftarKategori as $k): ?>
                <option value="<?= $k["id"] ?>" <?= $k["id"] == $kategoriId ? "selected" : "" ?>>
                    <?= e($k["nama"]) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="penulis">Penulis</label>
        <input type="text" id="penulis" name="penulis" maxlength="100" value="<?= e($penulis) ?>">

        <label for="tahun">Tahun Terbit</label>
        <input type="number" id="tahun" name="tahun" value="<?= e($tahun) ?>">

        <label for="stok">Stok</label>
        <input type="number" id="stok" name="stok" value="<?= e($stok) ?>">

        <p>
            <button type="submit">Simpan</button>
            <a href="index.php">Batal</a>
        </p>
    </form>
</body>
</html>