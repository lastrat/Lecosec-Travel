<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Gestion des comptes (réservée aux administrateurs) : managers avec des permissions choisies,
 * ou administrateurs. Le propriétaire (super_admin) ne peut être ni modifié ni supprimé ici.
 */
class UserController extends Controller
{
    public function index(): View
    {
        $order = "CASE role WHEN 'super_admin' THEN 0 WHEN 'admin' THEN 1 ELSE 2 END";

        return view('admin.users.index', [
            'users' => Admin::orderByRaw($order)->orderBy('name')->get(),
            'me' => Auth::guard('admin')->user(),
        ]);
    }

    public function create(): View
    {
        return view('admin.users.form', ['user' => new Admin(['role' => 'manager', 'active' => true, 'permissions' => []])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request, null);

        $user = Admin::create([
            'name' => $data['name'],
            'email' => mb_strtolower($data['email']),
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
            'permissions' => $data['role'] === 'manager' ? $data['permissions'] : null,
            'active' => $request->boolean('active'),
        ]);

        return redirect()->route('admin.users')->with('success', "Compte de {$user->name} créé. Communiquez-lui son e-mail et son mot de passe ; il pourra le changer dans « Mon compte ».");
    }

    public function edit(Admin $user): View|RedirectResponse
    {
        if ($redirect = $this->protect($user)) {
            return $redirect;
        }

        return view('admin.users.form', ['user' => $user]);
    }

    public function update(Request $request, Admin $user): RedirectResponse
    {
        if ($redirect = $this->protect($user)) {
            return $redirect;
        }

        $data = $this->validated($request, $user);

        $user->fill([
            'name' => $data['name'],
            'email' => mb_strtolower($data['email']),
            'role' => $data['role'],
            'permissions' => $data['role'] === 'manager' ? $data['permissions'] : null,
            'active' => $request->boolean('active'),
        ]);
        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }
        $user->save();

        return redirect()->route('admin.users')->with('success', "Compte de {$user->name} mis à jour.");
    }

    public function toggle(Admin $user): RedirectResponse
    {
        if ($redirect = $this->protect($user)) {
            return $redirect;
        }

        $user->update(['active' => !$user->active]);

        return back()->with('success', $user->active ? "Compte de {$user->name} réactivé." : "Compte de {$user->name} désactivé : il ne peut plus se connecter.");
    }

    public function destroy(Admin $user): RedirectResponse
    {
        if ($redirect = $this->protect($user)) {
            return $redirect;
        }

        $name = $user->name;
        $user->delete();

        return redirect()->route('admin.users')->with('success', "Compte de {$name} supprimé.");
    }

    /** Son propre compte et le propriétaire ne se gèrent pas depuis cette rubrique. */
    private function protect(Admin $user): ?RedirectResponse
    {
        if ($user->is(Auth::guard('admin')->user())) {
            return redirect()->route('admin.account')->with('success', 'Votre propre compte se modifie ici.');
        }
        if ($user->isSuperAdmin()) {
            return redirect()->route('admin.users')->withErrors(['user' => 'Le compte propriétaire ne peut pas être modifié depuis cette page.']);
        }

        return null;
    }

    private function validated(Request $request, ?Admin $user): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', Rule::unique('admins', 'email')->ignore($user?->id)],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(['admin', 'manager'])],
            'permissions' => ['array'],
            'permissions.*' => [Rule::in(Admin::permissionKeys())],
        ], [
            'name.required' => 'Indiquez le nom de la personne.',
            'email.required' => 'Indiquez l’adresse e-mail de connexion.',
            'email.unique' => 'Cette adresse e-mail est déjà utilisée par un autre compte.',
            'password.required' => 'Choisissez un mot de passe provisoire.',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
            'password.confirmed' => 'Les deux mots de passe ne correspondent pas.',
        ]);

        // Ordre stable et sans doublon.
        $data['permissions'] = array_values(array_intersect(Admin::permissionKeys(), $data['permissions'] ?? []));

        return $data;
    }
}
