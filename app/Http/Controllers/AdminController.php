<?php

namespace App\Http\Controllers;

use App\Models\Instansi;
use App\Models\Kategori;
use App\Models\LogAktivitas;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(): View
    {
        return view('admin.manage', [
            'instansis' => Instansi::query()->withCount('kategoris')->orderBy('nama')->get(),
            'kategoris' => Kategori::query()->with('instansi')->orderBy('nama')->get(),
            'penggunas' => User::query()->with('instansi')->orderBy('name')->paginate(10),
        ]);
    }

    public function storeInstansi(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:150', 'unique:instansis,nama'],
            'wilayah' => ['nullable', 'string', 'max:150'],
        ]);
        $slug = Str::slug($data['nama']);
        validator(['slug' => $slug], ['slug' => ['required', Rule::unique('instansis', 'slug')]])->validate();

        $instansi = Instansi::create([
            'nama' => $data['nama'],
            'slug' => $slug,
            'wilayah' => $data['wilayah'] ?? null,
        ]);
        $this->catat($request, 'instansi_dibuat', Instansi::class, $instansi->id);

        return back()->with('status', 'Instansi berhasil ditambahkan.');
    }

    public function updateInstansi(Request $request, Instansi $instansi): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:150', Rule::unique('instansis', 'nama')->ignore($instansi->id)],
            'wilayah' => ['nullable', 'string', 'max:150'],
        ]);
        $slug = Str::slug($data['nama']);
        validator(['slug' => $slug], ['slug' => [Rule::unique('instansis', 'slug')->ignore($instansi->id)]])->validate();

        $instansi->update([
            'nama' => $data['nama'],
            'slug' => $slug,
            'wilayah' => $data['wilayah'] ?? null,
        ]);
        $this->catat($request, 'instansi_diperbarui', Instansi::class, $instansi->id);

        return back()->with('status', 'Data instansi berhasil diperbarui.');
    }

    public function storeKategori(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100', 'unique:kategoris,nama'],
            'instansi_id' => ['required', 'exists:instansis,id'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'warna' => ['required', Rule::in(['teal', 'orange', 'amber', 'green', 'blue', 'violet'])],
        ]);
        $slug = Str::slug($data['nama']);
        validator(['slug' => $slug], ['slug' => ['required', Rule::unique('kategoris', 'slug')]])->validate();

        $kategori = Kategori::create([...$data, 'slug' => $slug, 'is_active' => true]);
        $this->catat($request, 'kategori_dibuat', Kategori::class, $kategori->id);

        return back()->with('status', 'Kategori berhasil ditambahkan.');
    }

    public function toggleKategori(Request $request, Kategori $kategori): RedirectResponse
    {
        $kategori->update(['is_active' => ! $kategori->is_active]);
        $this->catat($request, 'status_kategori_diubah', Kategori::class, $kategori->id);

        return back()->with('status', 'Status kategori berhasil diperbarui.');
    }

    public function updatePengguna(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'role' => ['required', Rule::in(['warga', 'petugas', 'admin'])],
            'instansi_id' => ['nullable', 'required_if:role,petugas', 'exists:instansis,id'],
        ]);

        if ($request->user()->is($user) && $data['role'] !== 'admin') {
            return back()->withErrors(['role' => 'Akun admin yang sedang digunakan tidak dapat menurunkan perannya.']);
        }

        $user->update([
            'role' => $data['role'],
            'instansi_id' => $data['role'] === 'petugas' ? $data['instansi_id'] : null,
        ]);
        $this->catat($request, 'peran_pengguna_diubah', User::class, $user->id);

        return back()->with('status', 'Peran pengguna berhasil diperbarui.');
    }

    private function catat(Request $request, string $aksi, string $subjekTipe, int $subjekId): void
    {
        LogAktivitas::create([
            'user_id' => $request->user()->id,
            'aksi' => $aksi,
            'subjek_tipe' => $subjekTipe,
            'subjek_id' => $subjekId,
            'alamat_ip' => $request->ip(),
        ]);
    }
}
