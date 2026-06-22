<?php

class WorkOrderSparePart
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Obtener todos los repuestos asociados a una orden
     */
    public function getByWorkOrder(int $workOrderId): array
    {
        $sql = "SELECT wsp.*,
                       sp.name,
                       sp.reference,
                       sp.brand
                FROM workorder_spareparts wsp
                INNER JOIN spareparts sp
                    ON sp.id = wsp.sparepart_id
                WHERE wsp.workorder_id = :workorder_id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':workorder_id' => $workOrderId
        ]);

        return $stmt->fetchAll();
    }

    /**
     * Obtener un registro por id
     */
    public function getById(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM workorder_spareparts WHERE id = ?"
        );

        $stmt->execute([$id]);

        return $stmt->fetch() ?: null;
    }

    /**
     * Agregar repuesto a una orden
     */
    public function create(array $data): bool
    {
        $sql = "INSERT INTO workorder_spareparts
                (
                    workorder_id,
                    sparepart_id,
                    quantity,
                    price
                )
                VALUES
                (
                    :workorder_id,
                    :sparepart_id,
                    :quantity,
                    :price
                )";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':workorder_id' => $data['workorder_id'],
            ':sparepart_id' => $data['sparepart_id'],
            ':quantity' => $data['quantity'],
            ':price' => $data['price']
        ]);
    }

    /**
     * Actualizar cantidad y precio
     */
    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE workorder_spareparts
                SET quantity = :quantity,
                    price = :price
                WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':quantity' => $data['quantity'],
            ':price' => $data['price'],
            ':id' => $id
        ]);
    }

    /**
     * Eliminar un repuesto de la orden
     */
    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare(
            "DELETE FROM workorder_spareparts WHERE id = ?"
        );

        return $stmt->execute([$id]);
    }

    /**
     * Eliminar todos los repuestos de una orden
     */
    public function deleteByWorkOrder(int $workOrderId): bool
    {
        $stmt = $this->pdo->prepare(
            "DELETE FROM workorder_spareparts
             WHERE workorder_id = ?"
        );

        return $stmt->execute([$workOrderId]);
    }

    /**
     * Calcular total de repuestos de una orden
     */
    public function getTotalByWorkOrder(int $workOrderId): float
    {
        $sql = "SELECT COALESCE(SUM(quantity * price),0) total
                FROM workorder_spareparts
                WHERE workorder_id = :workorder_id";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':workorder_id' => $workOrderId
        ]);

        return (float) $stmt->fetch()['total'];
    }
}