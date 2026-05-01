<?php

namespace App\Application\Auth;

use App\Application\Core\Failure;
use App\Application\Core\Repository;
use App\Application\Core\Result;
use App\Application\Core\Success;
use PDO;
use PDOException;

class AuthRepository extends Repository
{
    private string $table = "auth";

    /**
     * Summary of findByUsername
     * @return Result<array>
     */
    public function findByUsername(string $username, string $password): Result
    {
        $stmt = $this->open()->prepare("SELECT * FROM $this->table WHERE username = ? AND password = ?");
        $stmt->execute([$username, $password]);
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if (empty($result)) {
            return new Failure([]);
        }
        return new Success($result);
    }

    /**
     * Summary of create
     * @param string $username
     * @param string $password
     * @return Result<string>
     */
    public function create(string $username, string $password): Result
    {
        try {
            $stmt = $this->open()->prepare("INSERT INTO $this->table (username, password) VALUES(?, ?) RETURNING id");
            $stmt->execute([$username, $password]);
            return new Success($stmt->fetch()[0]);
        } catch (PDOException $th) {
            return new Failure($th->getMessage());
        }
    }
}