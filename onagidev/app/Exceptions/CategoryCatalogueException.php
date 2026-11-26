<?php

namespace App\Exceptions;

use RuntimeException;

class CategoryCatalogueException extends RuntimeException
{
    /**
     * @param  list<string>  $errors
     */
    public static function validationFailed(array $errors): self
    {
        return new self(
            'Category catalogue validation failed: '.implode('; ', array_slice($errors, 0, 20))
            .(count($errors) > 20 ? ' ('.(count($errors) - 20).' more)' : '')
        );
    }
}