<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Throwable;

class FileContentExtractor
{
    /**
     * Extrait le contenu textuel d'un fichier uploadé (limité à 500 Ko de texte pour la performance).
     */
    public static function extract(UploadedFile $file, int $maxLength = 500000): ?string
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $path = $file->getRealPath();

        if (! $path || ! file_exists($path)) {
            return null;
        }

        try {
            $rawText = match ($extension) {
                'csv', 'txt' => file_get_contents($path),
                'json' => self::extractFromJson($path),
                'xlsx', 'xls' => self::extractFromExcel($path),
                default => null,
            };

            if (! $rawText) {
                return null;
            }

            // Nettoyage des caractères nuls, tabulations et espaces multiples
            $clean = preg_replace('/[\x00-\x1F\x7F]+/u', ' ', $rawText);
            $clean = preg_replace('/\s+/', ' ', trim((string) $clean));

            return mb_substr($clean, 0, $maxLength);
        } catch (Throwable) {
            return null;
        }
    }

    private static function extractFromJson(string $path): ?string
    {
        $content = file_get_contents($path);
        $decoded = json_decode((string) $content, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return $content;
        }

        $values = [];
        array_walk_recursive($decoded, function ($val, $key) use (&$values) {
            if (is_scalar($val)) {
                $values[] = "{$key}: {$val}";
            }
        });

        return implode(' | ', $values);
    }

    private static function extractFromExcel(string $path): ?string
    {
        // Si PhpSpreadsheet est installé dans votre projet
        if (class_exists(\PhpOffice\PhpSpreadsheet\IOFactory::class)) {
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($path);
            $lines = [];
            foreach ($spreadsheet->getAllSheets() as $sheet) {
                foreach ($sheet->toArray() as $row) {
                    $lines[] = implode(' ', array_filter($row, fn ($v) => $v !== null && $v !== ''));
                }
            }
            return implode(' | ', $lines);
        }

        return null;
    }
}
