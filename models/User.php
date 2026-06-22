<?php

class User
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll(): array
    {
        return $this->pdo
            ->query("SELECT * FROM users ORDER BY id DESC")
            ->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);

        return $stmt->fetch() ?: null;
    }

    public function create(array $data): bool
    {
        $sql = "INSERT INTO users
                (name, mail, password, rol, active, date_created)
                VALUES
                (:name, :mail, :password, :rol, :active, NOW())";

        return $this->pdo->prepare($sql)->execute([
            ':name' => $data['name'],
            ':mail' => $data['mail'],
            ':password' => password_hash($data['password'], PASSWORD_DEFAULT),
            ':rol' => $data['rol'],
            ':active' => $data['active'] ? 1 : 0
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE users
                SET name = :name,
                    mail = :mail,
                    rol = :rol,
                    active = :active
                WHERE id = :id";

        return $this->pdo->prepare($sql)->execute([
            ':name' => $data['name'],
            ':mail' => $data['mail'],
            ':rol' => $data['rol'],
            ':active' => $data['active'] ? 1 : 0,
            ':id' => $id
        ]);
    }

    public function delete(int $id): bool
    {
        return $this->pdo
            ->prepare("DELETE FROM users WHERE id = ?")
            ->execute([$id]);
    }
}