<?php

namespace App\Services;

class SimplePdfWriter
{
    private array $pages = [];

    private float $width;

    private float $height;

    public function __construct(float $width = 842.0, float $height = 595.0)
    {
        $this->width = $width;
        $this->height = $height;
        $this->addPage();
    }

    public function addPage(): void
    {
        $this->pages[] = '';
    }

    public function pageCount(): int
    {
        return count($this->pages);
    }

    public function width(): float
    {
        return $this->width;
    }

    public function height(): float
    {
        return $this->height;
    }

    public function text(float $x, float $yFromTop, string $text, float $size = 10, bool $bold = false): void
    {
        $text = $this->sanitize($text);
        if ($text === '') {
            return;
        }

        $y = $this->height - $yFromTop;
        $font = $bold ? '/F2' : '/F1';
        $escaped = $this->escape($text);

        $this->pages[array_key_last($this->pages)] .=
            "BT {$font} {$size} Tf 1 0 0 1 " . round($x, 2) . ' ' . round($y, 2) . " Tm ({$escaped}) Tj ET\n";
    }

    public function line(float $x1, float $y1FromTop, float $x2, float $y2FromTop, float $lineWidth = 0.5): void
    {
        $this->pages[array_key_last($this->pages)] .=
            round($lineWidth, 2) . " w " . round($x1, 2) . ' ' . round($this->height - $y1FromTop, 2) .
            ' m ' . round($x2, 2) . ' ' . round($this->height - $y2FromTop, 2) . " l S\n";
    }

    public function output(): string
    {
        $objects = [];
        $objects[1] = '<< /Type /Catalog /Pages 2 0 R >>';
        $objects[3] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>';
        $objects[4] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >>';

        $kids = [];
        $nextId = 5;

        foreach ($this->pages as $stream) {
            $pageId = $nextId++;
            $contentId = $nextId++;

            $kids[] = "{$pageId} 0 R";
            $objects[$pageId] = '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 '
                . round($this->width, 2) . ' ' . round($this->height, 2)
                . '] /Resources << /Font << /F1 3 0 R /F2 4 0 R >> >> /Contents ' . $contentId . ' 0 R >>';
            $objects[$contentId] = '<< /Length ' . strlen($stream) . " >>\nstream\n" . $stream . "endstream";
        }

        $objects[2] = '<< /Type /Pages /Kids [' . implode(' ', $kids) . '] /Count ' . count($kids) . ' >>';

        ksort($objects);

        $pdf = "%PDF-1.4\n";
        $offsets = [];

        foreach ($objects as $id => $body) {
            $offsets[$id] = strlen($pdf);
            $pdf .= "{$id} 0 obj\n{$body}\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $maxId = max(array_keys($objects));

        $pdf .= "xref\n0 " . ($maxId + 1) . "\n";
        $pdf .= "0000000000 65535 f \n";
        for ($i = 1; $i <= $maxId; $i++) {
            $pdf .= str_pad((string) ($offsets[$i] ?? 0), 10, '0', STR_PAD_LEFT) . " 00000 n \n";
        }

        $pdf .= "trailer\n<< /Size " . ($maxId + 1) . " /Root 1 0 R >>\nstartxref\n{$xrefOffset}\n%%EOF";

        return $pdf;
    }

    private function sanitize(string $text): string
    {
        $text = str_replace(["\r", "\n", "\t"], ' ', $text);
        $text = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text) ?: $text;

        return trim(preg_replace('/[^\x20-\x7E]/', '', $text) ?? '');
    }

    private function escape(string $text): string
    {
        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $text);
    }
}
