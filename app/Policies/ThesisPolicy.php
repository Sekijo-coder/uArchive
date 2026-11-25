<?php

namespace App\Policies;

use App\Enums\ThesisStatus;
use App\Models\Thesis;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ThesisPolicy
{
    /**
     * Anyone, including guests, may see an approved thesis's details. Pending and
     * rejected theses are visible only to the submitter and admins; everyone else
     * gets a 404 so their existence is not revealed.
     */
    public function view(?User $user, Thesis $thesis): Response
    {
        return $thesis->status === ThesisStatus::Approved || $this->isSubmitterOrAdmin($user, $thesis)
            ? Response::allow()
            : Response::denyAsNotFound();
    }

    /**
     * Logged-in users may read the full PDF of an approved thesis. Pending and
     * rejected PDFs are limited to the submitter and admins.
     */
    public function viewPdf(User $user, Thesis $thesis): Response
    {
        return $this->view($user, $thesis);
    }

    private function isSubmitterOrAdmin(?User $user, Thesis $thesis): bool
    {
        return $user !== null && ($user->isAdmin() || $user->id === $thesis->submitted_by);
    }
}
