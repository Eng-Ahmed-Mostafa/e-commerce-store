<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Thrown when an order asks for more units than are left in stock.
 */
class InsufficientStockException extends RuntimeException
{
}
