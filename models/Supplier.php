<?php

class Supplier
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll(): array
    {
        return $this->pdo
            ->query('SELECT * FROM suppliers ORDER BY id DESC')
            ->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM suppliers WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        return $row !== false ? $row : null;
    }

    public function create(array $data): bool
    {
        $sql = 'INSERT INTO suppliers (name, cellphone, city, active)
                VALUES (:name, :cellphone, :city, :active)';

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':name'      => $data['name'],
            ':cellphone' => $data['cellphone'] ?: null,
            ':city'      => $data['city'],
            ':active'    => $data['active'] ? 1 : 0,
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $sql = 'UPDATE suppliers
                SET name = :name, cellphone = :cellphone, city = :city, active = :active
                WHERE id = :id';

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':name'      => $data['name'],
            ':cellphone' => $data['cellphone'] ?: null,
            ':city'      => $data['city'],
            ':active'    => $data['active'] ? 1 : 0,
            ':id'        => $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM suppliers WHERE id = ?');

        return $stmt->execute([$id]);
    }
}