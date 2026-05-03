<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <h2>Edit User</h2>

        <?php
        require_once 'classes/users.php';
        $users = new Users();
        $id = $_GET['id'];
        $user = $users->readById($id);
        ?>

<form action="proses_user_update.php" method="POST">
        <input type="hidden" name="id" value="<?= $user['id']; ?>">
        <label for="nama">Nama:</label><br>
        <input type="text" name="nama" value="<?= $user['nama']; ?>"><br>
        <label for="email">Email:</label><br>
        <input type="email" name="email" value="<?= $user['email']; ?>"><br>
        <input type="submit" value="Submit">
    </form>

<br>
<a href="form_user.php">← Kembali</a>

</body>
</html>