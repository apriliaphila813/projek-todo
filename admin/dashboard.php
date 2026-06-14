<?php
require_once '../config/database.php';
session_start();

    if(!isset($_SESSION['admin_id'])){
        header("Location: login.php");
        exit;
    }
/* HITUNG TOTAL TODO */
$total = mysqli_query($koneksi, "SELECT * FROM todo");
$total_todo = mysqli_num_rows($total);

/* HITUNG TODO SELESAI */
$selesai = mysqli_query($koneksi, "SELECT * FROM todo WHERE status='selesai'");
$total_selesai = mysqli_num_rows($selesai);

/* HITUNG TODO BELUM */
$belum = mysqli_query($koneksi, "SELECT * FROM todo WHERE status='belum'");
$total_belum = mysqli_num_rows($belum);

/* AMBIL DATA TODO */
$data = mysqli_query($koneksi, "SELECT * FROM todo ORDER BY id DESC");

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Todo List</title>
    <link rel="stylesheet" href="../css/style.css">

   
</head>
<body>

<div class="container">

    <h1>Dashboard Todo List</h1>

    <!-- CARD DASHBOARD -->
    <div class="dashboard">

        <div class="card blue">
            <p>Total Todo</p>
            <h2><?= $total_todo; ?></h2>
        </div>

        <div class="card green">
            <p>Todo Selesai</p>
            <h2><?= $total_selesai; ?></h2>
        </div>

        <div class="card red">
            <p>Belum Selesai</p>
            <h2><?= $total_belum; ?></h2>
        </div>

    </div>

  <!-- TODO LIST TABEL -->
   <div class="tmt">
    <a href="../index.php" class="tmb">Tambah Data</a><br>
    <a href="logout.php" style="color: black;" class="tmb" >Keluar</a><br>
    </div>
<div class="todo-box">
    <table>

        
        <tr>
            <th>No</th>
            <th>Kegiatan</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php $no = 1; ?>
        <?php while($row = mysqli_fetch_assoc($data)) : ?>

        <tr>

            <td><?= $no++; ?></td>

            <td class="<?= $row['status'] == 'selesai' ? 'selesai' : '' ?>">
                <?= $row['kegiatan']; ?>
            </td>

            <td>
                <?= $row['status']; ?>
            </td>

            <td>

                <?php if($row['status'] == 'belum') : ?>

                <a href="edit.php?id=<?= $row['id']; ?>" class="done-s">
                    SELESAI
                </a>
                |
                <?php endif; ?>

                <a href="hapus.php?id=<?= $row['id']; ?>" class="done-h" onclick="return confirm('Yakin hapus?')">

                    HAPUS

                </a>

            </td>

        </tr>

        <?php endwhile; ?>
    </table>

</div>

</div>

</body>
</html>