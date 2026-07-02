<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true; // Both Admin and User can view their respective lists (Controller handles filtering)
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Order $order): bool
    {
        return $user->hasRole('Admin') || $user->id === $order->user_id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasRole('User'); // Only Users can create orders
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Order $order): bool
    {
        // Admin can update status/result, User can update brief (if pending) or revision notes
        return $user->hasRole('Admin') || $user->id === $order->user_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Order $order): bool
    {
        return $user->hasRole('Admin'); // Only Admin can delete orders
    }

    /**
     * Custom: Determine if user can download brief or result.
     */
    public function download(User $user, Order $order): bool
    {
        return $user->hasRole('Admin') || $user->id === $order->user_id;
    }
}
