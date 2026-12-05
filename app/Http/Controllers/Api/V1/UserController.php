<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Filters\V1\UserFilter;
use App\Http\Requests\Api\V1\ReplaceUserRequest;
use App\Http\Requests\Api\V1\StoreUserRequest;
use App\Http\Requests\Api\V1\UpdateUserRequest;
use App\Http\Resources\V1\UserResource;
use App\Models\User;
use Illuminate\Http\Response;

/**
 * User management for managers: list, create, show, replace, update and delete users.
 */
class UserController extends APIController
{
    public function index(UserFilter $filters)
    {
        if ($this->isAble('index', User::class)) {
            return UserResource::collection(User::filter($filters)->paginate());
        }

        return $this->notAuthorized('You are not authorized to view users.');
    }

    public function store(StoreUserRequest $request)
    {
        if ($this->isAble('store', User::class)) {
            return (new UserResource(
                User::create($request->mappedAttributes())
            ))
                ->response()
                ->setStatusCode(Response::HTTP_CREATED);
        }

        return $this->notAuthorized('You are not authorized to create that resource.');
    }

    public function show(User $user)
    {
        if ($this->include('vehicles')) {
            return new UserResource($user->load('vehicles'));
        }

        return new UserResource($user);
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        if ($this->isAble('update', $user)) {
            $user->update($request->mappedAttributes());

            return new UserResource($user);
        }

        return $this->notAuthorized('You are not authorized to update that resource.');
    }

    public function replace(ReplaceUserRequest $request, User $user)
    {
        if ($this->isAble('replace', $user)) {
            $user->update($request->mappedAttributes());

            return new UserResource($user);
        }

        return $this->notAuthorized('You are not authorized to replace that resource.');
    }

    public function destroy(User $user)
    {
        if ($this->isAble('delete', $user)) {
            $user->delete();

            return $this->ok('User successfully deleted');
        }

        return $this->notAuthorized('You are not authorized to delete that resource.');
    }
}