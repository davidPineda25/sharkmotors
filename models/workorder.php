<?php

class WorkOrder
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll(): array
    {
        $sql = "SELECT wo.*,
                       e.name AS employee_name,
                       u.name AS user_name
                FROM workorders wo
                LEFT JOIN employees e ON e.id = wo.employee_id
                LEFT JOIN users u ON u.id = wo.user_id
                ORDER BY wo.id DESC";

        return $this->pdo->query($sql)->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM workorders WHERE id = ?"
        );

        $stmt->execute([$id]);

        return $stmt->fetch() ?: null;
    }

    public function create(array $data): bool
    {
        $sql = "INSERT INTO workorders
                (namecustomer, vehicle, plate, description,
                 state, dateofentry, employee_id, user_id)
                VALUES
                (:namecustomer, :vehicle, :plate, :description,
                 :state, :dateofentry, :employee_id, :user_id)";

        return $this->pdo->prepare($sql)->execute([
            ':namecustomer' => $data['namecustomer'],
            ':vehicle' => $data['vehicle'],
            ':plate' => $data['plate'],
            ':description' => $data['description'],
            ':state' => $data['state'],
            ':dateofentry' => $data['dateofentry'],
            ':employee_id' => $data['employee_id'],
            ':user_id' => $data['user_id']
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE workorders
                SET namecustomer = :namecustomer,
                    vehicle = :vehicle,
                    plate = :plate,
                    description = :description,
                    state = :state,
                    dateofentry = :dateofentry,
                    employee_id = :employee_id,
                    user_id = :user_id
                WHERE id = :id";

        return $this->pdo->prepare($sql)->execute([
            ':namecustomer' => $data['namecustomer'],
            ':vehicle' => $data['vehicle'],
            ':plate' => $data['plate'],
            ':description' => $data['description'],
            ':state' => $data['state'],
            ':dateofentry' => $data['dateofentry'],
            ':employee_id' => $data['employee_id'],
            ':user_id' => $data['user_id'],
            ':id' => $id
        ]);
    }

    public function delete(int $id): bool
    {
        return $this->pdo
            ->prepare("DELETE FROM workorders WHERE id = ?")
            ->execute([$id]);
    }
}