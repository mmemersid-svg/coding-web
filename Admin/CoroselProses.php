<?php 
include "../config/Coonect.php";

if(isset($_POST['submit'])) {
  
  $judul = $_POST['judul'];
  $ket = $_POST['keterangan'];

  $upload_dir = "../corosel";

   $foto = basename($_FILES['foto']['name']);
    $tmp_name = $_FILES['foto']['tmp_name'];
    $hasil1 = move_uploaded_file($tmp_name, "$upload_dir/$foto");
    
    $sql = "INSERT INTO Corosel(Judul,Keterangan,Image)
      values ('$judul', '$ket','$foto' )";
      $insert = mysqli_query($conn, $sql);
  
  
    if ($insert) {
        echo "<p style='color:green;'>berhasil</p>";
    } else {
        echo "<p style='color:red;'>gagal: " . mysqli_error($conn) . "</p>";
    }
}


?>