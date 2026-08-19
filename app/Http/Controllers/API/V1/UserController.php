<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

/**
 * @group Users
 *
 * APIs for managing users
 */
class UserController extends Controller
{
    /**
     * Get All Users
     *
     * This API returns a list of all users.
     *
     * @authenticated
     *
     * @response 200 [
     *      {
     *          "name": "John Doe",
     *          "email": "john@example.com",
     *          "pass": "$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi",
     *          "products": []
     *      },
     *      {
     *          "name": "Jane Doe",
     *          "email": "jane@example.com",
     *          "pass": "$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi",
     *          "products": []
     *      }
     *  ]
     */
    public function index(): JsonResponse
    {
        try {
            $users = UserResource::collection(User::with('products')->paginate(10));
            return response()->json($users, 200);
        } catch (Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Create User
     *
     * This API creates a new user.
     *
     * @authenticated
     *
     * @throws \Throwable
     *
     * @bodyParam password_confirmation string required The confirmation of the password
     *
     * @response 201 {
     *      "name": "John Doe",
     *      "email": "john@example.com",
     *      "pass": "$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi",
     *      "products": []
     *  }
     */
    public function store(UserRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $user = User::create($request->validated());
            DB::commit();
            return response()->json(new UserResource($user), 201);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => $e->getMessage(),
            ], 500);
        }

    }

    /**
     * Get Single User
     *
     * This API returns a specific user by ID.
     *
     * @authenticated
     *
     * @response 200 {
     *      "name": "John Doe",
     *      "email": "john@example.com",
     *      "pass": "$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi",
     *      "products": [
     *          {
     *              "id": 1,
     *              "productName": "Banana",
     *              "productPrice": "$12",
     *              "discountedPrice": "$10.8",
     *              "discount": "$1.2"
     *          }
     *      ]
     *  }
     */
    public function show(User $user): JsonResponse
    {
        try {
            $user = new UserResource($user);
            return response()->json($user, 200);
        } catch (Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update User
     *
     * This API updates an existing user by ID.
     *
     * @authenticated
     *
     * @bodyParam password_confirmation string required The confirmation of the password
     *
     * @response 200 {
     *      "name": "John Doe Updated",
     *      "email": "john_updated@example.com",
     *      "pass": "$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi",
     *      "products": []
     *  }
     *
     * @throws \Throwable
     */
    public function update(UserRequest $request, User $user): JsonResponse
    {
        Gate::authorize('update', $user);

        DB::beginTransaction();
        try {
            $user->update($request->validated());
            DB::commit();
            return response()->json(new UserResource($user), 200);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete User
     *
     * This API deletes a specific user by ID.
     *
     * @authenticated
     *
     * @response 204 {}
     *
     * @throws \Throwable
     */
    public function destroy(User $user): Response|JsonResponse
    {
        Gate::authorize('delete', $user);

        DB::beginTransaction();
        try {
            $user->delete();
            DB::commit();
            return response()->noContent();
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
