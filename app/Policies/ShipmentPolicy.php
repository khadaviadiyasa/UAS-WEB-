<?php

namespace App\Policies;

use App\Models\Shipment;
use App\Models\User;

class ShipmentPolicy
{
    /**
     * Admin can perform any action.
     */
    public function before(User $user, string $ability): ?bool
    {
        if ($user->isAdmin()) {
            return true;
        }
        return null;
    }

    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Shipment $shipment): bool
    {
        if ($user->isOperator()) {
            return true;
        }

        return $shipment->customer_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->canManageShipments();
    }

    public function update(User $user, Shipment $shipment): bool
    {
        return $user->canManageShipments();
    }

    public function delete(User $user, Shipment $shipment): bool
    {
        return $user->isAdmin();
    }

    public function addTracking(User $user, Shipment $shipment): bool
    {
        return $user->canManageShipments();
    }

    public function addException(User $user, Shipment $shipment): bool
    {
        return $user->canManageShipments();
    }
}

