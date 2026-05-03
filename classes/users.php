<?php

require_once 'config/Database.php';

class Users extends Database {
    private $table = "users";

    //method untuk insert

    public function create ($nama, $email, $password){
        $qry = "INSERT INTO $this->table (nama, email, password) VALUES (?,?,?)";
        $stmt = $this->conn->prepare($qry);
        $stmt->bind_param("sss", $nama, $email, $password);
        return $stmt->execute();
    }

    //method untuk select all

    public function read(){
        $qry = "SELECT * FROM $this->table";
        return $this->conn->query($qry);
    }

    //method untuk selectById

    public function readById($id){
        $qry = "SELECT * FROM $this->table WHERE id=?";
        $stmt = $this->conn->prepare($qry);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    //method update

    public function update($id, $nama, $email){
        $qry = "UPDATE $this->table SET nama=?, email=? WHERE id=?";
        $stmt = $this->conn->prepare($qry);
        $stmt->bind_param("ssi", $nama, $email, $id);
        return $stmt->execute();
    }

    //method delete

    public function delete($id){
    $qry = "DELETE FROM $this->table WHERE id=?";
    $stmt = $this->conn->prepare($qry);
    $stmt->bind_param("i", $id);
    return $stmt->execute();
        }
}

?>