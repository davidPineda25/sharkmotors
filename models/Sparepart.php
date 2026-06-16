<?php

require_once 'connection.php';

class Sparepart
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
            "SELECT * FROM spareparts"
        );
    }

    public function create(
        $name,
        $reference,
        $brand,
        $amount,
        $stock_minimum,
        $price_purchase,
        $price_sale
    )
    {
        $sql = "
        INSERT INTO spareparts
        (name,reference,brand, amount, stock_minimum, price_purchase, price_sale)
        VALUES
        ('$name','$reference','$brand','$amount','$stock_minimum','$price_purchase','$price_sale')
        ";

        return mysqli_query($this->conn,$sql);
    }
    public function update($id,$name,$reference,$brand,$amount,$stock_minimum,$price_purchase,$price_sale)
    {
        $sql = "
            UPDATE spareparts
            SET
            name='$name',
            reference='$reference',
            brand='$brand',
            amount='$amount',
            stock_minimum='$stock_minimum',
            price_purchase='$price_purchase',
            price_sale='$price_sale'
            WHERE id=$id
        ";

        return mysqli_query($this->conn,$sql);
    }

    public function delete($id)
    {
        $sql = "DELETE FROM spareparts WHERE id=$id";
        return mysqli_query($this->conn,$sql);
    }
}