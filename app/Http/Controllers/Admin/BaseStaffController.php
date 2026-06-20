<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;

abstract class BaseStaffController extends Controller
{
    /** Role géré par ce contrôleur (equipe | livreur). */
    protected string $role;

    /** Préfixe des routes/vues (ex: admin.equipe). */
    protected string $routePrefix;

    /** Libellé humain (ex: Membre d'équipe). */
    protected string $label;

    public function index()
    {
        $members = User::where('role', $this->role)->latest()->paginate(15);

        return view('admin.staff.index', [
            'members' => $members,
            'routePrefix' => $this->routePrefix,
            'label' => $this->label,
            'role' => $this->role,
        ]);
    }

    public function create()
    {
        return view('admin.staff.create', [
            'routePrefix' => $this->routePrefix,
            'label' => $this->label,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'confirmed', Password::min(6)],
        ]);

        $data['role'] = $this->role;
        $data['is_active'] = true;

        User::create($data);

        return redirect()
            ->route($this->routePrefix . '.index')
            ->with('success', $this->label . ' créé avec succès.');
    }

    public function edit(User $user)
    {
        $this->guard($user);

        return view('admin.staff.edit', [
            'member' => $user,
            'routePrefix' => $this->routePrefix,
            'label' => $this->label,
        ]);
    }

    public function update(Request $request, User $user)
    {
        $this->guard($user);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email,' . $user->id],
            'phone' => ['nullable', 'string', 'max:30'],
            'is_active' => ['nullable', 'boolean'],
            'password' => ['nullable', 'confirmed', Password::min(6)],
        ]);

        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->phone = $data['phone'] ?? null;
        $user->is_active = $request->boolean('is_active');
        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }
        $user->save();

        return redirect()
            ->route($this->routePrefix . '.index')
            ->with('success', $this->label . ' mis à jour.');
    }

    public function destroy(User $user)
    {
        $this->guard($user);
        $user->delete();

        return redirect()
            ->route($this->routePrefix . '.index')
            ->with('success', $this->label . ' supprimé.');
    }

    protected function guard(User $user): void
    {
        abort_unless($user->role === $this->role, 404);
    }
}
