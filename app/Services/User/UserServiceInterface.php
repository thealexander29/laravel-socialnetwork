<?php

namespace App\Services\User;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

interface UserServiceInterface
{
    public static function getUsersWithoutAuthUser(): Collection;
    public static function toggleFollowing(User $user): array;
    public static function getUserStat(array $data): array;
}
