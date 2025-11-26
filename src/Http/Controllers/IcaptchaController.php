<?php

namespace Novay\Icaptcha\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Config;
use Novay\Icaptcha\Captcha\CaptchaGenerator;

class IcaptchaController extends Controller
{
    protected $generator;

    /**
     * Konstruktor IcaptchaController.
     * Menggunakan Dependency Injection untuk mendapatkan instance CaptchaGenerator.
     *
     * @param CaptchaGenerator $generator
     */
    public function __construct(CaptchaGenerator $generator)
    {
        $this->generator = $generator;
    }

    protected function applyCustomConfig(Request $request)
    {
        $customConfigJson = $request->query('config');
        
        if ($customConfigJson) {
            $customConfig = json_decode(base64_decode($customConfigJson), true);

            if (is_array($customConfig)) {
                Config::set('icaptcha', array_merge(
                    Config::get('icaptcha'), 
                    $customConfig
                ));
            }
        }
    }

    /**
     * Menghasilkan gambar Captcha baru.
     * Dipanggil oleh route 'icaptcha.image' (untuk tag <img>).
     *
     * @return \Illuminate\Http\Response
     */
    public function getCaptcha(Request $request)
    {
        $this->applyCustomConfig($request);

        $base64Image = $this->generator->generate();

        $imageData = base64_decode(substr($base64Image, strpos($base64Image, ',') + 1));

        return response($imageData, 200)->header('Content-Type', 'image/png');
    }

    /**
     * Menghasilkan gambar Captcha baru dan mengembalikannya dalam format Base64.
     * Dipanggil oleh route 'icaptcha.refresh' (untuk permintaan AJAX/Fetch).
     *
     * @return string
     */
    public function getCaptchaRefresh()
    {
        return $this->generator->generate();
    }
}