<?php 

    ob_start();
    $judul = $_POST['judul'];
    $no = $_POST['no'];
    $keterangan = $_POST['keterangan'];
    $img_lama = $_POST['foto_lama'];
    
    $upload_dir = "../corosel";
    
    
    
    if (isset($_FILES['foto']) && $_FILES['foto']['name'] != "") {
    $name1 = basename($_FILES['foto']['name']);
    $tmp_name1 = $_FILES['foto']['tmp_name'];
    if (move_uploaded_file($tmp_name1, "$upload_dir/$name1")) {
        $foto = $name1;
    }
}

$ubah = "UPDATE Corosel SET
          Judul='$judul', 
          Keterangan='$keterangan',
          Image='$foto',
          WHERE No='$no' ";
          
          
$result = mysqli_query($conn, $ubah);

if(!$result){
    die("Update gagal: " . mysqli_error($conn));
} else {

// Redirect otomatis ke Admin.php
header("Location: Admin.php");
exit;

ob_end_flush(); // akhiri output buffering
}


?>