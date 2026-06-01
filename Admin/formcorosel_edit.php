<?php 

include "../config/Coonect.php";
$corosel_dir = "../corosel";
$bacasql = "SELECT * FROM Corosel WHERE No='$_GET'[id]'";
$bacaquery = mysqli_query($conn, $bacasql);
$data = mysqli_fetch_array($bacasql);

?>

<table border="1" width="100%">
  <tr>
    <td><strong>FORM EDIT DATA</strong></td>
  </tr>

  <tr>
    <td>
      <form action="coroselprosess_edit.php" method="POST" enctype="multipart/form-data">

        <!-- NO -->
        <label>NO</label><br>
        <input type="number" name="no" value="<?= $databaris[0] ?>" readonly><br><br>

        <!-- NAMA BARANG -->
        <label>Judul</label><br>
        <input type="text" name="judul" value="<?= $databaris[1] ?>" required><br><br>

        <!-- DESKRIPSI -->
        <label>Keterangan</label><br>
        <textarea name="keterangan" rows="4" cols="40"><?= $databaris[2] ?></textarea><br><br>



        <!-- GAMBAR LAMA1 -->
        <label>Gambar Lama</label><br>
        <img src="<?= $upload_dir ?>/<?= $databaris[3] ?>" width="150"><br><br>

        <input type="hidden" name="foto_lama" value="<?= $databaris[3] ?>">
        <!-- GANTI GAMBAR -->
        GAMBAR 1: <input type="file" name="foto"><br><br>
        
        <input type="submit" name="submit" value="Update Data">

      </form>
    </td>
  </tr>
</table>