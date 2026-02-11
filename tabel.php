<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Data Pembelian - SweetBite</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(to right, #e8f5e9, #fce4ec);
        }
        .table thead {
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
    <h2 class="text-center mb-4">💚 Data Pembelian Kue 💗</h2>

    <div class="card shadow rounded-4 p-3">
        <table class="table table-striped table-hover text-center">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Jenis Kue</th>
                    <th>Jumlah</th>
                    <th>Alamat</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>Azami</td>
                    <td>Brownies</td>
                    <td>2</td>
                    <td>Jakarta</td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>Key</td>
                    <td>Cheesecake</td>
                    <td>1</td>
                    <td>Jember</td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>Asha</td>
                    <td>Red Velvet</td>
                    <td>3</td>
                    <td>Malang</td>
                </tr>
                <tr>
                    <td>4</td>
                    <td>Safa</td>
                    <td>Tiramisu</td>
                    <td>1</td>
                    <td>Banyuwangi</td>
                </tr>
            </tbody>
        </table>

        <div class="text-center mt-3">
            <a href="form.php" class="btn btn-pink me-2">Tambah Pesanan</a>
            <a href="belajar.php" class="btn btn-green">Kembali</a>
        </div>
    </div>
</div>

</body>
</html>
