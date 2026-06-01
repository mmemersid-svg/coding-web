<?php
// 1. Panggil koneksi database
include "../config/Coonect.php";

// 2. Ambil data POST dan masukkan ke variabel biasa dulu (Biar Aman dan Bersih)
$id_pilihan = $_POST['pilno'];
  
// 3. Masukkan variabel tadi ke dalam Query DELETE
$del = "DELETE FROM Corosel WHERE NO = '$id_pilihan'";

$ubahqu = mysqli_query($conn, $del);

// 4. Cek Kondisi Keberhasilan
if($ubahqu) {
    header("Location: dashboard.php?openfile=corosel.php");
    exit();
} else {

    echo "Data gagal diubah/dihapus! Error: " . mysqli_error($conn);
}
?>