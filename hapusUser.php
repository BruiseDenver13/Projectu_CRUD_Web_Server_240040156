<?php
require_once 'classes/users.php';

$users = new Users();
$id = $_GET['id'];

if ($users->delete($id)) {
    echo "<script>
        alert('Data berhasil dihapus');
        window.location.href='form_user.php';
    </script>";
} else {
    echo "<script>
        alert('Gagal menghapus data');
        window.location.href='form_user.php';
    </script>";
}
?>