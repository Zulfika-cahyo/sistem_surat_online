@php
    $selectedRole = old('role', $user->role ?? 'user');
    $selectedStatus = old('status', $user->status ?? 'active');
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-gray-700">Role</label>
        <select name="role"
            id="role"
            required
            class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            <option value="user" @selected($selectedRole === 'user')>User</option>
            <option value="admin" @selected($selectedRole === 'admin')>Admin</option>
        </select>
        @error('role')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Status</label>
        <select name="status"
            required
            class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            <option value="pending" @selected($selectedStatus === 'pending')>Pending</option>
            <option value="active" @selected($selectedStatus === 'active')>Active</option>
            <option value="rejected" @selected($selectedStatus === 'rejected')>Rejected</option>
            <option value="inactive" @selected($selectedStatus === 'inactive')>Inactive</option>
        </select>
        @error('status')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
        <input type="text"
            name="name"
            value="{{ old('name', $user->name ?? '') }}"
            required
            class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        @error('name')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">No Telepon</label>
        <input type="text"
            name="no_telp"
            value="{{ old('no_telp', $user->no_telp ?? '') }}"
            required
            class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        @error('no_telp')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="field-user">
        <label class="block text-sm font-medium text-gray-700">NIK</label>
        <input type="text"
            name="nik"
            value="{{ old('nik', $user->nik ?? '') }}"
            maxlength="16"
            class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        @error('nik')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="field-user">
        <label class="block text-sm font-medium text-gray-700">Jenis Kelamin</label>
        <select name="jenis_kelamin"
            class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            <option value="">-- Pilih --</option>
            <option value="L" @selected(old('jenis_kelamin', $user->jenis_kelamin ?? '') === 'L')>Laki-laki</option>
            <option value="P" @selected(old('jenis_kelamin', $user->jenis_kelamin ?? '') === 'P')>Perempuan</option>
        </select>
        @error('jenis_kelamin')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="field-admin">
        <label class="block text-sm font-medium text-gray-700">Jabatan</label>
        <input type="text"
            name="jabatan"
            value="{{ old('jabatan', $user->jabatan ?? '') }}"
            class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        @error('jabatan')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="field-admin">
        <label class="block text-sm font-medium text-gray-700">NIP</label>
        <input type="text"
            name="nip"
            value="{{ old('nip', $user->nip ?? '') }}"
            class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        @error('nip')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2 field-user">
        <label class="block text-sm font-medium text-gray-700">Alamat</label>
        <textarea name="alamat"
            rows="3"
            class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('alamat', $user->alamat ?? '') }}</textarea>
        @error('alamat')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Email</label>
        <input type="email"
            name="email"
            value="{{ old('email', $user->email ?? '') }}"
            required
            class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        @error('email')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">
            Password {{ isset($user) ? '(kosongkan jika tidak diubah)' : '' }}
        </label>
        <input type="password"
            name="password"
            class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        @error('password')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Konfirmasi Password</label>
        <input type="password"
            name="password_confirmation"
            class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const role = document.getElementById('role');
        const userFields = document.querySelectorAll('.field-user');
        const adminFields = document.querySelectorAll('.field-admin');

        function toggleFields() {
            const isAdmin = role.value === 'admin';

            userFields.forEach(field => {
                field.style.display = isAdmin ? 'none' : 'block';
            });

            adminFields.forEach(field => {
                field.style.display = isAdmin ? 'block' : 'none';
            });
        }

        role.addEventListener('change', toggleFields);
        toggleFields();
    });
</script>
