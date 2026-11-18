<?php

namespace App\Modules\Document\Policies;

use App\Models\User;
use App\Modules\Document\Models\Document;
use Illuminate\Auth\Access\HandlesAuthorization;

class DocumentPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any documents.
     */
    public function viewAny(?User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the document.
     */
    public function view(?User $user, ?Document $document = null): bool
    {
        return true;
    }

    /**
     * Determine whether the user can create documents.
     */
    public function create(?User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the document.
     */
    public function update(?User $user, ?Document $document = null): bool
    {
        return true;
    }

    /**
     * Determine whether the user can download original copy.
     */
    public function downloadOriginal(?User $user, ?Document $document = null): bool
    {
        return true;
    }

    /**
     * Determine whether the user can delete the document.
     */
    public function delete(?User $user, ?Document $document = null): bool
    {
        return false; // Soft archive only through QMR/DCC
    }
}
