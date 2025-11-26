<?php

namespace Novay\Icaptcha\Captcha;

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Session;

class CaptchaValidator
{
    /**
     * Memvalidasi bahwa nilai yang diberikan cocok dengan kode yang tersimpan
     * di dalam session.
     *
     * @param string $attribute Nama field yang divalidasi (misalnya 'captcha').
     * @param mixed $value Nilai yang dimasukkan pengguna (kode Captcha).
     * @param array $parameters Parameter yang diberikan ke aturan validasi (tidak digunakan).
     * @param \Illuminate\Validation\Validator $validator Instance validator Laravel.
     * @return bool
     */
    public function validate($attribute, $value, $parameters, $validator)
    {
        $key = Config::get('icaptcha.session_key');

        $sessionValue = session()->pull($key); // 1. Ambil jawaban dari session

        session()->forget($key); // 2. Hapus jawaban dari session segera (untuk one-time use)

        // Jika session kosong atau nilai kosong, gagal
        if (empty($sessionValue) || empty($value)) {
            return false;
        }

        // 3. Validasi Case-Insensitive (Untuk 'text' dan 'city')
        return (strtolower($value) === strtolower($sessionValue));
    }
}