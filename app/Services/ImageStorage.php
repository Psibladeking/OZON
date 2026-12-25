<?php
declare(strict_types=1);

namespace App\Services;

final class ImageStorage
{
    private const MAX_BYTES = 5 * 1024 * 1024;
    private const MAX_PIXELS = 8_000_000;
    private const TYPES = ['image/jpeg', 'image/png', 'image/webp'];

    public function __construct(private string $directory) {}

    public function store(array $file): string
    {
        if (($file['error'] ?? null) !== UPLOAD_ERR_OK || !is_string($file['tmp_name'] ?? null)
            || !is_uploaded_file($file['tmp_name'])) {
            throw new \InvalidArgumentException('Выберите изображение.');
        }
        $tmp = $file['tmp_name'];
        $size = filesize($tmp);
        if ($size === false || $size < 1 || $size > self::MAX_BYTES) {
            throw new \InvalidArgumentException('Изображение должно быть не больше 5 МБ.');
        }
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($tmp);
        $dimensions = @getimagesize($tmp);
        if (!in_array($mime, self::TYPES, true) || !$dimensions || ($dimensions['mime'] ?? '') !== $mime
            || $dimensions[0] < 1 || $dimensions[1] < 1 || $dimensions[0] > 4096 || $dimensions[1] > 4096
            || $dimensions[0] * $dimensions[1] > self::MAX_PIXELS) {
            throw new \InvalidArgumentException('Допустимы JPG, PNG и WebP, до 4096×4096 и 8 Мп.');
        }
        $data = file_get_contents($tmp);
        if ($data === false) {
            throw new \RuntimeException('Cannot read image');
        }
        $image = @imagecreatefromstring($data);
        unset($data);
        if ($image === false) {
            throw new \InvalidArgumentException('Не удалось декодировать изображение.');
        }
        // Перекодируем изображение, не используем имя/расширение клиента.
        // Публичный webroot не содержит загруженные файлы.
        $filename = bin2hex(random_bytes(16)) . '.png';
        $destination = $this->directory . '/' . $filename;
        $output = @fopen($destination, 'xb');
        if ($output === false) {
            imagedestroy($image);
            throw new \RuntimeException('Cannot write image');
        }
        try {
            imagesavealpha($image, true);
            if (!imagepng($image, $output, 6)) {
                throw new \RuntimeException('Cannot encode image');
            }
        } catch (\Throwable $e) {
            fclose($output);
            imagedestroy($image);
            @unlink($destination);
            throw $e;
        }
        fclose($output);
        imagedestroy($image);
        @chmod($destination, 0640);
        return $filename;
    }

    public function remove(string $filename): void
    {
        if (preg_match('/^[a-f0-9]{32}\.png$/D', $filename)) {
            @unlink($this->directory . '/' . $filename);
        }
    }

    public function resolve(string $filename): array
    {
        // Разрешены только наши имена и имена старых загруженных изображений.
        $allowed = preg_match('/^(?:[a-f0-9]{32}|prod_[a-f0-9]+\.[0-9]+)\.(?:png|jpe?g|webp)$/iD', $filename) === 1;
        $path = $allowed ? $this->directory . '/' . $filename : $this->directory . '/no-image.png';
        if (!is_file($path) || is_link($path)) {
            $path = $this->directory . '/no-image.png';
        }
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($path);
        if (!in_array($mime, self::TYPES, true)) {
            $path = $this->directory . '/no-image.png';
            $mime = 'image/png';
        }
        return ['path' => $path, 'mime' => $mime];
    }
}
