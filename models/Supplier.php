<?php

require_once 'connection.php';

class Supplier
{
    private $conn;

    public function __construct()
    {
        global $conn;
        $this->conn = $conn;
    }

    public function getAll()
    {
        return mysqli_query(
            $this->conn,
            "SELECT * FROM suppliers"
        );
    }

    public function create(
        $name,
        $cellphone,
        $city
    )
    {
        $sql = "
        INSERT INTO suppliers
        (name,cellphone,city,active)
        VALUES
        ('$name','$cellphone','$city',1)
        ";

        return mysqli_query($this->conn,$sql);
    }
}