<?php
require "koneksi.php";

$id = (int) ($_POST["id"] ?? $_GET["id"] ?? 0);

$st = $pdo->prepare("SELECT * FROM buku WHERE id = :id");
$st->execute(["id" => $id]);
$buku = $st->fetch();

if ($buku === false) {
    header("Location: index.php");
    exit;
}

$daftarKategori = $pdo->query("SELECT * FROM kategori ORDER BY nama")->fetchAll();

$judul      = $buku["judul"];
$penulis    = $buku["penulis"];
$tahun      = $buku["tahun"];
$stok       = $buku["stok"];
$kategoriId = (int) $buku["kategori_id"];
$error      = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul      = trim($_POST["judul"] ?? "");
    $penulis    = trim($_POST["penulis"] ?? "");
    $tahun      = trim($_POST["tahun"] ?? "");
    $stok       = trim($_POST["stok"] ?? "");
    $kategoriId = (int) ($_POST["kategori_id"] ?? 0);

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
            "UPDATE buku
             SET judul = :judul, penulis = :penulis, tahun = :tahun, stok = :stok,
                 kategori_id = :kategori_id
             WHERE id = :id"
        );
        $st->execute([
            "judul"       => $judul,
            "penulis"     => $penulis,
            "tahun"       => $tahun,
            "stok"        => $stok,
            "kategori_id" => $kategoriId,
            "id"          => $id,
        ]);

        header("Location: index.php?pesan=edit");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Edit Buku</h1>

    <?php if ($error !== ""): ?>
        <p class="error"><?= e($error) ?></p>
    <?php endif; ?>

    <form method="post" action="edit.php">
        <input type="hidden" name="id" value="<?= $id ?>">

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
            <button type="submit">Simpan Perubahan</button>
            <a href="index.php">Batal</a>
        </p>
    </form>
</body>
</html>