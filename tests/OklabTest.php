<?php

use Spatie\Color\Color;
use Spatie\Color\Exceptions\InvalidColorValue;
use Spatie\Color\Factory;
use Spatie\Color\Oklab;
use Spatie\Color\Oklch;
use Spatie\Color\Rgb;

it('is initializable', function () {
    $oklab = new Oklab(0.637, 0.214, 0.101);

    expect($oklab)->toBeInstanceOf(Oklab::class)
        ->and($oklab->lightness())->toBe(0.637)
        ->and($oklab->a())->toBe(0.214)
        ->and($oklab->b())->toBe(0.101);
});

it('cant be initialized with a negative lightness', function () {
    new Oklab(-0.1, 0.214, 0.101);
})->throws(InvalidColorValue::class);

it('cant be initialized with a lightness higher than 1', function () {
    new Oklab(63.7, 0.214, 0.101);
})->throws(InvalidColorValue::class);

it('can be created from a string', function (string $string, float $lightness, float $a, float $b) {
    $oklab = Oklab::fromString($string);

    expect($oklab)->toBeInstanceOf(Oklab::class)
        ->and($oklab->lightness())->toEqualWithDelta($lightness, 1e-12)
        ->and($oklab->a())->toEqualWithDelta($a, 1e-12)
        ->and($oklab->b())->toEqualWithDelta($b, 1e-12);
})->with([
    'numbers' => ['oklab(0.637 0.214 0.101)', 0.637, 0.214, 0.101],
    'lightness as a percentage' => ['oklab(63.7% 0.214 0.101)', 0.637, 0.214, 0.101],
    'a and b as a percentage of 0.4' => ['oklab(63.7% 50% -100%)', 0.637, 0.2, -0.4],
    'negative values' => ['oklab(63.7% -0.214 -.101)', 0.637, -0.214, -0.101],
    'upper case' => ['OKLAB(63.7% 0.214 0.101)', 0.637, 0.214, 0.101],
    'spaces' => ['  oklab(  63.7%  0.214  0.101  )  ', 0.637, 0.214, 0.101],
    'missing values' => ['oklab(63.7% none none)', 0.637, 0.0, 0.0],
    'scientific notation' => ['oklab(50% 1.5e-2 -3e-8)', 0.5, 0.015, -0.00000003],
    'positive exponent' => ['oklab(5e1% 1e1% -5e+1%)', 0.5, 0.04, -0.2],
    'positive exponent with leading zeros' => ['oklab(5e+001% 1e001% 0)', 0.5, 0.04, 0.0],
    'lightness too high' => ['oklab(120% 0.1 0.1)', 1.0, 0.1, 0.1],
    'lightness too low' => ['oklab(-20% 0.1 0.1)', 0.0, 0.1, 0.1],
]);

it('cant be created from malformed string', function (string $string) {
    Oklab::fromString($string);
})->with([
    'empty' => [''],
    'no values' => ['oklab()'],
    'missing value' => ['oklab(63.7% 0.214)'],
    'too many values' => ['oklab(63.7% 0.214 0.101 1)'],
    'missing parenthesis' => ['oklab(63.7% 0.214 0.101'],
    'text around' => ['abc oklab(63.7% 0.214 0.101) abc'],
    'commas' => ['oklab(63.7%, 0.214, 0.101)'],
    'alpha' => ['oklab(63.7% 0.214 0.101 / 0.5)'],
    'degrees' => ['oklab(63.7% 0.214 25deg)'],
    'words' => ['oklab(red green blue)'],
    'other color space' => ['oklch(63.7% 0.214 0.101)'],
    'exponent without digits' => ['oklab(5e% 0.214 0.101)'],
    'infinite value' => ['oklab(63.7% 1e999 0.101)'],
])->throws(InvalidColorValue::class);

it('can be casted to a string', function (Oklab $oklab, string $string) {
    expect((string) $oklab)->toBe($string);
})->with([
    [new Oklab(0.637, 0.214, 0.101), 'oklab(63.7% 0.214 0.101)'],
    [new Oklab(1, 0, 0), 'oklab(100% 0 0)'],
    [new Oklab(0.5, -0.0000001, 0.0000001), 'oklab(50% 0 0)'],
    [new Oklab(0.123456, -0.1234567, 0.1), 'oklab(12.35% -0.12346 0.1)'],
]);

it('can be created from every other color', function (Color $color) {
    expect((string) $color->toOklab())->toBe('oklab(68.08% -0.0535 -0.16495)');
})->with('blue_in_every_format');

it('has no a and b for greys', function (string $hex, string $string) {
    $oklab = Factory::fromString($hex)->toOklab();

    expect($oklab->a())->toBe(0.0)
        ->and($oklab->b())->toBe(0.0)
        ->and((string) $oklab)->toBe($string);
})->with([
    ['#ffffff', 'oklab(100% 0 0)'],
    ['#808080', 'oklab(59.99% 0 0)'],
    ['#010101', 'oklab(6.72% 0 0)'],
    ['#000000', 'oklab(0% 0 0)'],
]);

it('keeps the rgb value when its string is parsed again', function () {
    $changed = [];

    foreach (range(0, 255, 15) as $red) {
        foreach (range(0, 255, 15) as $green) {
            foreach (range(0, 255, 15) as $blue) {
                $rgb = new Rgb($red, $green, $blue);
                $parsed = Oklab::fromString((string) $rgb->toOklab());

                if ((string) $parsed->toRgb() !== (string) $rgb) {
                    $changed[] = (string) $rgb;
                }
            }
        }
    }

    expect($changed)->toBe([]);
});

it('clips colors outside sRGB per channel', function () {
    expect((string) (new Oklab(0.7, -0.34641, 0.2))->toRgb())->toBe('rgb(0,214,0)');
});

it('can be converted to oklab', function () {
    $oklab = new Oklab(0.637, 0.214, 0.101);

    expect($oklab->toOklab())->toEqual($oklab)
        ->and($oklab->toOklab())->not->toBe($oklab);
});

it('can be converted to oklch', function (string $oklab, string $oklch) {
    expect((string) Oklab::fromString($oklab)->toOklch())->toBe($oklch);
})->with([
    'positive a and b' => ['oklab(50% 0.1 0.1)', 'oklch(50% 0.14142 45)'],
    'negative a' => ['oklab(50% -0.1 0.1)', 'oklch(50% 0.14142 135)'],
    'negative b' => ['oklab(50% 0.1 -0.1)', 'oklch(50% 0.14142 315)'],
    'grey' => ['oklab(50% 0 0)', 'oklch(50% 0 0)'],
    'negative zero' => ['oklab(50% -0 -0)', 'oklch(50% 0 0)'],
    'grey with rounding noise' => ['oklab(50% 1e-8 3.7e-8)', 'oklch(50% 0 0)'],
]);

it('can be converted to oklch as an object', function () {
    expect((new Oklab(0.637, 0.214, 0.101))->toOklch())->toBeInstanceOf(Oklch::class);
});

it('can be converted to CIELab', function () {
    $oklab = new Oklab(0.637, 0.21421, 0.1014);

    expect((string) $oklab->toCIELab())->toBe('CIELab(54.63,74.41,47.1)');
});

it('can be converted to cmyk', function () {
    $oklab = new Oklab(0.637, 0.21421, 0.1014);
    $cmyk = $oklab->toCmyk();

    expect($cmyk->red())->toBe(251)
        ->and($cmyk->green())->toBe(44)
        ->and($cmyk->blue())->toBe(54);
});

it('can be converted to rgb', function () {
    $oklab = new Oklab(0.637, 0.21421, 0.1014);
    $rgb = $oklab->toRgb();

    expect($rgb->red())->toBe(251)
        ->and($rgb->green())->toBe(44)
        ->and($rgb->blue())->toBe(54)
        ->and($oklab->red())->toBe(251)
        ->and($oklab->green())->toBe(44)
        ->and($oklab->blue())->toBe(54);
});

it('can be converted to rgba with a specific alpha value', function () {
    $oklab = new Oklab(0.637, 0.21421, 0.1014);

    expect((string) $oklab->toRgba())->toBe('rgba(251,44,54,1.00)')
        ->and((string) $oklab->toRgba(0.5))->toBe('rgba(251,44,54,0.50)');
});

it('can be converted to argb with a specific alpha value', function () {
    $oklab = new Oklab(0.637, 0.21421, 0.1014);

    expect((string) $oklab->toArgb())->toBe('argb(1.00,251,44,54)')
        ->and((string) $oklab->toArgb(0.5))->toBe('argb(0.50,251,44,54)');
});

it('can be converted to hex with a specific alpha value', function () {
    $oklab = new Oklab(0.637, 0.21421, 0.1014);

    expect((string) $oklab->toHex())->toBe('#fb2c36')
        ->and((string) $oklab->toHex('80'))->toBe('#fb2c3680');
});

it('can be converted to hsb', function () {
    $oklab = new Oklab(0.637, 0.21421, 0.1014);
    $hsb = $oklab->toHsb();

    expect($hsb->red())->toBe(251)
        ->and($hsb->green())->toBe(44)
        ->and($hsb->blue())->toBe(54);
});

it('can be converted to hsl', function () {
    $oklab = new Oklab(0.637, 0.21421, 0.1014);
    $hsl = $oklab->toHsl();

    expect($hsl->red())->toBe(251)
        ->and($hsl->green())->toBe(44)
        ->and($hsl->blue())->toBe(54);
});

it('can be converted to hsla with a specific alpha value', function () {
    $oklab = new Oklab(0.637, 0.21421, 0.1014);
    $hsla = $oklab->toHsla(0.5);

    expect($hsla->red())->toBe(251)
        ->and($hsla->green())->toBe(44)
        ->and($hsla->blue())->toBe(54)
        ->and($hsla->alpha())->toBe(0.5)
        ->and($oklab->toHsla()->alpha())->toBe(1.0);
});

it('can be converted to xyz', function () {
    $oklab = new Oklab(0.637, 0.21421, 0.1014);

    expect((string) $oklab->toXyz())->toBe('xyz(41.3502,22.5769,5.6684)');
});
