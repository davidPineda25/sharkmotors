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
        $sql = "SELECT sp.*, s.name AS supplier_name
                FROM spareparts sp
                LEFT JOIN suppliers s ON s.id = sp.supplier_id
                ORDER BY sp.id DESC";

        return $this->pdo->query($sql)->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM spareparts WHERE id = ?");
        $stmt->execute([$id]);

        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function create(array $data): bool
    {
        $sql = "INSERT INTO spareparts
                (name, reference, brand, amount, stock_minimum,
                 price_purchase, price_sale, supplier_id)
                VALUES
                (:name, :reference, :brand, :amount, :stock_minimum,
                 :price_purchase, :price_sale, :supplier_id)";

        return $this->pdo->prepare($sql)->execute([
            ':name' => $data['name'],
            ':reference' => $data['reference'],
            ':brand' => $data['brand'],
            ':amount' => $data['amount'],
            ':stock_minimum' => $data['stock_minimum'],
            ':price_purchase' => $data['price_purchase'],
            ':price_sale' => $data['price_sale'],
            ':supplier_id' => $data['supplier_id']
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE spareparts SET
                    name = :name,
                    reference = :reference,
                    brand = :brand,
                    amount = :amount,
                    stock_minimum = :stock_minimum,
                    price_purchase = :price_purchase,
                    price_sale = :price_sale,
                    supplier_id = :supplier_id
                WHERE id = :id";

        return $this->pdo->prepare($sql)->execute([
            ':name' => $data['name'],
            ':reference' => $data['reference'],
            ':brand' => $data['brand'],
            ':amount' => $data['amount'],
            ':stock_minimum' => $data['stock_minimum'],
            ':price_purchase' => $data['price_purchase'],
            ':price_sale' => $data['price_sale'],
            ':supplier_id' => $data['supplier_id'],
            ':id' => $id
        ]);
    }

    public function delete(int $id): bool
    {
        return $this->pdo
            ->prepare("DELETE FROM spareparts WHERE id = ?")
            ->execute([$id]);
    }
}