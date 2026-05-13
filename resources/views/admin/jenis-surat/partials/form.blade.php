<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label for="kode_surat" class="block text-sm font-medium text-gray-700">
            Kode Surat
        </label>
        <input type="text"
            id="kode_surat"
            name="kode_surat"
            value="{{ old('kode_surat', $jenisSurat->kode_surat ?? '') }}"
            required
            maxlength="30"
            placeholder="Contoh: SKD"
            class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

        @error('kode_surat')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="nama_surat" class="block text-sm font-medium text-gray-700">
            Nama Surat
        </label>
        <input type="text"
            id="nama_surat"
            name="nama_surat"
            value="{{ old('nama_surat', $jenisSurat->nama_surat ?? '') }}"
            required
            maxlength="150"
            placeholder="Contoh: Surat Keterangan Domisili"
            class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

        @error('nama_surat')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="slug" class="block text-sm font-medium text-gray-700">
            Slug Form
        </label>
        <input type="text"
            id="slug"
            name="slug"
            value="{{ old('slug', $jenisSurat->slug ?? '') }}"
            maxlength="150"
            placeholder="Contoh: domisili, usaha, tidak-mampu"
            class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

        <p class="text-xs text-gray-500 mt-1">
            Slug digunakan untuk menentukan form pengajuan surat. Jika dikosongkan, akan dibuat otomatis dari nama surat.
        </p>

        @error('slug')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="estimasi_menit" class="block text-sm font-medium text-gray-700">
            Estimasi Pengerjaan
        </label>
        <div class="flex items-center gap-2 mt-1">
            <input type="number"
                id="estimasi_menit"
                name="estimasi_menit"
                value="{{ old('estimasi_menit', $jenisSurat->estimasi_menit ?? '') }}"
                required
                min="1"
                max="1440"
                placeholder="Contoh: 10"
                class="block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            <span class="text-sm text-gray-500">menit</span>
        </div>

        <p class="text-xs text-gray-500 mt-1">
            Estimasi ini digunakan untuk rekomendasi antrian SJF.
        </p>

        @error('estimasi_menit')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label for="deskripsi" class="block text-sm font-medium text-gray-700">
            Deskripsi
        </label>
        <textarea id="deskripsi"
            name="deskripsi"
            rows="3"
            placeholder="Deskripsi singkat jenis surat"
            class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('deskripsi', $jenisSurat->deskripsi ?? '') }}</textarea>

        @error('deskripsi')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label for="persyaratan" class="block text-sm font-medium text-gray-700">
            Persyaratan
        </label>
        <textarea id="persyaratan"
            name="persyaratan"
            rows="4"
            placeholder="Contoh: Fotokopi KTP, KK, surat pengantar RT/RW"
            class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('persyaratan', $jenisSurat->persyaratan ?? '') }}</textarea>

        @error('persyaratan')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="status" class="block text-sm font-medium text-gray-700">
            Status
        </label>
        <select id="status"
            name="status"
            required
            class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            <option value="aktif" @selected(old('status', $jenisSurat->status ?? 'aktif') === 'aktif')>
                Aktif
            </option>
            <option value="nonaktif" @selected(old('status', $jenisSurat->status ?? 'aktif') === 'nonaktif')>
                Nonaktif
            </option>
        </select>

        @error('status')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>
