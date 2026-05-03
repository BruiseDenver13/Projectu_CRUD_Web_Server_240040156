<?php
require_once 'classes/mahasiswa.php';

$mahasiswa = new Mahasiswa();
$nim = $_GET['nim'];

if ($mahasiswa->delete($nim)) {
    echo "<script>
        alert('Data berhasil dihapus');
        window.location.href='formMahasiswa.php';
    </script>";
} else {
    echo "<script>
        alert('Gagal menghapus data');
        window.location.href='formMahasiswa.php';
    </script>";
}
?>