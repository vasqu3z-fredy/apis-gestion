<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    // GET /api/users
    public function index(Request $request)
    {
        // Paginado + filtros simples
        $users = User::query()
            ->when($request->search, fn($q) =>
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%")
            )
            ->orderBy('id', 'desc')
            ->paginate($request->get('per_page', 10));

        return response()->json($users);
    }

    // GET /api/users/{id}
    public function show(User $user)
    {
        return response()->json($user);
    }

    // POST /api/users
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:120',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role'     => 'nullable|string|max:50',
        ]);

        $data['password'] = Hash::make($data['password']);

        $user = User::create($data);
        return response()->json($user, 201);
    }

    // PUT/PATCH /api/users/{id}
    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'     => 'sometimes|string|max:120',
            'email'    => ['sometimes','email', Rule::unique('users','email')->ignore($user->id)],
            'password' => 'sometimes|string|min:6',
            'role'     => 'sometimes|string|max:50',
        ]);

        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        $user->update($data);
        return response()->json($user);
    }

    // DELETE /api/users/{id}
    public function destroy(User $user)
    {
        $user->delete();
        return response()->json(['message' => 'Usuario eliminado']);
    }

    // ESTADÍSTICAS: por día, semana y mes
    // GET /api/users/stats?period=day|week|month
    public function stats(Request $request)
    {
        $period = $request->get('period','day');

        switch ($period) {
            case 'week':
                // YEARWEEK agrupa por semana (ISO semana puede variar por SQL_mode)
                $data = User::selectRaw('YEARWEEK(created_at, 1) as bucket, COUNT(*) as total')
                    ->groupBy('bucket')
                    ->orderBy('bucket', 'desc')
                    ->limit(12)
                    ->get();
                break;
            case 'month':
                $data = User::selectRaw("DATE_FORMAT(created_at, '%Y-%m') as bucket, COUNT(*) as total")
                    ->groupBy('bucket')
                    ->orderBy('bucket', 'desc')
                    ->limit(12)
                    ->get();
                break;
            case 'day':
            default:
                $data = User::selectRaw('DATE(created_at) as bucket, COUNT(*) as total')
                    ->groupBy('bucket')
                    ->orderBy('bucket', 'desc')
                    ->limit(30)
                    ->get();
                break;
        }

        return response()->json([
            'period' => $period,
            'series' => $data,
        ]);
    }
}
