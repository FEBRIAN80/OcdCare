<?php

namespace App\Policies;

use App\Models\JournalEntry;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class JournalEntryPolicy
{
    public function view(User $user, JournalEntry $journalEntry)
    {
        return $user->id === $journalEntry->user_id
            ? Response::allow()
            : Response::deny('Anda tidak memiliki akses ke jurnal ini.');
    }

    public function update(User $user, JournalEntry $journalEntry)
    {
        return $user->id === $journalEntry->user_id
            ? Response::allow()
            : Response::deny('Anda tidak dapat mengubah jurnal ini.');
    }

    public function delete(User $user, JournalEntry $journalEntry)
    {
        return $user->id === $journalEntry->user_id
            ? Response::allow()
            : Response::deny('Anda tidak dapat menghapus jurnal ini.');
    }
}