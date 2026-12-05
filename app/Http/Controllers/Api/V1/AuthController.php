<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\LoginUserRequest;
use App\Http\Requests\Api\RegisterUserRequest;
use App\Models\User;
use App\Traits\ApiResponses;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

/**
 * Handles user authentication.
 *
 * @group Authentication
 *
 * APIs for registering, logging in, and managing authentication tokens.
 */
class AuthController extends Controller
{
    // Gives this controller the ok(), success() and error() response helpers
    use ApiResponses;

    /**
     * Register a new user.
     *
     * @bodyParam name string required The user's name. Example: Juan Dela Cruz
     * @bodyParam email string required The user's email address. Example: juan@example.com
     * @bodyParam password string required The user's password. Example: password123
     *
     * @response 200 scenario="Registered successfully" {"data":{"access_token":"your-token","token_type":"bearer","expires_in":3600},"message":"Registered successfully","status":200}
     * @response 422 scenario="Validation error"
     */
    public function register(RegisterUserRequest $request)
    {
        // Create the user. The password is hashed (bcrypt) before it is stored.
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Generate a JWT for the new user using the "api" guard
        $token = Auth::guard('api')->login($user);

        return $this->ok('Registered successfully', $this->formatToken($token));
    }

    /**
     * Log in an existing user.
     *
     * @bodyParam email string required The user's email address. Example: juan@example.com
     * @bodyParam password string required The user's password. Example: password123
     *
     * @response 200 scenario="Login successful" {"data":{"access_token":"your-token","token_type":"bearer","expires_in":3600},"message":"Login successful","status":200}
     * @response 401 scenario="Invalid credentials" {"message":"Invalid credentials","status":401}
     * @response 422 scenario="Validation error"
     */
    public function login(LoginUserRequest $request)
    {
        $credentials = $request->only('email', 'password');

        // attempt() returns false when the email or password is wrong
        if (!$token = Auth::guard('api')->attempt($credentials)) {
            return $this->error('Invalid credentials', 401);
        }

        return $this->ok('Login successful', $this->formatToken($token));
    }

    /**
     * Retrieve the authenticated user.
     *
     * @authenticated
     *
     * @response 200 scenario="User retrieved"
     * @response 401 scenario="Unauthenticated"
     */
    public function me()
    {
        return $this->ok('User retrieved', Auth::guard('api')->user());
    }

    /**
     * This maps the raw token string to access_token, defines its authentication
     * standard as a bearer token, and dynamically calculates its lifespan (expires_in)
     * by fetching the API's configured Time-To-Live (TTL) and multiplying it
     * by 60 to convert it into seconds. This structured format complies with standard
     * OAuth 2.0 specifications, allowing frontend applications or mobile clients to
     * easily read the token, know how to attach it to future API request headers, and
     * track exactly when it will expire.
     */
    protected function formatToken(string $token): array
    {
        return [
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => Auth::guard('api')->factory()->getTTL() * 60,
        ];
    }

    /**
     * Refresh the current authentication token.
     *
     * @authenticated
     *
     * @response 200 scenario="Token refreshed"
     * @response 401 scenario="Unauthenticated"
     */
    public function refresh()
    {
        return $this->ok('Token refreshed', $this->formatToken(Auth::guard('api')->refresh()));
    }

    /**
     * Log out the authenticated user.
     *
     * @authenticated
     *
     * @response 200 scenario="Successfully logged out" {"data":null,"message":"Successfully logged out","status":200}
     * @response 401 scenario="Unauthenticated"
     */
    public function logout()
    {
        Auth::guard('api')->logout();

        return $this->ok('Successfully logged out', null);
    }
}