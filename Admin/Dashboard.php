<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin - Ikuru</title>
    <style>
        body { font-family: sans-serif; margin: 0; padding: 0; }
        .wrapper { display: flex; min-height: 100vh; }
        main { flex-grow: 1; padding: 20px; background-color: #fafafa; }
    </style>
</head>
<body>

    <div class="wrapper">
        <?php include "../config/Coonect.php";?>
        <?php include '../components/sidebar.php'; ?>

        <main>
            <?php
            if (isset($_GET['openfile'])) {
                include "$_GET[openfile]";
            } else {
                // Default tampilan ringkasan admin
                echo "<h2>Selamat Datang di Dashboard Admin</h2>";
                echo "<p>Gunakan menu di samping untuk mengelola database toko.</p>";
            }
            ?>
        </main>
    </div>

</body>
</html>