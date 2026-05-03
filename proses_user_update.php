<?php

require_once 'classes/users.php';
    $users = new Users();


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $id = $_POST['id'];

    if ($users->update($id, $nama, $email)) {
        echo "<script>alert('Data berhasil diperbarui.'); window.location.href='form_user.php';</script>";
    } else {
        echo "<script>alert('Gagal update data.'); window.location.href='form_user.php';</script>";
    } 
}else {
    echo "Metode request tidak valid.";
}