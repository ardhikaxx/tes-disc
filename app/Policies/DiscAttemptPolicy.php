<?php

namespace App\Policies;

use App\Models\DiscAttempt;
use App\Models\User;

class DiscAttemptPolicy
{
    public function participate(?User $user, DiscAttempt $attempt): bool
    {
        return $this->ownsSessionToken($attempt);
    }

    public function viewResult(?User $user, DiscAttempt $attempt): bool
    {
        if ($user?->isAdmin()) {
            return true;
        }

        return $this->ownsSessionToken($attempt);
    }

    public function viewAdmin(User $user): bool
    {
        return $user->isAdmin();
    }

    private function ownsSessionToken(DiscAttempt $attempt): bool
    {
        $tokens = request()->session()->get('disc_attempt_tokens', []);

        if (! is_array($tokens)) {
            return false;
        }

        return in_array($attempt->attempt_token, $tokens, true);
    }
}
