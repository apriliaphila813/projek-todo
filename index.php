<?php
    require_once 'config/database.php';
session_start();

    if(!isset($_SESSION['admin_id'])){
        header("Location: admin/login.php");
        exit;
    }

    
    /* TAMBAH DATA */
if(isset($_POST['tambah'])){
    $kegiatan = $_POST['kegiatan'];
    mysqli_query($koneksi, "INSERT INTO todo VALUES( NULL, '$kegiatan', 'belum', CURRENT_TIMESTAMP )");
    header("Location:admin/dashboard.php");
}
    $data = mysqli_query($koneksi, "SELECT * FROM todo ORDER BY id DESC");
    
    ?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Todo List CRUD</title>
    <link rel="stylesheet" href="css/style.css">

</head>
<body>

    <div class="container-1">
        <div class="conten">

            <h1>TO-DO-LIST</h1>

            <form method="POST">

                <input type="text" name="kegiatan" placeholder="Masukkan kegiatan..." required>

                <button type="submit" name="tambah">
                    Tambah
                </button>

            </form>

            <?php while($row = mysqli_fetch_assoc($data)) : ?>

            <?php endwhile; ?>

        </div>
    </div>

</body>

</html>