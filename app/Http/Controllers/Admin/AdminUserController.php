<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search');
        $role = $request->query('role');
        $goal = $request->query('goal');

        $query = User::withCount(['mealLogs', 'mealPlans'])->latest();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%');
            });
        }

        if ($role && in_array($role, ['admin', 'user'], true)) {
            $query->where('role', $role);
        }

        if ($goal && in_array($goal, ['cutting', 'maintenance', 'bulking'], true)) {
            $query->where('goal', $goal);
        }

        $users = $query->paginate(12)->withQueryString();

        return view('admin.users.index', compact('users', 'search', 'role', 'goal'));
    }

    public function create(): View
    {
        return view('admin.users.form', [
            'managedUser' => new User(),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', 'in:admin,user'],
            'goal' => ['required', 'in:cutting,maintenance,bulking'],
            'daily_calorie_target' => ['required', 'integer', 'min:1000', 'max:6000'],
            'daily_protein_target' => ['required', 'integer', 'min:30', 'max:400'],
            'daily_carbs_target' => ['required', 'integer', 'min:30', 'max:800'],
            'daily_fat_target' => ['required', 'integer', 'min:20', 'max:250'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'goal' => $validated['goal'],
            'daily_calorie_target' => $validated['daily_calorie_target'],
            'daily_protein_target' => $validated['daily_protein_target'],
            'daily_carbs_target' => $validated['daily_carbs_target'],
            'daily_fat_target' => $validated['daily_fat_target'],
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'Pengguna "'.$validated['name'].'" berhasil dibuat.');
    }

    public function edit(User $user): View
    {
        return view('admin.users.form', [
            'managedUser' => $user,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8'],
            'role' => ['required', 'in:admin,user'],
            'goal' => ['required', 'in:cutting,maintenance,bulking'],
            'daily_calorie_target' => ['required', 'integer', 'min:1000', 'max:6000'],
            'daily_protein_target' => ['required', 'integer', 'min:30', 'max:400'],
            'daily_carbs_target' => ['required', 'integer', 'min:30', 'max:800'],
            'daily_fat_target' => ['required', 'integer', 'min:20', 'max:250'],
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'goal' => $validated['goal'],
            'daily_calorie_target' => $validated['daily_calorie_target'],
            'daily_protein_target' => $validated['daily_protein_target'],
            'daily_carbs_target' => $validated['daily_carbs_target'],
            'daily_fat_target' => $validated['daily_fat_target'],
        ];

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')
            ->with('success', 'Data pengguna "'.$user->name.'" berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $name = $user->name;
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Pengguna "'.$name.'" berhasil dihapus.');
    }
}
