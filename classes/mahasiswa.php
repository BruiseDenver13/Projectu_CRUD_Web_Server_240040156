<?php

require_once 'config/Database.php';

class Mahasiswa {
    private $table = "mahasiswa";

    public function __construct(){
    $db = new Database();
    $this->conn = $db->getConnection();
    }

     public function create ($nim, $nama, $jurusan, $email, $no_hp){
        $qry = "INSERT INTO $this->table (nim, nama, jurusan, email, no_hp) VALUES (?,?,?,?,?)";
        $stmt = $this->conn->prepare($qry);
        $stmt->bind_param("sssss", $nim, $nama, $jurusan, $email, $no_hp);
        return $stmt->execute();
    }

    public function read(){
        $qry = "SELECT * FROM $this->table";
        return $this->conn->query($qry);
    }

    public function readById($nim){
        $qry = "SELECT * FROM $this->table WHERE nim=?";
        $stmt = $this->conn->prepare($qry);
        $stmt->bind_param("s", $nim);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function update($nim, $nama, $jurusan, $email, $no_hp){
        $qry = "UPDATE $this->table SET nama=?, jurusan=?, email=?, no_hp=? WHERE nim=?";
        $stmt = $this->conn->prepare($qry);
        $stmt->bind_param("sssss", $nama, $jurusan, $email, $no_hp, $nim);
        return $stmt->execute();
    }

    public function delete($nim){
    $qry = "DELETE FROM $this->table WHERE nim=?";
    $stmt = $this->conn->prepare($qry);
    $stmt->bind_param("s", $nim);
    return $stmt->execute();
    }

}
?>