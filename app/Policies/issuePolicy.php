<?php
namespace App\Policies;

use App\Models\Issue;
use App\Models\User;

class IssuePolicy
{
    public function update(User $user, Issue $issue)
    {
        return $issue->project->user_id === $user->id
            || $issue->users->contains($user->id);
    }

    public function delete(User $user, Issue $issue)
    {
        return $this->update($user, $issue);
    }
}