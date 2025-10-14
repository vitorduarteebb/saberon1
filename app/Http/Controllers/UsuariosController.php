<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UsuariosController extends Controller
{
    /**
     * Show users page
     */
    public function index(Request $request)
    {
        $search = $request->string('search', '')->toString();
        $filter = $request->string('filter', 'all')->toString();
        $sort = $request->string('sort', 'latest')->toString();

        $query = User::query();
        if ($search !== '') {
            $query->where(function($q) use ($search) {
                $q->where('name','like',"%{$search}%")
                  ->orWhere('email','like',"%{$search}%");
            });
        }
        if (in_array($filter, ['admin','aluno','revendedor'])) {
            $query->where('role', $filter);
        }
        $query->orderBy($sort === 'oldest' ? 'id' : 'id', $sort === 'oldest' ? 'asc' : 'desc');

        $users = $query->limit(100)->get();
        $totalUsers = User::count();

        return view('admin.usuarios', compact('users', 'totalUsers', 'search', 'filter', 'sort'));
    }

    /**
     * Show user profile
     */
    public function show(User $user)
    {
        $compras = [
            [
                'id' => '55539256',
                'name' => 'Combo Top - Saber On',
                'valid_until' => '12 de Setembro às 08'
            ]
        ];

        return view('admin.usuario-profile', compact('user', 'compras'));
    }

    /**
     * Create new user
     */
    public function create()
    {
        return view('admin.usuario-create');
    }

    /**
     * Store new user
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'nullable|string|min:6',
            'role' => 'required|in:admin,aluno,revendedor',
            'phone' => 'nullable|string|max:20',
        ]);

        $password = $request->password ?: bin2hex(random_bytes(8));

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($password),
            'role' => $request->role,
            'phone' => $request->phone,
        ]);

        $message = $request->password 
            ? 'Usuário criado com sucesso!' 
            : 'Usuário criado com sucesso! Senha gerada automaticamente.';

        return redirect()->route('usuarios.index')->with('success', $message);
    }
}
