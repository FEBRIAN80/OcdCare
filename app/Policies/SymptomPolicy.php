<?php

namespace App\Policies;

use App\Models\Symptom;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class SymptomPolicy
{
    public function view(User $user, Symptom $symptom)
    {
        return $user->id === $symptom->user_id
            ? Response::allow()
            : Response::deny('Anda tidak memiliki akses ke catatan gejala ini.');
    }

    public function update(User $user, Symptom $symptom)
    {
        return $user->id === $symptom->user_id
            ? Response::allow()
            : Response::deny('Anda tidak dapat mengubah catatan gejala ini.');
    }

    public function delete(User $user, Symptom $symptom)
    {
        return $user->id === $symptom->user_id
            ? Response::allow()
            : Response::deny('Anda tidak dapat menghapus catatan gejala ini.');
    }
}