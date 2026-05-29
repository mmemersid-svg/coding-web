<?php 
$corosel_dir = "corosel";
$bacasql = "SELECT * FROM Corosel";
$bacaquery = mysqli_query($conn, $bacasql);
$no = 0;
?>

<div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
        <?php while ($data = mysqli_fetch_array($bacaquery)): ?>
        <div class="carousel-item <?= $no == 0 ? 'active' : '' ?>">
            <img src="<?= $corosel_dir ?>/<?= $data[1] ?>" class="d-block w-100" style="height: 300px; object-fit: cover;">
            <div class="carousel-caption d-none d-md-block">
                <h5><?= $data[2] ?></h5>
                <p><?= $data[3] ?></p>
            </div>
        </div>
        <?php $no++; endwhile; ?>

        <?php  if ($no === 0 ) {?>
          <div class="carousel-item active">
            <img src="https://ditusi.co.id/blog/wp-content/uploads/2026/03/Sparxie-HSR.jpg" class="d-block w-100" style="height: 300px; object-fit: cover;" >
            <div class="carousel-caption d-none d-md-block">
                <h5 class="text-center display-1 font-cinzel">Welcome</h5>
                <p>ini website berjualana yang keren</p>
            </div>
          </div>
          <?php } ?>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>