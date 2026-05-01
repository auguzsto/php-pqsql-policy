<?php

namespace App\Application\Order;

use App\Application\Core\Repository;
use PDO;

class OrderRepository extends Repository
{
    private string $table = "orders";

    /**
     * Summary of all
     * @return array
     */
    public function all(): array
    {
        $stmt = $this->open()->prepare("SELECT * FROM $this->table");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}