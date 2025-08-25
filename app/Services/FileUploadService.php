<?php
namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class FileUploadService
{
    protected $imageManager;

    public function __construct()
    {
        $this->imageManager = new ImageManager(new Driver());
    }

    public function upload(UploadedFile $file, $directory = 'uploads', $resize = true)
    {
        $filename = $this->generateFilename($file);
        $path = $directory . '/' . $filename;

        if ($resize && $this->isImage($file)) {
            $image = $this->imageManager->read($file->getPathname());
            
            // Resize if image is too large
            if ($image->width() > 1200 || $image->height() > 1200) {
                $image->scaleDown(1200, 1200);
            }

            // Compress image
            $encodedImage = $image->toJpeg(85);
            Storage::disk('public')->put($path, $encodedImage);
        } else {
            Storage::disk('public')->putFileAs($directory, $file, $filename);
        }

        return $path;
    }

    protected function generateFilename(UploadedFile $file)
    {
        return time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
    }

    protected function isImage(UploadedFile $file)
    {
        return in_array($file->getClientOriginalExtension(), ['jpg', 'jpeg', 'png', 'gif', 'webp']);
    }

    public function delete($path)
    {
        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
            return true;
        }
        return false;
    }
}