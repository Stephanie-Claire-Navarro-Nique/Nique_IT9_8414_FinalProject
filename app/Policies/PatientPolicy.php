<?php
namespace App\Policies;

use App\Models\Patient;
use App\Models\User;

class PatientPolicy {
    public function delete(User $user, Patient $patient): bool {
        return $user->isAdmin();
    }
}