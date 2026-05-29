<?php 
$upload_dir = "uploads";
if (isset($_GET['kode'])) {
    $pilihkode = "WHERE kode='$_GET[kode]'";
} else {
    $pilihkode = "";
}

$bacasql = "SELECT * FROM Produk $pilihkode";
$bacaquery = mysqli_query($conn, $bacasql);
$cek = mysqli_num_rows($bacaquery);
?>

<div class="my-10 p-3 carousel-inner">
    <div class="row row-cols-1 row-cols-md-3 justify-content-center" style="gap: 100px;">
        <?php if ($cek == 0): ?>
        <div class="col-12 text-center py-5">
            <p class="text-muted">Tidak ada data produk</p>
        </div>
        <?php else: ?>
            <?php while ($data = mysqli_fetch_array($bacaquery)): ?>
            <div class="card" style="width: 18rem;">
                <img src="<?= $upload_dir ?>/<?= $data[5] ?>" class="card-img-top" alt="...">
                <div class="card-body">
                    <h5 class="card-title"><?= $data[2] ?></h5>
                    <p class="card-text"><?= $data[3] ?></p>
                    <h5 class="fw-bold" style="color: #b27b56;">Rp<?= number_format($data[4], 0, ',', '.') ?></h5>
                    <a href="Checkout.php?produk=<?= $data[2] ?>&harga=<?= $data[4] ?>&img=<?= $data[5] ?> " class="btn btn-primary">Beli</a>
                </div>
            </div>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>
</div>