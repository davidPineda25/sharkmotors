<?php

require_once '../config/connection.php';

class Employee
{
    private $conn;

    public function __construct()
    {
        global $conn;
        $this->conn = $conn;
    }

    public function getAll()
    {
        $sql = "SELECT * FROM employees";
        return mysqli_query($this->conn, $sql);
    }

    public function getById($id)
    {
        $sql = "SELECT * FROM employees WHERE id = $id";
        return mysqli_query($this->conn, $sql);
    }

    public function create($name, $ocupation, $cellphone, $user_id)
    {
        $sql = "
            INSERT INTO employees
            (name, ocupation, cellphone, active, user_id)
            VALUES
            ('$name','$ocupation','$cellphone',1,$user_id)
        ";

        return mysqli_query($this->conn, $sql);
    }

    public function update($id,$name,$ocupation,$cellphone)
    {
        $sql = "
            UPDATE employees
            SET
            name='$name',
            ocupation='$ocupation',
            cellphone='$cellphone'
            WHERE id=$id
        ";

        return mysqli_query($this->conn,$sql);
    }

    public function delete($id)
    {
        $sql = "DELETE FROM employees WHERE id=$id";
        return mysqli_query($this->conn,$sql);
    }
}