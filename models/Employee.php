<?php


class Employee
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll(): array
    {
        $sql = "SELECT e.*, u.name AS user_name
                FROM employees e
                LEFT JOIN users u ON u.id = e.user_id
                ORDER BY e.id DESC";

        return $this->pdo->query($sql)->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM employees WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        return $row !== false ? $row : null;
    }

    public function create(array $data): bool
    {
        $sql = 'INSERT INTO employees (name, ocupation, cellphone, active, user_id)
                VALUES (:name, :ocupation, :cellphone, :active, :user_id)';

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':name'      => $data['name'],
            ':ocupation' => $data['ocupation'],
            ':cellphone' => $data['cellphone'] ?: null,
            ':active'    => $data['active'] ? 1 : 0,
            ':user_id'   => $data['user_id'] ?: null,
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $sql = 'UPDATE employees
                SET name = :name, ocupation = :ocupation, cellphone = :cellphone,
                    active = :active, user_id = :user_id
                WHERE id = :id';

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':name'      => $data['name'],
            ':ocupation' => $data['ocupation'],
            ':cellphone' => $data['cellphone'] ?: null,
            ':active'    => $data['active'] ? 1 : 0,
            ':user_id'   => $data['user_id'] ?: null,
            ':id'        => $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM employees WHERE id = ?');

        return $stmt->execute([$id]);
    }
}