<?php

namespace Spatie\Color;

class Oklab implements Color
{
    public function __construct(
        protected float $lightness,
        protected float $a,
        protected float $b,
    ) {
        Validate::oklabLightness($lightness);
    }

    public static function fromString(string $string): static
    {
        Validate::oklabColorString($string);

        $matches = null;
        preg_match('/\(\s*(\S+)\s+(\S+)\s+([^\s)]+)/', $string, $matches);

        // CSS clamps the lightness, and 100% is 0.4 for `a` and `b`.
        return new static(
            max(0, min(Convert::cssValueToFloat($matches[1], 1), 1)),
            Convert::cssValueToFloat($matches[2], 0.4),
            Convert::cssValueToFloat($matches[3], 0.4),
        );
    }

    public function lightness(): float
    {
        return $this->lightness;
    }

    public function a(): float
    {
        return $this->a;
    }

    public function b(): float
    {
        return $this->b;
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
        [$red, $green, $blue] = Convert::oklabValueToRgb(
            $this->lightness,
            $this->a,
            $this->b
        );

        return new Rgb($red, $green, $blue);
    }

    public function toArgb(?float $alpha = null): Argb
    {
        return $this->toRgb()->toArgb($alpha ?? 1.0);
    }

    public function toRgba(?float $alpha = null): Rgba
    {
        return $this->toRgb()->toRgba($alpha ?? 1.0);
    }

    public function toOklab(): self
    {
        return new self($this->lightness, $this->a, $this->b);
    }

    public function toOklch(): Oklch
    {
        [$lightness, $chroma, $hue] = Convert::oklabValueToOklch(
            $this->lightness,
            $this->a,
            $this->b
        );

        return new Oklch($lightness, $chroma, $hue);
    }

    public function toXyz(): Xyz
    {
        return $this->toRgb()->toXyz();
    }

    public function __toString(): string
    {
        $lightness = Convert::floatToCssNumber($this->lightness * 100, 2);
        $a = Convert::floatToCssNumber($this->a, 5);
        $b = Convert::floatToCssNumber($this->b, 5);

        return "oklab({$lightness}% {$a} {$b})";
    }
}
