<?php

namespace App\Services;

use App\Models\Member;
use Firebase\JWT\JWT;

class MemberAuthService
{
    /**
     * Generate JWT token for member login
     */
    public static function generateToken($member)
    {
        $key = $_ENV['JWT_SECRET'] ?? null;
        if (!$key) {
            throw new \Exception('JWT_SECRET not set in environment');
        }

        // JWT payload untuk member dengan type identifier
        $payload = [
            'sub' => $member->id,
            'type' => 'member',
            'nama' => $member->nama,
            'email' => $member->email,
            'iat' => time(),
            'exp' => time() + (12 * 3600)  // 12 hours expiration
        ];

        return JWT::encode($payload, $key, 'HS256');
    }

    /**
     * Login member and return JWT token
     */
    public static function login($email, $password)
    {
        try {
            $member = Member::where('email', $email)->first();

            if (!$member) {
                return [
                    'success' => false,
                    'message' => 'Email atau password salah'
                ];
            }

            if (!$member->is_active) {
                return [
                    'success' => false,
                    'message' => 'Akun Anda telah dinonaktifkan'
                ];
            }

            if (!$member->checkPassword($password)) {
                return [
                    'success' => false,
                    'message' => 'Email atau password salah'
                ];
            }

            // Generate JWT token
            $token = self::generateToken($member);

            // Update last login
            $member->last_login = \Carbon\Carbon::now();
            $member->save();

            return [
                'success' => true,
                'token' => $token,
                'member' => [
                    'id' => $member->id,
                    'id_member' => $member->id,  // Alias untuk konsistensi dengan foreign key
                    'nama' => $member->nama,
                    'email' => $member->email,
                    'no_hp' => $member->no_hp,
                    'alamat' => $member->alamat,
                    'kota' => $member->kota,
                    'provinsi' => $member->provinsi,
                    'kode_pos' => $member->kode_pos,
                    'is_active' => $member->is_active
                ]
            ];
        } catch (\Exception $e) {
            error_log('MemberAuthService login error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Login error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Refresh member JWT token
     */
    public static function refreshToken($member)
    {
        try {
            return [
                'success' => true,
                'token' => self::generateToken($member)
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Refresh token error: ' . $e->getMessage()
            ];
        }
    }
}
