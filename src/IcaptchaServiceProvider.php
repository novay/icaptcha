<?php

namespace Novay\Icaptcha;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Validator;
use Novay\Icaptcha\Captcha\CaptchaGenerator;
use Novay\Icaptcha\Captcha\CaptchaValidator;

class IcaptchaServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/icaptcha.php', 'icaptcha'
        );

        $this->app->singleton('icaptcha', function ($app) {
            return new CaptchaGenerator();
        });
    }

    public function boot()
    {
        $this->loadRoutesFrom(__DIR__.'/../routes/web.php');

        $this->loadViewsFrom(__DIR__.'/../resources/views', 'icaptcha');

        Validator::extend('icaptcha', CaptchaValidator::class . '@validate');

        $this->publishes([
            __DIR__.'/../config/icaptcha.php' => config_path('icaptcha.php'),
        ], 'icaptcha-config');

        $this->publishes([
            __DIR__.'/../resources/fonts' => public_path('vendor/icaptcha/fonts'),
        ], 'icaptcha-assets');

        $this->publishes([
            __DIR__.'/../resources/views' => resource_path('views/vendor/icaptcha'),
        ], 'icaptcha-views');

        $this->publishes([
            __DIR__.'/../resources/data/cities.json' => storage_path('app/vendor/icaptcha/cities.json'),
        ], 'icaptcha-data');

        Blade::directive('icaptcha', function ($expression) {
            $render_code = "<?php 
                // Encode config untuk URL
                \$config_encoded_string = \Novay\Icaptcha\Facades\Icaptcha::encodeConfig({$expression});
                
                // Buat ID unik
                \$uniqueId = \Illuminate\Support\Str::random(8); // Lebih baik gunakan Str::random()
                
                // Render view
                echo view('icaptcha::icaptcha', compact('config_encoded_string', 'uniqueId'))->render(); 
            ?>";
            
            return $render_code;
        });
    }
}