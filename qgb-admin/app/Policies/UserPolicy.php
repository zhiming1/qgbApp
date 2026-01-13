<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    // public function viewAny(User $user): bool
    // {
    //     // 只有 is_super_admin 的用户能在 superadmin 面板看到用户列表
    //     return $user->is_super_admin === true;
    // }

    // public function createAny(User $user): bool
    // {
    //     return $user->is_super_admin === true;
    // }

    // public function editAny(User $user): bool
    // {
    //     return $user->is_super_admin === true;
    // }

    // public function deleteAny(User $user): bool
    // {
    //     return $user->is_super_admin === true;
    // }
}
