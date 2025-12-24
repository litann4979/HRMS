<?php

namespace App\Observers;

use App\Models\LeaveBalance;
use App\Models\User;

class UserObserver
{
    /**
     * Handle the User "created" event.
     */
    public function created(User $user): void
{
    $defaultBalance = 0;

    if ($user->role === 'employee') {
        $defaultBalance = 10;
    } elseif ($user->role === 'intern') {
        $defaultBalance = 5;
    }

    LeaveBalance::create([
        'user_id' => $user->id,
        'balance' => $defaultBalance
    ]);
}
    /**
     * Handle the User "updated" event.
     */
    public function updated(User $user): void
    {
        //
    }

    /**
     * Handle the User "deleted" event.
     */
    public function deleted(User $user): void
    {
        //
    }

    /**
     * Handle the User "restored" event.
     */
    public function restored(User $user): void
    {
        //
    }

    /**
     * Handle the User "force deleted" event.
     */
    public function forceDeleted(User $user): void
    {
        //
    }
}
