<?php

require_once 'classes/mahasiswa.php';
    $mahasiswa = new Mahasiswa();


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $jurusan = $_POST['jurusan'];
    $email = $_POST['email'];
    $no_hp = $_POST['no_hp'];

    if ($mahasiswa->update($nim, $nama, $jurusan, $email, $no_hp)) {
        echo "<script>alert('Data berhasil diperbarui.'); window.location.href='formMahasiswa.php';</script>";
    } else {
        echo "<script>alert('Gagal update data.'); window.location.href='formMahasiswa.php';</script>";
    } 
}else {
    echo "Metode request tidak valid.";
}