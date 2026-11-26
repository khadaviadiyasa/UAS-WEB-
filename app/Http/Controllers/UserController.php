<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function __construct(
        protected AuditLogService $auditLogService
    ) {}

    public function index()
    {
        $users = User::withCount('shipments')->orderBy('role')->orderBy('name')->paginate(15);
        return view('users.index', compact('users'));
    }

    public function store(StoreUserRequest $request)
    {
        $validated = $request->validated();
        $validated['password'] = Hash::make($validated['password']);

        $user = User::create($validated);

        $this->auditLogService->log(
            'CREATE_USER',
            'User',
            $user->id,
            null,
            $user->only(['id', 'name', 'email', 'role', 'company_name']),
            Auth::user()
        );

        return back()->with('success', "Pengguna '{$user->name}' berhasil ditambahkan.");
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $oldValues = $user->only(['name', 'email', 'role', 'phone', 'company_name']);
        $validated = $request->validated();

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        $this->auditLogService->log(
            'UPDATE_USER',
            'User',
            $user->id,
            $oldValues,
            $user->only(['name', 'email', 'role', 'phone', 'company_name']),
            Auth::user()
        );

        return back()->with('success', "Data pengguna '{$user->name}' berhasil diperbarui.");
    }

    public function destroy(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        if ($user->shipments()->exists()) {
            return back()->with('error', "Pengguna '{$user->name}' memiliki data pengiriman aktif dan tidak dapat dihapus.");
        }

        $oldValues = $user->only(['id', 'name', 'email', 'role']);
        $name = $user->name;
        $userId = $user->id;
        $user->delete();

        $this->auditLogService->log(
            'DELETE_USER',
            'User',
            $userId,
            $oldValues,
            null,
            Auth::user()
        );

        return back()->with('success', "Pengguna '{$name}' berhasil dihapus.");
    }
}
