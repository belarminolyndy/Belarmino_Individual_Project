<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\V1\UserResource;
use App\Http\Filters\V1\AuthorFilter;
use App\Models\User;

/**
 * Read-only view of the users who have written vehicles (the "authors").
 */
class AuthorsController extends APIController
{
    /**
     * GET /api/v1/authors
     * Lists only users who own at least one vehicle, 15 per page.
     */
    public function index(AuthorFilter $filters)
    {
        // ?include=vehicles: eager load the author's vehicles
        if ($this->include('vehicles')) {
            return UserResource::collection(
                User::has('vehicles')
                    ->with('vehicles')
                    ->filter($filters)
                    ->paginate()
            );
        }

        return UserResource::collection(
            User::has('vehicles')
                ->filter($filters)
                ->paginate()
        );
    }

    /**
     * GET /api/v1/authors/{author}
     * Returns one author.
     */
    public function show(User $author)
    {
        // ?include=vehicles: load this author's vehicles
        if ($this->include('vehicles')) {
            return new UserResource($author->load('vehicles'));
        }

        return new UserResource($author);
    }
}