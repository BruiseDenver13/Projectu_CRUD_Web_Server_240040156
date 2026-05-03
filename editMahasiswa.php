<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <h2>Edit Mahasiswa</h2>

        <?php
        require_once 'classes/mahasiswa.php';
        $mahasiswa = new Mahasiswa();
        $nim = $_GET['nim'];
        $user = $mahasiswa->readById($nim);
        ?>

<form action="proses_mahasiswa_update.php" method="POST">
        <input type="hidden" name="nim" value="<?= $user['nim']; ?>">
        <label for="nama">Nama:</label><br>
        <input type="text" name="nama" value="<?= $user['nama']; ?>"><br>
        <label for="jurusan">Jurusan:</label><br>
        <input type="text" name="jurusan" value="<?= $user['jurusan']; ?>"><br>
        <label for="email">Email:</label><br>
        <input type="email" name="email" value="<?= $user['email']; ?>"><br>
        <label for="no_hp">No HP:</label><br>
        <input type="text" name="no_hp" value="<?= $user['no_hp']; ?>"><br>

        <input type="submit" value="Submit">
    </form>

<br>
<a href="formMahasiswa.php">← Kembali</a>

</body>
</html>