<?php

namespace App\Enums;

/**
 * Class OrderStatus
 *
 * @method static string all()
 * @method static string|null nameFor($value)
 * @method static array toArray()
 * @method static array forApi()
 * @method static string slug(string $value)
 */
class OrderStatus extends Base
{
    const NEW = 'new';
    const PAID = 'paid';
    const IN_PROGRESS = 'in_progress';
    const ACCEPTED = 'accepted';

    const DELIVERED = 'delivered';
    const CANCELLED = 'cancelled';
    const PAYMENT_FAILED = 'payment_failed';
    const REPORTED = 'reported'; // New status for reported orders

    public static function getLabel($status)
    {
        $validStatuses = [
            self::NEW,
            self::PAID,
            self::IN_PROGRESS,
            self::DELIVERED,
            self::ACCEPTED,
            self::REPORTED, // Include the new reported status
            self::CANCELLED,
            self::PAYMENT_FAILED
        ];
        return in_array($status, $validStatuses) ? $status : 'unknown';
    }
}

