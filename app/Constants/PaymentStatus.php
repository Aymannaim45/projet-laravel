<?php

namespace App\Constants;

class PaymentStatus
{
    const PAID = 'PAYÉ';
    const PENDING = 'EN ATTENTE';
    const COMPLETED = 'COMPLÉTÉ';
    const CANCELLED = 'ANNULÉ';
    const REFUNDED = 'REMBOURSÉ';

    public static function getAll(): array
    {
        return [
            self::PAID,
            self::PENDING,
            self::COMPLETED,
            self::CANCELLED,
            self::REFUNDED,
        ];
    }

    public static function getBadgeClass(string $status): string
    {
        return match($status) {
            self::PAID, self::COMPLETED => 'admin-badge admin-badge-success',
            self::PENDING => 'admin-badge admin-badge-warning',
            self::CANCELLED, self::REFUNDED => 'admin-badge admin-badge-danger',
            default => 'admin-badge admin-badge-secondary',
        };
    }
}
