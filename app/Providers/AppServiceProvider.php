<?php

namespace App\Providers;

use Dompdf\FontMetrics;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->registerPdfFonts();
    }

    protected function registerPdfFonts(): void
    {
        $this->app->resolving('dompdf.wrapper', function ($pdf) {
            $fontMetrics = $pdf->getDompdf()->getFontMetrics();
            $this->registerFont($fontMetrics, 'Poppins', 'normal', 'normal', 'Poppins-Regular.ttf');
            $this->registerFont($fontMetrics, 'Poppins', 'bold', 'normal', 'Poppins-Bold.ttf');
            $this->registerFont($fontMetrics, 'Poppins', 'normal', 'italic', 'Poppins-Italic.ttf');
            $this->registerFont($fontMetrics, 'Poppins', 'bold', 'italic', 'Poppins-BoldItalic.ttf');
        });
    }

    protected function registerFont(FontMetrics $fontMetrics, string $family, string $weight, string $style, string $file): void
    {
        $path = storage_path("fonts/{$file}");
        if (is_file($path)) {
            $fontMetrics->registerFont([
                'family' => $family,
                'weight' => $weight,
                'style' => $style,
            ], $path);
        }
    }
}
