<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Index</title>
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

    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <a class="navbar-brand font-cinzel" href="#">Ikuru</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="Main.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">About</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            Kategori
                        </a>
                        <ul class="dropdown-menu">
                            <?php 
                            include "Coonect.php";
                            $bacasql = "SELECT * FROM Kategori";
                            $bacaquery = mysqli_query($conn, $bacasql);
                            while ($databaris = mysqli_fetch_array($bacaquery)) {
                                echo "<li><a class='dropdown-item' href='?kode=$databaris[1]'>$databaris[2]</a></li>";
                            }
                            ?>
                        </ul>
                    </li>
                </ul>
            </li>
        </ul>
            <div class="d-flex align-items-center ms-auto gap-2">
                        <form class="d-flex">
                        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" />
                        <button class="btn btn-outline-success" type="submit">Search</button>
                        </form>
                        <a class="nav-link" href="#">Login</a>
            </div>


            </div>
        </div>
    </nav>


    
<div class=" carousel-inner  ">
  <div class="row gx-5 bg-Success">
    <div class="col ">
      <div class="p-5 bg-light ">
      Nama produk : <?php echo $_GET['produk'] ?>  <br> 
      Nama Harga : <?php echo $_GET['harga'] ?>  <br> 
      <img src="boot/<?php echo $_GET['img'] ?>" width="100" height="50">
    </div>
    </div>
    <div class="col">
      <div class="p-5 bg-light">
      ======  
      MASUKAN NILAI JUMLAH A :
<select id="jum" name="jum" onclick="manggil();" > 
    <option value="1">1 </option>
    <option value="2">2 </option>
    <option value="3">3 </option>
</select>
<p>Harga :  <b id="harbar"> </b> </p>   <p> total bayar :  <b id="total" > </b></p>

<script>
var harga = <?php echo $_GET['harga'] ?> ;

document.getElementById("harbar").innerHTML=harga;

function manggil() {
var nilaijumlah=document.getElementById("jum").value ;

var hasil= parseInt (harga *  nilaijumlah );

document.getElementById("total").innerHTML=hasil;
}
</script>

    <div class="fixed-bottom">
        
        <?php include 'components/Footer.php'; ?>
    </div>

    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>