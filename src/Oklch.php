<?php

namespace Spatie\Color;

class Oklch implements Color
{
    public function __construct(
        protected float $lightness,
        protected float $chroma,
        protected float $hue,
    ) {
        Validate::oklchValue($lightness, 'lightness');
        Validate::oklchValue($chroma, 'chroma');
    }

    public static function fromString(string $string): static
    {
        Validate::oklchColorString($string);

        $matches = null;
        preg_match('/\(\s*(\S+)\s+(\S+)\s+([^\s)]+)/', $string, $matches);

        // CSS clamps the lightness and a negative chroma, and 100% is a chroma of 0.4.
        return new static(
            max(0, min(Convert::cssValueToFloat($matches[1], 1), 1)),
            max(0, Convert::cssValueToFloat($matches[2], 0.4)),
            (float) $matches[3],
        );
    }

    public function lightness(): float
    {
        return $this->lightness;
    }

    public function chroma(): float
    {
        return $this->chroma;
    }

    public function hue(): float
    {
        return $this->hue;
    }

    public function red(): int
    {
        return $this->toRgb()->red();
    }

    public function green(): int
    {
        return $this->toRgb()->green();
    }

    public function blue(): int
    {
        return $this->toRgb()->blue();
    }

    public function toCIELab(): CIELab
    {
        return $this->toRgb()->toCIELab();
    }

    public function toCmyk(): Cmyk
    {
        return $this->toRgb()->toCmyk();
    }

    public function toHex(?string $alpha = null): Hex
    {
        return $this->toRgb()->toHex($alpha ?? 'ff');
    }

    public function toHsb(): Hsb
    {
        return $this->toRgb()->toHsb();
    }

    public function toHsl(): Hsl
    {
        return $this->toRgb()->toHsl();
    }

    public function toHsla(?float $alpha = null): Hsla
    {
        return $this->toRgb()->toHsla($alpha ?? 1.0);
    }

    public function toRgb(): Rgb
    {
        return $this->toOklab()->toRgb();
    }

    public function toArgb(?float $alpha = null): Argb
    {
        return $this->toRgb()->toArgb($alpha ?? 1.0);
    }

    public function toRgba(?float $alpha = null): Rgba
    {
        return $this->toRgb()->toRgba($alpha ?? 1.0);
    }

    public function toOklab(): Oklab
    {
        [$lightness, $a, $b] = Convert::oklchValueToOklab(
            $this->lightness,
            $this->chroma,
            $this->hue
        );

        return new Oklab($lightness, $a, $b);
    }

    public function toOklch(): self
    {
        return new self($this->lightness, $this->chroma, $this->hue);
    }

    public function toXyz(): Xyz
    {
        return $this->toRgb()->toXyz();
    }

    public function __toString(): string
    {
        $lightness = Convert::floatToCssNumber($this->lightness * 100, 2);
        $chroma = Convert::floatToCssNumber($this->chroma, 5);
        $hue = Convert::floatToCssNumber($this->hue, 3);

        return "oklch({$lightness}% {$chroma} {$hue})";
    }
}
