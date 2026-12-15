<?php

declare(strict_types=1);

namespace App\Utils;

final class PhotoUploadService
{
    private const MAX_FILE_SIZE = 5242880;

    public function __construct(private string $uploadDirectory)
    {
    }

    /**
     * @param array<string, mixed>|null $upload
     * @param array<int, string> $retainedPhotos
     * @return array{photos: array<int, string>, uploaded: array<int, string>, errors: array<int, string>}
     */
    public function process(?array $upload, int $minimumPhotos, array $retainedPhotos = []): array
    {
        $photos = array_values($retainedPhotos);
        $uploaded = [];
        $errors = [];

        if ($upload !== null) {
            $names = $upload['name'] ?? [];
            $names = is_array($names) ? $names : [$names];

            foreach ($names as $key => $name) {
                if (!is_string($name) || $name === '') {
                    continue;
                }

                $errorCode = $this->fieldValue($upload['error'] ?? null, $key);
                if ($errorCode === UPLOAD_ERR_NO_FILE) {
                    continue;
                }
                if ($errorCode !== UPLOAD_ERR_OK) {
                    $errors[] = 'Une photo n’a pas pu être téléversée.';
                    continue;
                }

                $temporaryPath = $this->fieldValue($upload['tmp_name'] ?? null, $key);
                $size = $this->fieldValue($upload['size'] ?? null, $key);
                if (!is_string($temporaryPath) || !is_int($size) || $size < 1 || $size > self::MAX_FILE_SIZE) {
                    $errors[] = 'Chaque photo doit peser au maximum 5 Mo.';
                    continue;
                }

                $fileInfo = new \finfo(FILEINFO_MIME_TYPE);
                $mimeType = $fileInfo->file($temporaryPath);
                $extensions = [
                    'image/jpeg' => 'jpg',
                    'image/png' => 'png',
                    'image/webp' => 'webp',
                ];
                if (!is_string($mimeType) || !isset($extensions[$mimeType]) || @getimagesize($temporaryPath) === false) {
                    $errors[] = 'Formats acceptés : JPEG, PNG et WebP.';
                    continue;
                }

                if (!is_dir($this->uploadDirectory) && !mkdir($this->uploadDirectory, 0755, true) && !is_dir($this->uploadDirectory)) {
                    $errors[] = 'Le dossier de téléversement est indisponible.';
                    break;
                }

                $filename = bin2hex(random_bytes(16)) . '.' . $extensions[$mimeType];
                if (!move_uploaded_file($temporaryPath, $this->uploadDirectory . DIRECTORY_SEPARATOR . $filename)) {
                    $errors[] = 'Une photo n’a pas pu être enregistrée.';
                    continue;
                }

                $relativePath = 'uploads/' . $filename;
                $photos[] = $relativePath;
                $uploaded[] = $relativePath;
            }
        }

        if (count($photos) < $minimumPhotos) {
            $errors[] = sprintf('Au moins %d photos sont obligatoires.', $minimumPhotos);
        }

        if ($errors !== []) {
            $this->removeFiles($uploaded);
            $uploaded = [];
            $photos = array_values($retainedPhotos);
        }

        return [
            'photos' => $photos,
            'uploaded' => $uploaded,
            'errors' => array_values(array_unique($errors)),
        ];
    }

    /** @param array<int, string> $paths */
    public function removeFiles(array $paths): void
    {
        foreach ($paths as $path) {
            if (strpos($path, 'uploads/') !== 0 || basename($path) !== substr($path, strlen('uploads/'))) {
                continue;
            }

            $fullPath = $this->uploadDirectory . DIRECTORY_SEPARATOR . basename($path);
            if (is_file($fullPath)) {
                unlink($fullPath);
            }
        }
    }

    private function fieldValue(mixed $value, int|string $key): mixed
    {
        return is_array($value) ? ($value[$key] ?? null) : $value;
    }
}