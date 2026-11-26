<?php

namespace App\Policies;

use App\Models\ShipmentException;
use App\Models\User;

class ShipmentExceptionPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        if ($user->isAdmin()) {
            return true;
        }
        return null;
    }

    public function view(User $user, ShipmentException $exception): bool
    {
        if ($user->isOperator()) {
            return true;
        }
        return $exception->shipment->customer_id === $user->id;
    }

    public function update(User $user, ShipmentException $exception): bool
    {
        return $user->canManageShipments();
    }
}

