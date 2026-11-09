<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Activity;
use Carbon\Carbon;
use GdImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Throwable;

class AdminActivityController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'place' => ['required', 'string', 'max:255'],
            'activity_date' => ['required', 'string', 'max:100'],
            'caption' => ['required', 'string', 'max:2000'],
            'image' => ['required', 'image', 'mimes:jpeg,png,webp,jpg', 'max:5120'],
        ]);

        $formattedDate = $this->formatDateString((string) $validated['activity_date']);

        /** @var UploadedFile $uploadedFile */
        $uploadedFile = $request->file('image');
        $imagePath = $this->processAndSaveImage($uploadedFile);

        Activity::query()->create([
            'title' => trim((string) $validated['title']),
            'place' => trim((string) $validated['place']),
            'activity_date' => $formattedDate,
            'caption' => trim((string) $validated['caption']),
            'image_path' => $imagePath,
            'is_active' => true,
            'sort_order' => 0,
        ]);

        return redirect()
            ->route('admin.dashboard', ['tab' => 'gallery'])
            ->with('status', 'Dokumentasi kegiatan berhasil ditambahkan ke galeri.');
    }

    public function destroy(Activity $activity): RedirectResponse
    {
        $imagePath = (string) $activity->image_path;

        if (str_starts_with($imagePath, 'images/activities/')) {
            $fullPath = public_path($imagePath);
            if (is_file($fullPath)) {
                @unlink($fullPath);
            }
        }

        $activity->delete();

        return redirect()
            ->route('admin.dashboard', ['tab' => 'gallery'])
            ->with('status', 'Dokumentasi kegiatan berhasil dihapus.');
    }

    /**
     * Parse date string into friendly Indonesian format if feasible (e.g. "2026-09-24" -> "24 September 2026").
     */
    private function formatDateString(string $rawDate): string
    {
        $trimmed = trim($rawDate);

        try {
            if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $trimmed)) {
                return Carbon::createFromFormat('Y-m-d', $trimmed)
                    ->locale('id')
                    ->translatedFormat('d F Y');
            }
        } catch (Throwable) {
            // fallback to original string
        }

        return $trimmed;
    }

    /**
     * Convert and resize uploaded image to WebP format for optimal loading performance.
     */
    private function processAndSaveImage(UploadedFile $file): string
    {
        $destinationDir = public_path('images/activities');
        if (! is_dir($destinationDir)) {
            mkdir($destinationDir, 0755, true);
        }

        $fileName = 'act_'.now()->format('Ymd_His').'_'.Str::random(8).'.webp';
        $fullTargetPath = $destinationDir.DIRECTORY_SEPARATOR.$fileName;

        $sourcePath = $file->getRealPath();
        $sourceImage = null;

        if (function_exists('imagecreatefromstring') && $sourcePath !== false) {
            $fileData = @file_get_contents($sourcePath);
            if ($fileData !== false) {
                $sourceImage = @imagecreatefromstring($fileData);
            }
        }

        if ($sourceImage instanceof GdImage) {
            $origWidth = imagesx($sourceImage);
            $origHeight = imagesy($sourceImage);
            $maxDimension = 1200;

            if ($origWidth > $maxDimension || $origHeight > $maxDimension) {
                $ratio = min($maxDimension / $origWidth, $maxDimension / $origHeight);
                $newWidth = (int) round($origWidth * $ratio);
                $newHeight = (int) round($origHeight * $ratio);

                $resized = imagecreatetruecolor($newWidth, $newHeight);
                if ($resized instanceof GdImage) {
                    imagealphablending($resized, false);
                    imagesavealpha($resized, true);
                    imagecopyresampled(
                        $resized,
                        $sourceImage,
                        0, 0, 0, 0,
                        $newWidth,
                        $newHeight,
                        $origWidth,
                        $origHeight
                    );
                    imagedestroy($sourceImage);
                    $sourceImage = $resized;
                }
            }

            if (function_exists('imagewebp')) {
                imagewebp($sourceImage, $fullTargetPath, 82);
                imagedestroy($sourceImage);

                return 'images/activities/'.$fileName;
            }

            imagedestroy($sourceImage);
        }

        // Fallback if GD conversion fails: move original file
        $fallbackExt = $file->getClientOriginalExtension() ?: 'webp';
        $fallbackName = 'act_'.now()->format('Ymd_His').'_'.Str::random(8).'.'.$fallbackExt;
        $file->move($destinationDir, $fallbackName);

        return 'images/activities/'.$fallbackName;
    }
}
