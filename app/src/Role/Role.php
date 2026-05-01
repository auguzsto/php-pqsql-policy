<?php

namespace App\Application\Role;

use App\Application\Core\Result;

class Role
{
    public string $tableName;
    public string $username;
    public array $permission;
    private RoleRepository $repository;

    public function __construct(string $tableName, string $username, array $permission)
    {
        $this->tableName = $tableName;
        $this->username = $username;
        $this->permission = $permission;
        $this->repository = new RoleRepository();
    }

    /**
     * Summary of enable
     * @return Result<bool>
     */
    public function active(): Result
    {
        if ($this->isExists()) {
           $result = $this->repository->update($this->tableName, $this->username, $this->permission);
           return $result;
        }

        $result = $this->repository->insert($this->tableName, $this->username, $this->permission);
        return $result;
    }

    /**
     * Summary of disable
     * @return Result<bool>
     */
    public function desactive(): Result
    {
        $result = $this->repository->update($this->tableName, $this->username, []);
        return $result;
    }
    
    /**
     * Summary of isExists
     * @return bool
     */
    private function isExists(): bool
    {
        $result = $this->repository->isExists($this->tableName, $this->username);
        return $result;
    }
}