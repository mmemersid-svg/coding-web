<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout Finish</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">
    <style>
        .font-cinzel { font-family: "Playfair Display", serif; }
        body { background-color: #fafafa; }
    </style>
</head>
<body>

    <div class="container my-4" style="max-width: 600px;">
        <h2 class="font-cinzel text-center my-4" style="color: #b27b56;">Title web loren ipsum.</h2>
        
        <div class="card p-4 shadow-sm">
            <h4 class="text-center mb-4 text-success">✓ Transaksi Sukses</h4>
            
            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <td class="bg-light w-40">Nama Barang</td>
                        <td>Kulkas</td>
                    </tr>
                    <tr>
                        <td class="bg-light">Name pembeli</td>
                        <td>noname</td>
                    </tr>
                    <tr>
                        <td class="bg-light">Invoice</td>
                        <td>001</td>
                    </tr>
                    <tr>
                        <td class="bg-light">No Rek</td>
                        <td>BRI 00521123</td>
                    </tr>
                    <tr>
                        <td class="bg-light">Qty</td>
                        <td>2</td>
                    </tr>
                    <tr>
                        <td class="bg-light">Harga</td>
                        <td>5000</td>
                    </tr>
                    <tr class="table-secondary fw-bold">
                        <td>Total</td>
                        <td style="color: #b27b56;">10000</td>
                    </tr>
                </tbody>
            </table>

            <div class="text-center mt-3">
                <a href="index.php" class="btn btn-dark w-100">Kembali ke Home</a>
            </div>
        </div>
    </div>

    <?php include 'components/Footer.php'; ?>

    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>