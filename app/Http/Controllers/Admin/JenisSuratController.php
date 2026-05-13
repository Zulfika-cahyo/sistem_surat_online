<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JenisSurat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class JenisSuratController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->get('search');
        $status = $request->get('status');

        $jenisSurat = JenisSurat::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('kode_surat', 'like', "%{$search}%")
                        ->orWhere('nama_surat', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%");
                });
            })
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->orderBy('nama_surat')
            ->paginate(10);

        $jenisSurat->appends($request->query());

        return view('admin.jenis-surat.index', compact(
            'jenisSurat',
            'search',
            'status'
        ));
    }

    public function create(): View
    {
        return view('admin.jenis-surat.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateData($request);

        JenisSurat::create([
            'kode_surat' => strtoupper($validated['kode_surat']),
            'nama_surat' => $validated['nama_surat'],
            'slug' => Str::slug($validated['slug'] ?: $validated['nama_surat']),
            'deskripsi' => $validated['deskripsi'] ?? null,
            'estimasi_menit' => $validated['estimasi_menit'],
            'persyaratan' => $validated['persyaratan'] ?? null,
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.jenis-surat.index')
            ->with('success', 'Jenis surat berhasil ditambahkan.');
    }

    public function show(JenisSurat $jenisSurat): View
    {
        return view('admin.jenis-surat.show', compact('jenisSurat'));
    }

    public function edit(JenisSurat $jenisSurat): View
    {
        return view('admin.jenis-surat.edit', compact('jenisSurat'));
    }

    public function update(Request $request, JenisSurat $jenisSurat): RedirectResponse
    {
        $validated = $this->validateData($request, $jenisSurat);

        $jenisSurat->update([
            'kode_surat' => strtoupper($validated['kode_surat']),
            'nama_surat' => $validated['nama_surat'],
            'slug' => Str::slug($validated['slug'] ?: $validated['nama_surat']),
            'deskripsi' => $validated['deskripsi'] ?? null,
            'estimasi_menit' => $validated['estimasi_menit'],
            'persyaratan' => $validated['persyaratan'] ?? null,
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.jenis-surat.index')
            ->with('success', 'Jenis surat berhasil diperbarui.');
    }

    public function destroy(JenisSurat $jenisSurat): RedirectResponse
    {
        if ($jenisSurat->pengajuanSurat()->exists()) {
            return back()->with('error', 'Jenis surat tidak dapat dihapus karena sudah digunakan pada pengajuan surat.');
        }

        $jenisSurat->delete();

        return redirect()
            ->route('admin.jenis-surat.index')
            ->with('success', 'Jenis surat berhasil dihapus.');
    }

    private function validateData(Request $request, ?JenisSurat $jenisSurat = null): array
    {
        return $request->validate([
            'kode_surat' => [
                'required',
                'string',
                'max:30',
                Rule::unique('jenis_surat', 'kode_surat')->ignore($jenisSurat?->id),
            ],
            'nama_surat' => [
                'required',
                'string',
                'max:150',
            ],
            'slug' => [
                'nullable',
                'string',
                'max:150',
                Rule::unique('jenis_surat', 'slug')->ignore($jenisSurat?->id),
            ],
            'deskripsi' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'estimasi_menit' => [
                'required',
                'integer',
                'min:1',
                'max:1440',
            ],
            'persyaratan' => [
                'nullable',
                'string',
                'max:2000',
            ],
            'status' => [
                'required',
                Rule::in(['aktif', 'nonaktif']),
            ],
        ], [
            'kode_surat.required' => 'Kode surat wajib diisi.',
            'kode_surat.unique' => 'Kode surat sudah digunakan.',
            'nama_surat.required' => 'Nama surat wajib diisi.',
            'slug.unique' => 'Slug sudah digunakan.',
            'estimasi_menit.required' => 'Estimasi pengerjaan wajib diisi.',
            'estimasi_menit.integer' => 'Estimasi harus berupa angka.',
            'estimasi_menit.min' => 'Estimasi minimal 1 menit.',
            'status.required' => 'Status wajib dipilih.',
        ]);
    }
}
