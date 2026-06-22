<?php

class SparePart
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll(): array
    {
        $sql = "SELECT s.*, sup.name AS supplier_name
                FROM spareparts s
                LEFT JOIN suppliers sup ON sup.id = s.supplier_id
                ORDER BY s.id DESC";

        return $this->pdo->query($sql)->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM spareparts WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        return $row !== false ? $row : null;
    }

    public function create(array $data): bool
    {
        $sql = 'INSERT INTO spareparts
                (name, reference, brand, amount, stock_minimum, price_purchase, price_sale, supplier_id)
                VALUES
                (:name, :reference, :brand, :amount, :stock_minimum, :price_purchase, :price_sale, :supplier_id)';

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':name'           => $data['name'],
            ':reference'      => $data['reference'] ?: null,
            ':brand'          => $data['brand'] ?: null,
            ':amount'         => $data['amount'],
            ':stock_minimum'  => $data['stock_minimum'],
            ':price_purchase' => $data['price_purchase'],
            ':price_sale'     => $data['price_sale'],
            ':supplier_id'    => $data['supplier_id'] ?: null,
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $sql = 'UPDATE spareparts
                SET name = :name, reference = :reference, brand = :brand,
                    amount = :amount, stock_minimum = :stock_minimum,
                    price_purchase = :price_purchase, price_sale = :price_sale,
                    supplier_id = :supplier_id
                WHERE id = :id';

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':name'           => $data['name'],
            ':reference'      => $data['reference'] ?: null,
            ':brand'          => $data['brand'] ?: null,
            ':amount'         => $data['amount'],
            ':stock_minimum'  => $data['stock_minimum'],
            ':price_purchase' => $data['price_purchase'],
            ':price_sale'     => $data['price_sale'],
            ':supplier_id'    => $data['supplier_id'] ?: null,
            ':id'             => $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM spareparts WHERE id = ?');

        return $stmt->execute([$id]);
    }
}