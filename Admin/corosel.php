<h2>Kelola Data Carousel</h2>
<p><a href="FormCorosel.php">[+] Tambah Banner Baru</a></p>

<table border="1" cellpadding="8" cellspacing="0" style="width: 100%; text-align: left; background-color: white; border-collapse: collapse;">
    <thead style="background-color: #eee;">
        <tr>
            <th style="width: 5%;">No</th>
            <th>Gambar Banner</th>
            <th>Judul</th>
            <th style="width: 20%;">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        
        $sql = "SELECT * FROM Corosel";
        $query = mysqli_query($conn, $sql);
        $no = 1;

        while ($data = mysqli_fetch_array($query)) {
        ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td>
                <img src="../uploads/<?php echo $data[3]; ?>" width="120" alt="Banner">
            </td>
            <td><?php echo $data[1]; ?></td>
            <td><?php echo $data[2]; ?></td>
            <td>
                <a href="formcorosel_edit&id=<?php echo $data[0]; ?>">Edit</a>
                |
                <form action="Delete_corosel.php" method="POST" style="display:inline;" onsubmit="return confirm('Hapus data ini?')">
                    <input type="hidden" name="pilno" value="<?php echo $data[0]; ?>">
                    <button type="submit" style="color: red; cursor: pointer; border: none; background: none; padding: 0;">Delete</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>