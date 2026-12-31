<?php

use Spatie\Color\Color;
use Spatie\Color\Exceptions\InvalidColorValue;
use Spatie\Color\Factory;
use Spatie\Color\Oklab;
use Spatie\Color\Oklch;
use Spatie\Color\Rgb;

it('is initializable', function () {
    $oklch = new Oklch(0.637, 0.237, 25.331);

    expect($oklch)->toBeInstanceOf(Oklch::class)
        ->and($oklch->lightness())->toBe(0.637)
        ->and($oklch->chroma())->toBe(0.237)
        ->and($oklch->hue())->toBe(25.331);
});

it('cant be initialized with a negative lightness', function () {
    new Oklch(-0.1, 0.237, 25.331);
})->throws(InvalidColorValue::class);

it('cant be initialized with a lightness higher than 1', function () {
    new Oklch(63.7, 0.237, 25.331);
})->throws(InvalidColorValue::class);

it('cant be initialized with a negative chroma', function () {
    new Oklch(0.637, -0.1, 25.331);
})->throws(InvalidColorValue::class);

it('can be created from a string', function (string $string, float $lightness, float $chroma, float $hue) {
    $oklch = Oklch::fromString($string);

    expect($oklch)->toBeInstanceOf(Oklch::class)
        ->and($oklch->lightness())->toEqualWithDelta($lightness, 1e-12)
        ->and($oklch->chroma())->toEqualWithDelta($chroma, 1e-12)
        ->and($oklch->hue())->toBe($hue);
})->with([
    'tailwind' => ['oklch(63.7% 0.237 25.331)', 0.637, 0.237, 25.331],
    'lightness as a number' => ['oklch(0.637 0.237 25.331)', 0.637, 0.237, 25.331],
    'chroma as a percentage of 0.4' => ['oklch(63.7% 50% 25.331)', 0.637, 0.2, 25.331],
    'hue in degrees' => ['oklch(63.7% 0.237 25.331deg)', 0.637, 0.237, 25.331],
    'without leading zeros' => ['oklch(.637 .237 25.331)', 0.637, 0.237, 25.331],
    'upper case' => ['OKLCH(63.7% 0.237 25.331DEG)', 0.637, 0.237, 25.331],
    'spaces' => ['  oklch(  63.7%  0.237  25.331  )  ', 0.637, 0.237, 25.331],
    'missing hue' => ['oklch(98.5% 0 none)', 0.985, 0.0, 0.0],
    'scientific notation' => ['oklch(50% 1.5e-2 20)', 0.5, 0.015, 20.0],
    'positive exponent' => ['oklch(5e1% 0.1 2e1deg)', 0.5, 0.1, 20.0],
    'positive exponent with a plus sign' => ['oklch(5e+1% 0.1 2E+1)', 0.5, 0.1, 20.0],
    'positive exponent with leading zeros' => ['oklch(5e+001% 0.1 2e0001)', 0.5, 0.1, 20.0],
    'negative hue' => ['oklch(63.7% 0.237 -334.669)', 0.637, 0.237, -334.669],
    'hue of 360 degrees' => ['oklch(63.7% 0.237 360)', 0.637, 0.237, 360.0],
    'lightness too high' => ['oklch(120% 0.1 20)', 1.0, 0.1, 20.0],
    'lightness too low' => ['oklch(-20% 0.1 20)', 0.0, 0.1, 20.0],
    'negative chroma' => ['oklch(50% -0.1 20)', 0.5, 0.0, 20.0],
]);

it('cant be created from malformed string', function (string $string) {
    Oklch::fromString($string);
})->with([
    'empty' => [''],
    'no values' => ['oklch()'],
    'missing value' => ['oklch(63.7% 0.237)'],
    'too many values' => ['oklch(63.7% 0.237 25.331 1)'],
    'missing parenthesis' => ['oklch(63.7% 0.237 25.331'],
    'text around' => ['abc oklch(63.7% 0.237 25.331) abc'],
    'commas' => ['oklch(63.7%, 0.237, 25.331)'],
    'alpha' => ['oklch(63.7% 0.237 25.331 / 50%)'],
    'hue as a percentage' => ['oklch(63.7% 0.237 25%)'],
    'space before the percent sign' => ['oklch(63.7 % 0.237 25.331)'],
    'dot without decimals' => ['oklch(63.% 0.237 25.331)'],
    'too many digits' => ['oklch(63.7% 0.237 1000000000)'],
    'exponent without digits' => ['oklch(5e% 0.237 25.331)'],
    'exponent sign without digits' => ['oklch(5e+% 0.237 25.331)'],
    'infinite value' => ['oklch(63.7% 1e999 25.331)'],
    'infinite value with leading zeros' => ['oklch(63.7% 1e+00999 25.331)'],
    'words' => ['oklch(red green blue)'],
    'other color space' => ['oklab(63.7% 0.237 25.331)'],
])->throws(InvalidColorValue::class);

it('can be casted to a string', function (Oklch $oklch, string $string) {
    expect((string) $oklch)->toBe($string);
})->with([
    [new Oklch(0.637, 0.237, 25.331), 'oklch(63.7% 0.237 25.331)'],
    [new Oklch(1, 0, 0), 'oklch(100% 0 0)'],
    [new Oklch(0.5, 0.0000001, 120), 'oklch(50% 0 120)'],
    [new Oklch(0.123456, 0.1234567, 1.23456), 'oklch(12.35% 0.12346 1.235)'],
    [new Oklch(0.5, 0.1, 1234.5), 'oklch(50% 0.1 1234.5)'],
]);

it('can be converted to the rgb value that css shows', function (string $oklch, string $hex) {
    expect((string) Oklch::fromString($oklch)->toHex())->toBe($hex);
})->with([
    'red-500' => ['oklch(63.7% 0.237 25.331)', '#fb2c36'],
    'green-500' => ['oklch(72.3% 0.219 149.579)', '#00c950'],
    'blue-500' => ['oklch(62.3% 0.214 259.815)', '#2b7fff'],
    'neutral-50' => ['oklch(98.5% 0 none)', '#fafafa'],
    'white' => ['oklch(100% 0 0)', '#ffffff'],
    'black' => ['oklch(0% 0 0)', '#000000'],
    'negative hue' => ['oklch(63.7% 0.237 -334.669)', '#fb2c36'],
    'hue above 360' => ['oklch(63.7% 0.237 1105.331)', '#fb2c36'],
]);

it('clips the channels of a color outside sRGB', function () {
    expect((string) Oklch::fromString('oklch(70% 0.4 150)')->toHex())->toBe('#00d600');
});

it('can be created from every other color', function (Color $color) {
    expect((string) $color->toOklch())->toBe('oklch(68.08% 0.17341 252.029)');
})->with('blue_in_every_format');

it('has no chroma and no hue for greys', function (string $hex, string $string) {
    $oklch = Factory::fromString($hex)->toOklch();

    expect($oklch->chroma())->toBe(0.0)
        ->and($oklch->hue())->toBe(0.0)
        ->and((string) $oklch)->toBe($string);
})->with([
    ['#ffffff', 'oklch(100% 0 0)'],
    ['#808080', 'oklch(59.99% 0 0)'],
    ['#010101', 'oklch(6.72% 0 0)'],
    ['#000000', 'oklch(0% 0 0)'],
]);

it('keeps the rgb value when its string is parsed again', function () {
    $changed = [];

    foreach (range(0, 255, 15) as $red) {
        foreach (range(0, 255, 15) as $green) {
            foreach (range(0, 255, 15) as $blue) {
                $rgb = new Rgb($red, $green, $blue);
                $parsed = Oklch::fromString((string) $rgb->toOklch());

                if ((string) $parsed->toRgb() !== (string) $rgb) {
                    $changed[] = (string) $rgb;
                }
            }
        }
    }

    expect($changed)->toBe([]);
});

it('can be converted to oklch', function () {
    $oklch = new Oklch(0.637, 0.237, 25.331);

    expect($oklch->toOklch())->toEqual($oklch)
        ->and($oklch->toOklch())->not->toBe($oklch);
});

it('can be converted to oklab', function () {
    $oklab = (new Oklch(0.637, 0.237, 25.331))->toOklab();

    expect($oklab)->toBeInstanceOf(Oklab::class)
        ->and((string) $oklab)->toBe('oklab(63.7% 0.21421 0.1014)');
});

it('keeps a color outside sRGB when it is converted to oklab and back', function () {
    $oklch = new Oklch(0.7, 0.4, 150);

    expect((string) $oklch->toOklab()->toOklch())->toBe('oklch(70% 0.4 150)');
});

it('can be converted to CIELab', function () {
    $oklch = new Oklch(0.637, 0.237, 25.331);

    expect((string) $oklch->toCIELab())->toBe('CIELab(54.63,74.41,47.1)');
});

it('can be converted to cmyk', function () {
    $oklch = new Oklch(0.637, 0.237, 25.331);
    $cmyk = $oklch->toCmyk();

    expect($cmyk->red())->toBe(251)
        ->and($cmyk->green())->toBe(44)
        ->and($cmyk->blue())->toBe(54);
});

it('can be converted to rgb', function () {
    $oklch = new Oklch(0.637, 0.237, 25.331);
    $rgb = $oklch->toRgb();

    expect($rgb->red())->toBe(251)
        ->and($rgb->green())->toBe(44)
        ->and($rgb->blue())->toBe(54)
        ->and($oklch->red())->toBe(251)
        ->and($oklch->green())->toBe(44)
        ->and($oklch->blue())->toBe(54);
});

it('can be converted to rgba with a specific alpha value', function () {
    $oklch = new Oklch(0.637, 0.237, 25.331);

    expect((string) $oklch->toRgba())->toBe('rgba(251,44,54,1.00)')
        ->and((string) $oklch->toRgba(0.5))->toBe('rgba(251,44,54,0.50)');
});

it('can be converted to argb with a specific alpha value', function () {
    $oklch = new Oklch(0.637, 0.237, 25.331);

    expect((string) $oklch->toArgb())->toBe('argb(1.00,251,44,54)')
        ->and((string) $oklch->toArgb(0.5))->toBe('argb(0.50,251,44,54)');
});

it('can be converted to hex with a specific alpha value', function () {
    $oklch = new Oklch(0.637, 0.237, 25.331);

    expect((string) $oklch->toHex())->toBe('#fb2c36')
        ->and((string) $oklch->toHex('80'))->toBe('#fb2c3680');
});

it('can be converted to hsb', function () {
    $oklch = new Oklch(0.637, 0.237, 25.331);
    $hsb = $oklch->toHsb();

    expect($hsb->red())->toBe(251)
        ->and($hsb->green())->toBe(44)
        ->and($hsb->blue())->toBe(54);
});

it('can be converted to hsl', function () {
    $oklch = new Oklch(0.637, 0.237, 25.331);
    $hsl = $oklch->toHsl();

    expect($hsl->red())->toBe(251)
        ->and($hsl->green())->toBe(44)
        ->and($hsl->blue())->toBe(54);
});

it('can be converted to hsla with a specific alpha value', function () {
    $oklch = new Oklch(0.637, 0.237, 25.331);
    $hsla = $oklch->toHsla(0.5);

    expect($hsla->red())->toBe(251)
        ->and($hsla->green())->toBe(44)
        ->and($hsla->blue())->toBe(54)
        ->and($hsla->alpha())->toBe(0.5)
        ->and($oklch->toHsla()->alpha())->toBe(1.0);
});

it('can be converted to xyz', function () {
    $oklch = new Oklch(0.637, 0.237, 25.331);

    expect((string) $oklch->toXyz())->toBe('xyz(41.3502,22.5769,5.6684)');
});
