<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Input Mahasiswa</h2>
    <form action="proses_mahasiswa.php" method="POST">
        <label for="nim">NIM:</label><br>
        <input type="text" name="nim"><br>
        <label for="nama">Nama:</label><br>
        <input type="text" name="nama"><br>
        <label for="jurusan">Jurusan:</label><br>
        <input type="text" name="jurusan"><br>
        <label for="email">Email:</label><br>
        <input type="email" name="email"><br>
        <label for="no_hp">No HP:</label><br>
        <input type="text" name="no_hp"><br><br>
        <input type="submit" value="Submit">
    </form>
    <hr>
    <h2>Data Mahasiswa</h2>
    <table>
        <tr>
            <th>Nim</th>
            <th>Nama</th>
            <th>Jurusan</th>
            <th>Email</th>
            <th>No HP</th>
            <th>Action</th>
        </tr>
        <?php
        require_once 'classes/mahasiswa.php';
        $mahasiswa = new Mahasiswa();
        $data = $mahasiswa->read();
        while($row = $data->fetch_assoc()) {
            echo "
            <tr>
                <td>{$row['nim']}</td>
                <td>{$row['nama']}</td>
                <td>{$row['jurusan']}</td>
                <td>{$row['email']}</td>
                <td>{$row['no_hp']}</td>
                <td>
                    <a href='editMahasiswa.php?nim={$row['nim']}'>Edit</a>
                    <a href='hapusMahasiswa.php?nim={$row['nim']}' 
                    onclick=\"return confirm('Apakah benar ingin menghapus data ini?')\">Delete</a>
                </td>
            </tr>
            ";
        };
        ?>

    </table>

</body>
</html>