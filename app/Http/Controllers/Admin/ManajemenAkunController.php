<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ManajemenAkunController extends Controller
{
    public function index(Request $request): View
{
    $search = $request->get('search');
    $role = $request->get('role');
    $status = $request->get('status');

    $users = User::query()
        ->when($search, function ($query) use ($search) {
            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('nik', 'like', "%{$search}%")
                    ->orWhere('nip', 'like', "%{$search}%")
                    ->orWhere('no_telp', 'like', "%{$search}%");
            });
        })
        ->when($role, function ($query) use ($role) {
            $query->where('role', $role);
        })
        ->when($status, function ($query) use ($status) {
            $query->where('status', $status);
        })
        ->latest()
        ->paginate(10);

    $users->appends($request->query());

    return view('admin.manajemen-akun.index', compact(
        'users',
        'search',
        'role',
        'status'
    ));
}

    public function create(): View
    {
        return view('admin.manajemen-akun.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateData($request);

        User::create([
            'nik' => $validated['role'] === 'user' ? $validated['nik'] : null,
            'name' => $validated['name'],
            'alamat' => $validated['role'] === 'user' ? $validated['alamat'] : null,
            'jenis_kelamin' => $validated['role'] === 'user' ? $validated['jenis_kelamin'] : null,
            'jabatan' => $validated['role'] === 'admin' ? $validated['jabatan'] : null,
            'nip' => $validated['role'] === 'admin' ? $validated['nip'] : null,
            'no_telp' => $validated['no_telp'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'status' => $validated['status'],
            'verified_by' => auth()->id(),
            'verified_at' => now(),
        ]);

        return redirect()
            ->route('admin.manajemen-akun.index')
            ->with('success', 'Akun berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        return view('admin.manajemen-akun.edit', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $this->validateData($request, $user);

        $data = [
            'nik' => $validated['role'] === 'user' ? $validated['nik'] : null,
            'name' => $validated['name'],
            'alamat' => $validated['role'] === 'user' ? $validated['alamat'] : null,
            'jenis_kelamin' => $validated['role'] === 'user' ? $validated['jenis_kelamin'] : null,
            'jabatan' => $validated['role'] === 'admin' ? $validated['jabatan'] : null,
            'nip' => $validated['role'] === 'admin' ? $validated['nip'] : null,
            'no_telp' => $validated['no_telp'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'status' => $validated['status'],
        ];

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        if ($user->status !== $validated['status']) {
            $data['verified_by'] = auth()->id();
            $data['verified_at'] = now();
        }

        $user->update($data);

        return redirect()
            ->route('admin.manajemen-akun.index')
            ->with('success', 'Akun berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        $adminAktif = User::where('role', 'admin')
            ->where('status', 'active')
            ->count();

        if ($user->role === 'admin' && $user->status === 'active' && $adminAktif <= 1) {
            return back()->with('error', 'Minimal harus ada satu akun admin aktif.');
        }

        $user->forceDelete();

        return redirect()
            ->route('admin.manajemen-akun.index')
            ->with('success', 'Akun berhasil dihapus.');
    }

    private function validateData(Request $request, ?User $user = null): array
    {
        $isUpdate = $user !== null;

        return $request->validate([
            'role' => ['required', Rule::in(['admin', 'user'])],
            'status' => ['required', Rule::in(['pending', 'active', 'rejected', 'inactive'])],

            'nik' => [
                Rule::requiredIf($request->role === 'user'),
                'nullable',
                'digits:16',
                Rule::unique('users', 'nik')->ignore($user?->id),
            ],

            'name' => ['required', 'string', 'max:150'],

            'alamat' => [
                Rule::requiredIf($request->role === 'user'),
                'nullable',
                'string',
                'max:500',
            ],

            'jenis_kelamin' => [
                Rule::requiredIf($request->role === 'user'),
                'nullable',
                Rule::in(['L', 'P']),
            ],

            'jabatan' => [
                Rule::requiredIf($request->role === 'admin'),
                'nullable',
                'string',
                'max:100',
            ],

            'nip' => [
                Rule::requiredIf($request->role === 'admin'),
                'nullable',
                'string',
                'max:50',
                Rule::unique('users', 'nip')->ignore($user?->id),
            ],

            'no_telp' => [
                'required',
                'string',
                'max:20',
                'regex:/^[0-9+\-\s]+$/',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user?->id),
            ],

            'password' => [
                $isUpdate ? 'nullable' : 'required',
                'confirmed',
                'min:8',
            ],
        ], [
            'role.required' => 'Role wajib dipilih.',
            'status.required' => 'Status wajib dipilih.',
            'nik.required' => 'NIK wajib diisi untuk akun user.',
            'nik.digits' => 'NIK harus 16 digit.',
            'nik.unique' => 'NIK sudah digunakan.',
            'name.required' => 'Nama wajib diisi.',
            'alamat.required' => 'Alamat wajib diisi untuk akun user.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih untuk akun user.',
            'jabatan.required' => 'Jabatan wajib diisi untuk akun admin.',
            'nip.required' => 'NIP wajib diisi untuk akun admin.',
            'nip.unique' => 'NIP sudah digunakan.',
            'no_telp.required' => 'No telepon wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah digunakan.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);
    }
}
