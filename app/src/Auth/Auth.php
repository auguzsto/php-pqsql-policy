<?php

namespace App\Application\Auth;

use App\Application\Core\Failure;
use App\Application\Core\Result;
use App\Application\Core\Success;

class Auth
{
    /**
     * Summary of signIn
     * @return Result<string>
     */
    public static function signIn(string $username, string $password): Result
    {
        $repository = new AuthRepository();
        $result = $repository->findByUsername($username, $password);
        if (!$result->success()) {
            Auth::destroySession($username);
            return new Failure("Username or password incorrect");
        }

        Auth::createSession($username);
        return new Success("Authenticated");
    }
    
    /**
     * Summary of createSession
     * @return void
     */
    public static function createSession(string $username): void
    {
        $_SESSION["user"] = $username;
    }

     /**
     * Summary of createSession
     * @return void
     */
    public static function destroySession(string $username): void
    {
        unset($_SESSION["user"]);
    }


}