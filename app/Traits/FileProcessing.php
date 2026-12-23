<?php

namespace App\Traits;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

trait FileProcessing
{
    public function makeDirectory($path)
    {
        //Check if the directory already exists
        if (! File::isDirectory($path)) {
            dd('true');
        }
    }

    public static function downloadFileFromUrl($str, $type)
    {
        $filesData = [];

        foreach (explode(', ', (string) $str) as $url) {
            $url = trim($url);

            if (! Str::isUrl($url)) {
                continue;
            }

            $fileName = basename(parse_url($url, PHP_URL_PATH) ?: $url);
            $path = 'images/'.$type.'/'.$fileName;

            if (Storage::disk('public')->exists($path)) {
                $filesData[] = [
                    'path' => $path,
                    'name' => $fileName,
                ];

                continue;
            }

            try {
                $response = Http::timeout(20)
                    ->withHeaders(['User-Agent' => 'Mozilla/5.0'])
                    ->get($url);

                if (! $response->successful() || $response->body() === '') {
                    Log::warning('Import image download failed.', [
                        'url' => $url,
                        'status' => $response->status(),
                    ]);

                    continue;
                }

                Storage::disk('public')->put($path, $response->body());
            } catch (\Throwable $e) {
                Log::warning('Import image download failed.', [
                    'url' => $url,
                    'error' => $e->getMessage(),
                ]);

                continue;
            }

            $filesData[] = [
                'path' => $path,
                'name' => $fileName,
            ];
        }

        return $filesData;
    }
}
