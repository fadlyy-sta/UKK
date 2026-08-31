<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

/**
 * Controller ini mengatur manajemen profil pengguna.
 * Termasuk mengubah data diri, foto profil, password, serta alamat pengiriman.
 */
class ProfileController extends Controller
{
    /**
     * Menampilkan halaman profil utama dan daftar alamat milik pengguna.
     */
    public function index()
    {
        $user = Auth::user();
        $addresses = Address::where('user_id', $user->id)->get();

        return view('profile.index', compact('user', 'addresses'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'   => ['required', 'string', 'max:255'],
            'email'  => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'phone'  => ['nullable', 'string', 'regex:/^[0-9]+$/', 'min:8', 'max:20'],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ], [
            'phone.regex'  => 'Nomor WhatsApp hanya boleh berisi angka.',
            'avatar.image' => 'File yang diupload harus berupa gambar.',
            'avatar.mimes' => 'Format foto harus berupa JPG, JPEG, PNG, atau WEBP.',
            'avatar.max'   => 'Ukuran foto maksimal adalah 2MB.',
        ]);

        $avatarPath = $user->avatar;
        if ($request->hasFile('avatar')) {
            if ($user->avatar && str_starts_with($user->avatar, 'storage/')) {
                $oldPath = str_replace('storage/', '', $user->avatar);
                Storage::disk('public')->delete($oldPath);
            }
            $path = $request->file('avatar')->store('avatars', 'public');
            $avatarPath = 'storage/' . $path;
        }

        $user->update([
            'name'   => $request->name,
            'email'  => $request->email,
            'phone'  => $request->phone,
            'avatar' => $avatarPath,
        ]);

        return redirect()->back()->with('success', 'Profil Anda berhasil diperbarui!');
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'current_password' => ['required', 'string'],
            'password'         => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'password.required'         => 'Password baru wajib diisi.',
            'password.min'              => 'Password minimal 8 karakter.',
            'password.confirmed'        => 'Konfirmasi password baru tidak cocok.',
        ]);

        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()->withErrors(['current_password' => 'Password saat ini salah.']);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->back()->with('success', 'Password Anda berhasil diperbarui!');
    }

    public function storeAddress(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'recipient_name'  => ['required', 'string', 'max:255'],
            'recipient_phone' => ['nullable', 'string', 'regex:/^[0-9]+$/', 'min:8', 'max:20'],
            'phone'           => ['nullable', 'string', 'regex:/^[0-9]+$/', 'min:8', 'max:20'],
            'full_address'    => ['required', 'string'],
            'city'            => ['required', 'string'],
            'postal_code'     => ['nullable', 'string', 'max:10'],
        ], [
            'recipient_phone.regex' => 'Nomor WhatsApp hanya boleh berisi angka.',
            'phone.regex'           => 'Nomor WhatsApp hanya boleh berisi angka.',
        ]);

        $label = $request->label ?? $request->address_label ?? 'Rumah';
        $phone = $request->recipient_phone ?? $request->phone ?? $user->phone ?? '08123456789';

        if ($request->has('is_primary')) {
            Address::where('user_id', $user->id)->update(['is_primary' => false]);
        }

        Address::create([
            'user_id'        => $user->id,
            'label'          => $label,
            'recipient_name' => $request->recipient_name,
            'phone'          => $phone,
            'full_address'   => $request->full_address,
            'city'           => $request->city,
            'postal_code'    => $request->postal_code ?? '50117',
            'is_primary'     => $request->has('is_primary'),
        ]);

        return redirect()->back()->with('success', 'Alamat baru berhasil ditambahkan!');
    }

    public function updateAddress(Request $request, Address $address)
    {
        if ($address->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'recipient_name'  => ['required', 'string', 'max:255'],
            'recipient_phone' => ['nullable', 'string', 'regex:/^[0-9]+$/', 'min:8', 'max:20'],
            'full_address'    => ['required', 'string'],
            'city'            => ['required', 'string'],
        ]);

        $address->update([
            'label'          => $request->label ?? $address->label,
            'recipient_name' => $request->recipient_name,
            'phone'          => $request->recipient_phone ?? $address->phone,
            'full_address'   => $request->full_address,
            'city'           => $request->city,
            'postal_code'    => $request->postal_code ?? $address->postal_code,
        ]);

        return redirect()->back()->with('success', 'Alamat berhasil diperbarui!');
    }

    public function setPrimaryAddress(Address $address)
    {
        if ($address->user_id !== Auth::id()) {
            abort(403);
        }

        Address::where('user_id', Auth::id())->update(['is_primary' => false]);
        $address->update(['is_primary' => true]);

        return redirect()->back()->with('success', 'Alamat utama berhasil diperbarui!');
    }

    public function deleteAddress(Address $address)
    {
        if ($address->user_id !== Auth::id()) {
            abort(403);
        }

        $address->delete();
        return redirect()->back()->with('success', 'Alamat berhasil dihapus!');
    }
}
