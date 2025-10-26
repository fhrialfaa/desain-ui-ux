<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

  $title = htmlspecialchars($_POST['title']);
  $description = htmlspecialchars($_POST['description']);
  $accountNumber = htmlspecialchars($_POST['accountNumber']);
  $bank = htmlspecialchars($_POST['bank']);
  $accountHolder = htmlspecialchars($_POST['accountHolder']);
  $transaction = htmlspecialchars($_POST['transaction']);
  $mobile = htmlspecialchars($_POST['mobile']);
  $email = htmlspecialchars($_POST['email']);

  // Upload Gambar
  $imagePath = "";
  if (isset($_FILES['productImage']) && $_FILES['productImage']['error'] == 0) {
    $uploadDir = "uploads/";
    if (!is_dir($uploadDir)) {
      mkdir($uploadDir, 0777, true);
    }
    $fileName = basename($_FILES["productImage"]["name"]);
    $targetFile = $uploadDir . $fileName;

    if (move_uploaded_file($_FILES["productImage"]["tmp_name"], $targetFile)) {
      $imagePath = $targetFile;
    }
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Output Pemesanan Barang</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 40px;
      background-color: #f4f4f4;
    }
    .container {
      width: 700px;
      background: white;
      padding: 20px 30px;
      margin: auto;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.2);
    }
    h2 {
      text-align: center;
      color: #333;
    }
    .data {
      margin-top: 20px;
    }
    .data p {
      font-size: 16px;
      line-height: 1.6;
    }
    img {
      display: block;
      margin: 15px auto;
      width: 250px;
      border-radius: 8px;
    }
    .back {
      text-align: center;
      margin-top: 20px;
    }
    .back a {
      background: #4CAF50;
      color: white;
      padding: 10px 20px;
      border-radius: 5px;
      text-decoration: none;
    }
    .back a:hover {
      background: #45a049;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Data Pemesanan Barang</h2>

    <?php if ($_SERVER["REQUEST_METHOD"] == "POST"): ?>
      <div class="data">
        <?php if ($imagePath): ?>
          <img src="<?= $imagePath ?>" alt="Gambar Produk">
        <?php endif; ?>

        <p><strong>Judul Barang:</strong> <?= $title ?></p>
        <p><strong>Deskripsi:</strong><br><?= nl2br($description) ?></p>
        <p><strong>Nomor Rekening:</strong> <?= $accountNumber ?></p>
        <p><strong>Bank:</strong> <?= $bank ?></p>
        <p><strong>Nama Pemegang Rekening:</strong> <?= $accountHolder ?></p>
        <p><strong>Jumlah Transaksi:</strong> <?= $transaction ?></p>
        <p><strong>Nomor HP Tujuan:</strong> <?= $mobile ?: '-' ?></p>
        <p><strong>Email Tujuan:</strong> <?= $email ?: '-' ?></p>
      </div>

      <div class="back">
        <a href="form-pemesanan.html">⬅️ Kembali ke Form</a>
      </div>
    <?php else: ?>
      <p>Data belum dikirim.</p>
    <?php endif; ?>
  </div>
</body>
</html>
