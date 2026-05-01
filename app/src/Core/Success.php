<?php

namespace App\Application\Core;

use App\Application\Core\Result;

/**
 * @template T
 */
class Success extends Result
{
    /**
     * Summary of value
     * @var T
     */
    private $value;

    /**
     * Summary of __construct
     * @param T $value
     */
    public function __construct($value)
    {
        $this->value = $value;
    }

    /**
     * Summary of value
     * @return T
     */
    public function value()
    {
        return $this->value;
    }

}