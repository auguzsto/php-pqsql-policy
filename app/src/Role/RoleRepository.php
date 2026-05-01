<?php

namespace App\Application\Role;

use App\Application\Core\Repository;
use App\Application\Core\Result;
use App\Application\Core\Success;
use PDO;

class RoleRepository extends Repository
{
    private string $table = "roles";

    /**
     * Summary of apply
     * @param string $tableName
     * @param string $username
     * @param array $permission
     * @return Success<bool>
     */
    public function insert(string $tableName, string $username, array $permission = []): Result
    {
        $stmt = $this->open()->prepare("
            INSERT INTO $this->table (table_name, username, can_select, can_insert, can_update, can_delete)
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        $result = $stmt->execute([
            $tableName,
            $username,
            $permission["can_select"] ?? 0,
            $permission["can_insert"] ?? 0,
            $permission["can_update"] ?? 0,
            $permission["can_delete"] ?? 0,
        ]);

        return new Success($result);
    }

    /**
     * Summary of apply
     * @param string $username
     * @param array $permission
     * @return Success<bool>
     */
    public function update(string $tableName, string $username, array $permission = []): Result
    {
        $stmt = $this->open()->prepare("
            UPDATE $this->table SET can_select = ?, can_insert = ?, can_update = ?, can_delete = ? WHERE table_name = ? AND username = ?
        ");

        $result = $stmt->execute([
            $permission["can_select"] ?? 0,
            $permission["can_insert"] ?? 0,
            $permission["can_update"] ?? 0,
            $permission["can_delete"] ?? 0,
            $tableName,
            $username,
        ]);

        return new Success($result);
    }

    /**
     * Summary of isExists
     * @param string $tableName
     * @param string $username
     * @return bool
     */
    public function isExists(string $tableName, string $username): bool
    {
        $stmt = $this->open()->prepare("SELECT 1 FROM $this->table WHERE table_name = ? AND username = ?");
        $stmt->execute([
            $tableName,
            $username,
        ]);

        $result = (bool) $stmt->fetch(PDO::FETCH_ASSOC);
        return $result;
    }
}