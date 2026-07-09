<?php
class Upload {
    // Subir y optimizar imagen (redimensionar y convertir a WebP)
    public static function image($fileField, $targetDir = PATH_UPLOADS, $maxWidth = 800, $maxHeight = 800) {
        if (!isset($_FILES[$fileField]) || $_FILES[$fileField]['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        $file = $_FILES[$fileField];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new Exception("Error al procesar la subida del archivo.");
        }

        if ($file['size'] > 5 * 1024 * 1024) {
            throw new Exception("La imagen excede el límite de tamaño permitido (5MB).");
        }

        $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
        $mimeType = mime_content_type($file['tmp_name']);
        if (!in_array($mimeType, $allowedTypes)) {
            throw new Exception("El archivo subido no es una imagen válida (JPG, PNG, GIF, WebP).");
        }

        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        switch ($mimeType) {
            case 'image/jpeg':
            case 'image/jpg':
                $srcImage = imagecreatefromjpeg($file['tmp_name']);
                break;
            case 'image/png':
                $srcImage = imagecreatefrompng($file['tmp_name']);
                imagealphablending($srcImage, true);
                imagesavealpha($srcImage, true);
                break;
            case 'image/gif':
                $srcImage = imagecreatefromgif($file['tmp_name']);
                break;
            case 'image/webp':
                $srcImage = @imagecreatefromwebp($file['tmp_name']);
                if (!$srcImage) {
                    $srcImage = imagecreatefromstring(file_get_contents($file['tmp_name']));
                }
                break;
            default:
                $srcImage = false;
        }

        if (!$srcImage) {
            throw new Exception("No se pudo cargar el formato de la imagen.");
        }

        $origWidth = imagesx($srcImage);
        $origHeight = imagesy($srcImage);

        $ratio = min($maxWidth / $origWidth, $maxHeight / $origHeight);
        if ($ratio < 1) {
            $newWidth = (int)($origWidth * $ratio);
            $newHeight = (int)($origHeight * $ratio);
        } else {
            $newWidth = $origWidth;
            $newHeight = $origHeight;
        }

        $dstImage = imagecreatetruecolor($newWidth, $newHeight);

        imagealphablending($dstImage, false);
        imagesavealpha($dstImage, true);

        imagecopyresampled($dstImage, $srcImage, 0, 0, 0, 0, $newWidth, $newHeight, $origWidth, $origHeight);

        $filename = uniqid('prod_', true) . '.webp';
        $targetPath = $targetDir . '/' . $filename;

        if (function_exists('imagewebp')) {
            imagewebp($dstImage, $targetPath, 80);
        } else {
            $filename = uniqid('prod_', true) . '.jpg';
            $targetPath = $targetDir . '/' . $filename;
            imagejpeg($dstImage, $targetPath, 85);
        }

        imagedestroy($srcImage);
        imagedestroy($dstImage);

        return $filename;
    }
}
