<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Form Pembelian - SweetBite</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(to right, #e8f5e9, #fce4ec);
        }
        .card-header {
            background-color: #66bb6a;
            color: white;
        }
        .btn-pink {
            background-color: #ec407a;
            color: white;
        }
        .btn-pink:hover {
            background-color: #d81b60;
            color: white;
        }
        .btn-green {
            background-color: #43a047;
            color: white;
        }
        .btn-green:hover {
            background-color: #2e7d32;
            color: white;
        }
    </style>
</head>

<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow rounded-4">
                <div class="card-header text-center">
                    <h3>💗 Form Pembelian Kue 💚</h3>
                </div>

                <div class="card-body">
                    <form method="POST">

                        <div class="mb-3">
                            <label class="form-label">Nama Pembeli</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Pilih Kue</label>
                            <select name="kue" class="form-select" required>
                                <option value="">-- Pilih Kue --</option>
                                <option>Brownies</option>
                                <option>Cheesecake</option>
                                <option>Red Velvet</option>
                                <option>Tiramisu</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jumlah</label>
                            <input type="number" name="jumlah" class="form-control" min="1" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea name="alamat" class="form-control" rows="3" required></textarea>
                        </div>

                        <div class="text-center">
                            <button type="submit" class="btn btn-pink me-2">Pesan</button>
                            <button type="reset" class="btn btn-green">Reset</button>
                        </div>

                    </form>
                </div>
            </div>

            <div class="text-center mt-3">
                <a href="belajar.php" class="btn btn-green">Kembali ke Beranda</a>
            </div>

        </div>
    </div>
</div>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama   = $_POST['nama'];
    $kue    = $_POST['kue'];
    $jumlah = $_POST['jumlah'];
    $alamat = $_POST['alamat'];

    echo "<div class='container mt-4'>";
    echo "<div class='alert' style='background-color:#f8bbd0'>";
    echo "<h5>Detail Pesanan:</h5>";
    echo "Nama: $nama <br>";
    echo "Kue: $kue <br>";
    echo "Jumlah: $jumlah <br>";
    echo "Alamat: $alamat";
    echo "</div></div>";
}
?>

</body>
</html>
