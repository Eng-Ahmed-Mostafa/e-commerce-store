<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Thrown when a coupon cannot be redeemed any more at the moment the order is
 * placed (usage limit reached, already used by this customer, expired...).
 */
class CouponNotUsableException extends RuntimeException
{
}
