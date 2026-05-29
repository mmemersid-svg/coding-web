<?php 
$bacasql = "SELECT * FROM Kategori";
$bacaquery = mysqli_query($conn, $bacasql);
?>

<nav class="navbar navbar-expand-lg bg-body-tertiary" style="z-index: 1100; position: relative;">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Navbar</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">

            <div class="d-none d-lg-block" style="width: 200px;"></div>

            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="#">Link</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        Kategori
                    </a>
                    <ul class="dropdown-menu">
                        <?php while ($data = mysqli_fetch_array($bacaquery)): ?>
                        <li>
                            <a class="dropdown-item" href="?kode=<?= $data[1] ?>"><?= $data[2] ?></a>
                        </li>
                        <?php endwhile; ?>
                    </ul>
                </li>
            </ul>

            <form class="d-flex" style="width: 200px;">
                <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" />
                <button class="btn btn-outline-success" type="submit">Search</button>
            </form>

        </div>
    </div>
</nav>