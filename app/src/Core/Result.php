<?php

namespace App\Application\Core;

/**
 * @template T
 */
abstract class Result
{
    /**
     * Summary of value
     * @var T
     */
    private $value;

    /**
     * Summary of value
     * @return T
     */
    public function value()
    {
        return $this->value;
    }

    /**
     * Summary of success
     * @return bool
     */
    public function success(): bool
    {
        if ($this instanceof Success) {
            return true;
        }

        return false;
    }
}