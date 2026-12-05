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
 *
 * @group Users
 *
 * APIs for managing user accounts.
 */
class UserController extends APIController
{
    /**
     * Display a listing of users.
     *
     * @authenticated
     * @queryParam filter[name] string Filter users by name. Example: Juan
     * @queryParam filter[email] string Filter users by email. Example: juan@example.com
     *
     * @response 200 scenario="Success"
     * @response 403 scenario="Forbidden"
     */
    public function index(UserFilter $filters)
    {
        if ($this->isAble('index', User::class)) {
            return UserResource::collection(User::filter($filters)->paginate());
        }

        return $this->notAuthorized('You are not authorized to view users.');
    }

    /**
     * Create a new user.
     *
     * @authenticated
     * @bodyParam name string required The user's name. Example: Juan Dela Cruz
     * @bodyParam email string required The user's email. Example: juan@example.com
     * @bodyParam password string required The user's password. Example: password123
     *
     * @response 201 scenario="Created"
     * @response 403 scenario="Forbidden"
     * @response 422 scenario="Validation error"
     */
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

    /**
     * Display the specified user.
     *
     * @authenticated
     * @urlParam user integer required The ID of the user. Example: 1
     * @queryParam include string Include related resources. Example: vehicles
     *
     * @response 200 scenario="Success"
     * @response 404 scenario="User not found"
     */
    public function show(User $user)
    {
        if ($this->include('vehicles')) {
            return new UserResource($user->load('vehicles'));
        }

        return new UserResource($user);
    }

    /**
     * Update the specified user.
     *
     * @authenticated
     * @urlParam user integer required The ID of the user. Example: 1
     * @bodyParam name string The user's name. Example: Juan Dela Cruz
     * @bodyParam email string The user's email. Example: juan@example.com
     * @bodyParam password string The user's password. Example: newpassword123
     *
     * @response 200 scenario="Updated"
     * @response 403 scenario="Forbidden"
     * @response 422 scenario="Validation error"
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        if ($this->isAble('update', $user)) {
            $user->update($request->mappedAttributes());

            return new UserResource($user);
        }

        return $this->notAuthorized('You are not authorized to update that resource.');
    }

    /**
     * Replace the specified user.
     *
     * @authenticated
     * @urlParam user integer required The ID of the user. Example: 1
     * @bodyParam name string required The user's name. Example: Juan Dela Cruz
     * @bodyParam email string required The user's email. Example: juan@example.com
     * @bodyParam password string required The user's password. Example: password123
     *
     * @response 200 scenario="Replaced"
     * @response 403 scenario="Forbidden"
     * @response 422 scenario="Validation error"
     */
    public function replace(ReplaceUserRequest $request, User $user)
    {
        if ($this->isAble('replace', $user)) {
            $user->update($request->mappedAttributes());

            return new UserResource($user);
        }

        return $this->notAuthorized('You are not authorized to replace that resource.');
    }

    /**
     * Delete the specified user.
     *
     * @authenticated
     * @urlParam user integer required The ID of the user. Example: 1
     *
     * @response 200 scenario="Deleted" {"message":"User successfully deleted","status":200}
     * @response 403 scenario="Forbidden"
     * @response 404 scenario="User not found"
     */
    public function destroy(User $user)
    {
        if ($this->isAble('delete', $user)) {
            $user->delete();

            return $this->ok('User successfully deleted');
        }

        return $this->notAuthorized('You are not authorized to delete that resource.');
    }
}