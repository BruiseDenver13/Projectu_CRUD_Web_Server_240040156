<?php

require_once 'classes/mahasiswa.php';
    $mahasiswa = new Mahasiswa();


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $jurusan = $_POST['jurusan'];
    $email = $_POST['email'];
    $no_hp = $_POST['no_hp'];

    if ($mahasiswa->create($nim, $nama, $jurusan, $email, $no_hp)) {
        echo "<script>
            alert('Data berhasil disimpan');
            window.location.href='formMahasiswa.php';
        </script>";
    } else {
        echo "<script>
            alert('Gagal menyimpan data');
            window.location.href='formMahasiswa.php';
        </script>";
    }
}else {
    echo "Metode request tidak valid.";
}