<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Pengaturan Tipe Captcha
    |--------------------------------------------------------------------------
    | Tipe yang tersedia:
    | - 'text': Kode Captcha acak biasa (default)
    | - 'math': Soal matematika sederhana (e.g., 3 + 5)
    | - 'city': Nama kota di Indonesia (Untuk keamanan lebih tinggi, tapi bisa merepotkan user)
    */
    'type' => 'text',

    /*
    |--------------------------------------------------------------------------
    | Pengaturan Umum Captcha
    |--------------------------------------------------------------------------
    | Konfigurasi dasar untuk dimensi dan panjang kode Captcha.
    | - width : Lebar gambar Captcha (dalam piksel)
    | - height : Tinggi gambar Captcha (dalam piksel)
    | - length : Panjang kode Captcha (jumlah karakter)
    |
    */

    'width' => 150, 
    'height' => 50, 
    'length' => 5, 

    'uppercase_only' => true,

    /*
    |--------------------------------------------------------------------------
    | Karakter dan Teks
    |--------------------------------------------------------------------------
    | Mendefinisikan karakter apa saja yang dapat digunakan dalam kode Captcha.
    |
    */
    'characters' => '0123456789ABCDEFGHJKLMNPQRSTUVWXYZ',

    /*
    |--------------------------------------------------------------------------
    | Pengaturan Matematika (Jika type = 'math')
    |--------------------------------------------------------------------------
    | 
    */
    'math_operator' => ['+', '-'], // Operator yang diizinkan
    
    /*
    |--------------------------------------------------------------------------
    | Pengaturan Tampilan Gambar
    |--------------------------------------------------------------------------
    | Konfigurasi terkait warna, font, dan elemen visual lainnya.
    |
    */

    'font_path' => base_path('vendor/novay/icaptcha/resources/fonts/default.ttf'), 

    'bg_color' => [255, 255, 255], 
    'text_color' => [50, 70, 80],

    'font_size' => 26, 
    'max_rotation' => 12, // Rotasi maksimum teks (dalam derajat)

    /*
    |--------------------------------------------------------------------------
    | Pengaturan Noise (Pengganggu)
    |--------------------------------------------------------------------------
    | Menambahkan elemen pengganggu untuk menyulitkan bot/OCR.
    | - noise_lines : Jumlah garis acak yang digambar di atas Captcha
    | - noise_color_range : Rentang warna pudar untuk garis noise [Min RGB, Max RGB]
    |
    */
    'noise_lines' => 20, 
    'noise_color_range' => [150, 200], 

    /*
    |--------------------------------------------------------------------------
    | Pengaturan Session
    |--------------------------------------------------------------------------
    | Kunci session yang digunakan untuk menyimpan kode Captcha.
    | - session_key : Kunci yang digunakan di session Laravel
    |
    */
    'session_key' => 'icaptcha_code', 

];