<?php

namespace App\Policies;

use App\Models\Habit;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Auth\Access\Response;

class HabitPolicy
{
    use HandlesAuthorization;
    
    // user dapat melihat habit jika dia adalah pemiliknya
    public function view(User $user, Habit $habit): bool
    {
        return $user->id === $habit->user_id;
    }

    // user dapat update habit jika dia adalah pemiliknya
    public function update(User $user, Habit $habit): bool
    {
        return $user->id === $habit->user_id;
    }
    
    // user dapat delete habit jika dia adalah pemiliknya
    public function delete(User $user, Habit $habit): bool
    {
        return $user->id === $habit->user_id;
    }
}