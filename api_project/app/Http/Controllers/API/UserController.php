<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // Admin only: list all non-admin users
    public function index(Request $request)
    {
        $auth = $request->user();
        if (! $auth || ($auth->role ?? 'user') !== 'admin') {
            return response()->json(['message' => 'Forbidden. Admins only.'], 403);
        }

        return response()->json(User::where('role', '!=', 'admin')->get());
    }

    // Show a user: admin or self
    public function show(Request $request, $id)
    {
        $auth = $request->user();
        if (! $auth) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        if (($auth->role ?? 'user') !== 'admin' && $auth->id != $id) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $user = User::findOrFail($id);
        return response()->json($user);
    }

    // Update: admin can update anyone; users can update themselves (cannot change role)
    public function update(Request $request, $id)
    {
        $auth = $request->user();
        if (! $auth) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $user = User::findOrFail($id);

        if (($auth->role ?? 'user') !== 'admin' && $auth->id != $user->id) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $data = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,'.$user->id,
            'role' => 'sometimes|string|in:user,admin',
        ]);

        if (($auth->role ?? 'user') !== 'admin') {
            unset($data['role']);
        }

        $user->update($data);

        return response()->json($user);
    }

    // Delete user: admin only
    public function destroy(Request $request, $id)
    {
        $auth = $request->user();
        if (! $auth || ($auth->role ?? 'user') !== 'admin') {
            return response()->json(['message' => 'Forbidden. Admins only.'], 403);
        }

        $user = User::findOrFail($id);
        $user->delete();
        return response()->json(null, 204);
    }
}
