<?php

namespace App\Exceptions;

use RuntimeException;

/** A content folder that cannot be imported. Every problem found is listed. */
class InvalidContent extends RuntimeException
{
    /**
     * @param  list<string>  $problems
     */
    public function __construct(public readonly array $problems)
    {
        parent::__construct(implode("\n", $problems));
    }
}
