<?php

namespace App\Services;

use App\Models\Member;
use Carbon\Carbon;

class MemberService
{
    /**
     * Get all members
     */
    public static function getAll()
    {
        return Member::where('is_active', true)->get();
    }

    /**
     * Get member by ID
     */
    public static function findById($id)
    {
        return Member::find($id);
    }

    /**
     * Get member by email
     */
    public static function findByEmail($email)
    {
        return Member::where('email', $email)->first();
    }

    /**
     * Create new member (register)
     */
    public static function create($nama, $email, $password, $no_hp = null, $alamat = null, $kota = null, $provinsi = null, $kode_pos = null)
    {
        // Check if email already exists
        if (Member::where('email', $email)->exists()) {
            return ['error' => 'Email sudah terdaftar'];
        }

        try {
            $member = Member::create([
                'nama' => $nama,
                'email' => $email,
                'password' => $password,
                'no_hp' => $no_hp,
                'alamat' => $alamat,
                'kota' => $kota,
                'provinsi' => $provinsi,
                'kode_pos' => $kode_pos,
                'is_active' => true,
            ]);

            return $member;
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    /**
     * Update member
     */
    public static function update($id, $data)
    {
        $member = Member::find($id);
        if (!$member) {
            return null;
        }

        // Jangan update email jika ada email yang sama dari member lain
        if (isset($data['email']) && $data['email'] !== $member->email) {
            if (Member::where('email', $data['email'])->exists()) {
                return ['error' => 'Email sudah terdaftar'];
            }
        }

        // Jangan update password melalui endpoint ini, gunakan change password endpoint
        unset($data['password']);

        $member->fill($data);
        $member->save();

        return $member;
    }

    /**
     * Change password member
     */
    public static function changePassword($id, $oldPassword, $newPassword)
    {
        $member = Member::find($id);
        if (!$member) {
            return ['error' => 'Member tidak ditemukan'];
        }

        // Verify old password
        if (!$member->checkPassword($oldPassword)) {
            return ['error' => 'Password lama tidak sesuai'];
        }

        $member->password = $newPassword;
        $member->save();

        return ['success' => true, 'message' => 'Password berhasil diubah'];
    }

    /**
     * Login member (menggunakan MemberAuthService untuk JWT)
     */
    public static function login($email, $password)
    {
        return MemberAuthService::login($email, $password);
    }

    /**
     * Delete member
     */
    public static function delete($id)
    {
        $member = Member::find($id);
        if (!$member) {
            return false;
        }

        // Soft delete: set is_active to false
        $member->is_active = false;
        $member->save();

        return true;
    }

    /**
     * Deactivate member (soft delete)
     */
    public static function deactivate($id)
    {
        return self::delete($id);
    }

    /**
     * Activate member
     */
    public static function activate($id)
    {
        $member = Member::find($id);
        if (!$member) {
            return false;
        }

        $member->is_active = true;
        $member->save();

        return true;
    }

    /**
     * Get member with pagination
     */
    public static function getPaginated($page = 1, $perPage = 15)
    {
        return Member::where('is_active', true)
            ->paginate($perPage, ['*'], 'page', $page);
    }

    /**
     * Search member
     */
    public static function search($query)
    {
        return Member::where('is_active', true)
            ->where(function ($q) use ($query) {
                $q->where('nama', 'LIKE', "%{$query}%")
                  ->orWhere('email', 'LIKE', "%{$query}%")
                  ->orWhere('no_hp', 'LIKE', "%{$query}%");
            })
            ->get();
    }
}
