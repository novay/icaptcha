<?php

namespace Novay\Icaptcha\Captcha;

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\File;

class CaptchaGenerator
{
    /**
     * Memuat daftar kota dari file JSON.
     *
     * @return array
     */
    protected function loadCitiesData(): array
    {
        $path = storage_path('app/vendor/icaptcha/cities.json');

        if (File::exists($path)) {
            $json = File::get($path);
            return json_decode($json, true) ?? [];
        }

        return ['Jakarta', 'Surabaya', 'Bandung']; 
    }

    /**
     * Menghasilkan konten Captcha berdasarkan tipe yang dipilih.
     *
     * @param array $config
     * @return array ['display_text', 'correct_answer']
     */
    protected function generateCaptchaContent(array $config): array
    {
        $type = $config['type'] ?? 'text';

        switch ($type) {
            case 'math':
                return $this->generateMathCaptcha($config);
            case 'city':
                return $this->generateCityCaptcha();
            case 'text':
            default:
                return $this->generateTextCaptcha($config);
        }
    }

    protected function generateTextCaptcha(array $config): array
    {
        $code = $this->generateRandomCode($config['length'], $config['characters'], $config['uppercase_only']);
        return [
            'display_text' => $code,
            'correct_answer' => $code,
        ];
    }

    protected function generateMathCaptcha(array $config): array
    {
        // Angka acak dari 1 sampai 9
        $num1 = rand(1, 9);
        $num2 = rand(1, 9);
        
        // Pilih operator
        $operator = $config['math_operator'][array_rand($config['math_operator'])];
        
        $question = '';
        $answer = 0;

        // Hitung jawaban dan set pertanyaan (diperbarui jika operator minus)
        switch ($operator) {
            case '+':
                $answer = $num1 + $num2;
                $question = $num1 . ' ' . $operator . ' ' . $num2 . ' = ?';
                break;
            case '-':
                // Pastikan hasilnya tidak negatif (num1 >= num2)
                if ($num1 < $num2) {
                    [$num1, $num2] = [$num2, $num1]; 
                }
                $answer = $num1 - $num2;
                $question = $num1 . ' ' . $operator . ' ' . $num2 . ' = ?';
                break;
        }

        return [
            'display_text' => $question,
            // Jawaban harus string untuk validasi, meskipun berupa angka
            'correct_answer' => (string) $answer, 
        ];
    }

    protected function generateCityCaptcha(): array
    {
        $cities = $this->loadCitiesData();

        if (empty($cities)) {
            return $this->generateTextCaptcha(Config::get('icaptcha'));
        }

        $city = $cities[array_rand($cities)];

        // Buat string tampilan (misalnya 'Y_g_a_k_a_r_t_a')
        // Ini adalah teks yang akan digambar.
        // $display = preg_replace('/[aeiou]/i', '_', $city); 
        $display = $city; 
        
        return [
            'display_text' => $display,
            'correct_answer' => $city,
        ];
    }

    /**
     * Menghasilkan kode Captcha acak dan gambar Captcha.
     *
     * @return string Data gambar Captcha dalam format Base64.
     */
    public function generate()
    {
        // 1. Ambil Konfigurasi
        $config = Config::get('icaptcha');

        $width = $config['width'];
        $height = $config['height'];
        $fontPath = $config['font_path'];
        $sessionKey = $config['session_key'];

        // 2. Dapatkan konten dan jawaban
        $content = $this->generateCaptchaContent($config);
        $displayText = $content['display_text'];
        $correctAnswer = $content['correct_answer'];
        
        // Karena panjang teks bisa berbeda (misal 3 + 5 = ?), kita ambil panjang teks yang sebenarnya
        $textLength = strlen($displayText); 

        // 3. Simpan Jawaban yang benar ke Session
        Session::put($sessionKey, $correctAnswer);

        // 4. Buat Kanvas Gambar (GD Image)
        $image = imagecreate($width, $height);
        
        // Alokasi Warna
        $bgColor = imagecolorallocate($image, ...$config['bg_color']); 
        $textColor = imagecolorallocate($image, ...$config['text_color']); 
        
        imagefill($image, 0, 0, $bgColor);
        
        // 5. Tambahkan Garis Pengganggu (Noise Lines)
        $minColor = $config['noise_color_range'][0];
        $maxColor = $config['noise_color_range'][1];

        for ($i = 0; $i < $config['noise_lines']; $i++) {
            $noiseColor = imagecolorallocate(
                $image,
                rand($minColor, $maxColor),
                rand($minColor, $maxColor),
                rand($minColor, $maxColor)
            );
            imageline(
                $image,
                rand(0, $width),
                rand(0, $height),
                rand(0, $width),
                rand(0, $height),
                $noiseColor
            );
        }

        // 6. Tulis Teks Captcha
        $fontSize = $config['font_size'];
        $maxRotation = $config['max_rotation'];
        
        // Untuk teks yang panjang (misal soal matematika), kita hitung posisi teks secara keseluruhan
        
        // Hitung bounding box teks untuk centering
        $bbox = imagettfbbox($fontSize, 0, $fontPath, $displayText);

        $textWidth = $bbox[2] - $bbox[0];
        $textHeight = $bbox[1] - $bbox[7];

        // Gunakan posisi centering ini sebagai titik awal
        $x = ($width - $textWidth) / 2;
        $y = ($height + $textHeight) / 2 - rand(0, 5);

        $rotation = 0;
        // Jika teks pendek dan bukan soal matematika/kota, baru boleh rotasi besar
        if ($config['type'] == 'text' && strlen($displayText) <= 5) {
             $rotation = rand(-$maxRotation, $maxRotation);
        } else {
             // Untuk matematika/kota, rotasi harus sangat kecil atau nol
             $rotation = rand(-3, 3); 
        }

        // Tulis seluruh $displayText di tengah gambar tanpa rotasi per karakter
        imagettftext(
            $image,
            $fontSize, 
            $rotation, // Gunakan rotasi yang sudah disesuaikan
            $x, 
            $y, 
            $textColor,
            $fontPath,
            $displayText
        );

        // 7. Output Gambar ke Buffer
        ob_start();
        imagepng($image);
        $imageData = ob_get_clean();
        imagedestroy($image); // Hapus gambar dari memori

        // 8. Kembalikan Data Gambar dalam format Base64
        return 'data:image/png;base64,' . base64_encode($imageData);
    }

    /**
     * Menghasilkan kode acak dengan panjang dan karakter yang ditentukan.
     *
     * @param int $length
     * @param string $characters
     * @param bool $uppercaseOnly
     * @return string
     */
    protected function generateRandomCode($length, $characters, $uppercaseOnly)
    {
        $code = '';
        $charLength = strlen($characters) - 1;
        
        for ($i = 0; $i < $length; $i++) {
            $code .= $characters[rand(0, $charLength)];
        }
        
        if ($uppercaseOnly) {
            return strtoupper($code);
        }

        return $code;
    }

    /**
     * Menerima array konfigurasi dan mengembalikannya dalam format Base64 yang aman untuk URL.
     * Metode ini akan dipanggil oleh Facade/Directive.
     *
     * @param array $configOverride
     * @return string
     */
    public function encodeConfig(array $configOverride = [])
    {
        return base64_encode(json_encode($configOverride));
    }
}