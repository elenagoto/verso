<?php

namespace App\Policies;

use App\Enums\ArticleStatus;
use App\Models\Article;
use App\Models\User;

class ArticlePolicy
{
    /**
     * Determine whether the user can view the model.
     */
    public function view(?User $user, Article $article): bool
    {
        if ($article->status === ArticleStatus::Published) {
            return true;
        }

        return $user !== null && $this->ownsOrAdmin($user, $article);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Article $article): bool
    {
        return $this->ownsOrAdmin($user, $article);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Article $article): bool
    {
        return $this->ownsOrAdmin($user, $article);
    }

    /**
     * Determines whether the user is the owner of the article or an admin.
     */
    private function ownsOrAdmin(User $user, Article $article): bool
    {
        return $user->isAdmin() || $article->user()->is($user);
    }
}
