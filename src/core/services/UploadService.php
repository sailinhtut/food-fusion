<?php

class UploadService
{
    public static function uploadFile(array $file, string $subDir = '')
    {
        if (!self::isValidFile($file)) {
            return false;
        }

        $baseUploadPath = config('upload.upload_path', '/media');
        $baseUploadPath = rtrim($baseUploadPath, '/') . '/';

        if ($subDir !== '') {
            $subDir = trim($subDir, '/');
            $baseUploadPath .= $subDir . '/';
        }

        $uploadPath = $_SERVER['DOCUMENT_ROOT'] . $baseUploadPath;

        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }

        $extension  = pathinfo($file['name'], PATHINFO_EXTENSION);
        $randomName = bin2hex(random_bytes(16));
        $fileName   = $randomName . '.' . $extension;

        $targetFile = $uploadPath . $fileName;

        if (move_uploaded_file($file['tmp_name'], $targetFile)) {
            return 'media/' . trim($subDir, '/') . "/" . $fileName;
        }

        return false;
    }

    public static function deleteFile(string $file_path)
    {
        $baseUploadPath = config('upload.upload_path', '/media');
        $baseUploadPath = $_SERVER['DOCUMENT_ROOT'] . "/" . trim($baseUploadPath, '/') . '/';

        if (str_starts_with($file_path, '/media/')) {
            $file_path = substr($file_path, strlen('/media/'));
        } elseif (str_starts_with($file_path, 'media/')) {
            $file_path = substr($file_path, strlen('media/'));
        }

        $targetFile = $baseUploadPath . $file_path;

        if (file_exists($targetFile)) {
            @unlink($targetFile);
        }
    }



    private static function isValidFile(array $file): bool
    {
        if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
            return false;
        }

        $allowedTypes = config('upload.allowed_types', ['image/jpeg', 'image/png', 'application/pdf']);
        $maxSize      = config('upload.max_size', 5000000);

        // if (!in_array($file['type'], $allowedTypes)) {
        //     return false;
        // }

        // if ($file['size'] > $maxSize) {
        //     return false;
        // }

        return true;
    }
}
