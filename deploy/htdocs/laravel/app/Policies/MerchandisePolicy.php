<?php

namespace App\Policies;

use App\Models\Merchandise;
use App\Models\User;

class MerchandisePolicy
{
    public function update(User $user, Merchandise $merch): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Merchandise $merch): bool
    {
        return $user->isAdmin();
    }
}
