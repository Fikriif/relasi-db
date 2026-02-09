<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$query = mysqli_query($conn, "SELECT * FROM karyawan WHERE user_id='$user_id'");
?>

<!DOCTYPE html>
<html>

<body>

    <h2>Dashboard - <?= $_SESSION['username']; ?></h2>

    <h3>Tambah Data Karyawan</h3>
    <form action="save_karyawan.php" method="post">
        Nama <br>
        <input type="text" name="nama" required><br><br>

        Jabatan <br>
        <input type="text" name="jabatan" required><br><br>

        Gaji <br>
        <input type="number" name="gaji" required><br><br>

        <button type="submit">Tambah</button>
    </form>

    <hr>

    <h3>Data Karyawan Saya</h3>

    <table border="1" cellpadding="8">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Jabatan</th>
            <th>Gaji</th>
        </tr>

        <?php $no = 1;
        while ($row = mysqli_fetch_assoc($query)) : ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $row['nama']; ?></td>
                <td><?= $row['jabatan']; ?></td>
                <td>Rp <?= number_format($row['gaji']); ?></td>
            </tr>
        <?php endwhile; ?>

    </table>

    <br>
    <a href="logout.php">Logout</a>

</body>

</html>