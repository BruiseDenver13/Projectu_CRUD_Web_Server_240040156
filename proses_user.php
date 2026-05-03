<?php

require_once 'classes/users.php';
    $users = new Users();


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    if ($users->create($nama, $email, $password)) {
        echo "Data berhasil disimpan.";
    } else {
        echo "Gagal menyimpan data.";
    } 
}else {
    echo "Metode request tidak valid.";
}