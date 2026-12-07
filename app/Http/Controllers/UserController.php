<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Kelola Pengguna: hanya Owner yang dapat membuat, mengubah, dan menghapus akun.
 */
class UserController extends Controller
{
    /**
     * Menampilkan daftar seluruh akun pengguna.
     */
    public function index(): View
    {
        $users = User::withCount(['inbounds', 'outbounds'])->orderBy('role')->orderBy('name')->get();

        return view('users.index', compact('users'));
    }

    /**
     * Menyimpan akun pengguna baru (misalnya akun staf barista).
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('tambah', [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in(['owner', 'staf'])],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], $this->messages());

        User::create($validated);

        return redirect()->route('users.index')->with('success', 'Akun pengguna baru berhasil dibuat!');
    }

    /**
     * Memperbarui data akun pengguna. Kata sandi hanya diganti jika diisi.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validateWithBag('edit'.$user->id, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', Rule::in(['owner', 'staf'])],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ], $this->messages());

        if ($user->is(Auth::user()) && $validated['role'] !== 'owner') {
            return back()->with('error', 'Anda tidak dapat menurunkan peran akun Anda sendiri.');
        }

        if (blank($validated['password'])) {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('users.index')->with('success', 'Data akun pengguna berhasil diperbarui!');
    }

    /**
     * Menghapus akun pengguna yang belum memiliki riwayat transaksi.
     */
    public function destroy(User $user): RedirectResponse
    {
        if ($user->is(Auth::user())) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        if ($user->inbounds()->exists() || $user->outbounds()->exists()) {
            return back()->with('error', 'Akun ini sudah memiliki riwayat transaksi stok sehingga tidak dapat dihapus agar riwayat tetap utuh.');
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'Akun pengguna berhasil dihapus!');
    }

    /**
     * Pesan validasi berbahasa Indonesia.
     *
     * @return array<string, string>
     */
    private function messages(): array
    {
        return [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan oleh akun lain.',
            'role.in' => 'Peran harus Owner atau Staf.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ];
    }
}
