<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Models\Program;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::with('program')->orderBy('role')->orderBy('name')->get();
        $programs = Program::orderBy('name')->get();

        return view('admin.users.index', compact('users', 'programs'));
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $data = $request->validated();

        User::create([
            'name'       => $data['name'],
            'email'      => $data['email'],
            'password'   => Hash::make($data['password']),
            'role'       => $data['role'],
            'program_id' => $data['role'] === 'da' ? null : $data['program_id'],
        ]);

        return back()->with('success', 'Utilisateur créé avec succès.');
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();

        $payload = [
            'name'       => $data['name'],
            'email'      => $data['email'],
            'role'       => $data['role'],
            'program_id' => $data['role'] === 'da' ? null : $data['program_id'],
        ];

        // On ne met à jour le mot de passe que s'il est renseigné
        if (!empty($data['password'])) {
            $payload['password'] = Hash::make($data['password']);
        }

        $user->update($payload);

        return back()->with('success', 'Utilisateur mis à jour.');
    }

   public function destroy(User $user): RedirectResponse
{
    if ($user->id === auth()->id()) {
        return back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
    }

    $user->delete();
    return back()->with('success', 'Utilisateur supprimé avec succès.');
}
}