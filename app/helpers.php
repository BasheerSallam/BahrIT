<?php

if (!function_exists('is_rtl')) {
    function is_rtl(): bool
    {
        return app()->getLocale() === 'ar';
    }
}

if (!function_exists('direction')) {
    function direction(): string
    {
        return is_rtl() ? 'rtl' : 'ltr';
    }
}

if (!function_exists('font_class')) {
    function font_class(): string
    {
        return is_rtl() ? 'font-arabic' : 'font-sans';
    }
}

if (!function_exists('localized_route')) {
    function localized_route(string $name, array $parameters = []): string
    {
        $parameters['lang'] = app()->getLocale();
        return route($name, $parameters);
    }
}

if (!function_exists('sanitize_svg_icon')) {
    function sanitize_svg_icon(?string $icon): string
    {
        if (empty($icon)) {
            return '';
        }
        $allowed = '<svg><path><g><circle><rect><ellipse><line><polyline><polygon><polyline><use><defs><clipPath><mask><linearGradient><radialGradient><stop><title><desc>';
        return strip_tags($icon, $allowed);
    }
}

if (!function_exists('clear_frontend_cache')) {
    function clear_frontend_cache(): void
    {
        $locale = app()->getLocale();
        $otherLocale = $locale === 'ar' ? 'en' : 'ar';
        $locales = [$locale, $otherLocale];

        // HomeController keys: home.{model}.{locale}
        // ServiceController: services.all.{locale}
        // SolutionController: solutions.all.{locale}
        // BlogController: blog.categories.{locale}
        $keys = [];
        foreach ($locales as $l) {
            $keys[] = "home.services.{$l}";
            $keys[] = "home.solutions.{$l}";
            $keys[] = "home.clients.{$l}";
            $keys[] = "home.partners.{$l}";
            $keys[] = "home.posts.{$l}";
            $keys[] = "services.all.{$l}";
            $keys[] = "solutions.all.{$l}";
            $keys[] = "blog.categories.{$l}";
            $keys[] = "courses.all.{$l}";
        }

        foreach ($keys as $key) {
            Illuminate\Support\Facades\Cache::forget($key);
        }
    }
}

if (!function_exists('upload_optimized_image')) {
    function upload_optimized_image(\Illuminate\Http\UploadedFile $file, string $directory, int $maxWidth = 1920, int $quality = 85): string
    {
        if (!extension_loaded('gd')) {
            return $file->store($directory, 'public');
        }

        $image = null;
        $mime = $file->getMimeType();

        if ($mime === 'image/jpeg' || $mime === 'image/jpg') {
            $image = @imagecreatefromjpeg($file->getRealPath());
        } elseif ($mime === 'image/png') {
            $image = @imagecreatefrompng($file->getRealPath());
            imagepalettetotruecolor($image);
        } elseif ($mime === 'image/webp') {
            $image = @imagecreatefromwebp($file->getRealPath());
        } elseif ($mime === 'image/gif') {
            $image = @imagecreatefromgif($file->getRealPath());
        } elseif ($mime === 'image/svg+xml') {
            $path = $file->store($directory, 'public');
            return $path;
        }

        if (!$image) {
            return $file->store($directory, 'public');
        }

        $origW = imagesx($image);
        $origH = imagesy($image);

        if ($origW > $maxWidth) {
            $ratio = $maxWidth / $origW;
            $newW = $maxWidth;
            $newH = (int) round($origH * $ratio);
            $resized = imagecreatetruecolor($newW, $newH);
            imagecopyresampled($resized, $image, 0, 0, 0, 0, $newW, $newH, $origW, $origH);
            imagedestroy($image);
            $image = $resized;
        }

        $filename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $filename = preg_replace('/[^a-zA-Z0-9_-]/u', '', $filename);
        $filename = substr($filename, 0, 40) . '_' . time() . '.webp';

        $storagePath = storage_path('app/public/' . $directory);
        if (!is_dir($storagePath)) {
            mkdir($storagePath, 0755, true);
        }

        $fullPath = $storagePath . '/' . $filename;
        imagewebp($image, $fullPath, $quality);
        imagedestroy($image);

        return $directory . '/' . $filename;
    }
}
