<?php

namespace Modules\Captcha\Action;

use Exception;
use Illuminate\Contracts\Config\Repository;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Http\File;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Geometry\Factories\LineFactory;
use Intervention\Image\ImageManager;
use Illuminate\Session\Store as Session;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;

/**
 * Class Captcha
 * @package Mews\Captcha
 */
class Captcha
{
    protected $files;

    protected $config;

    protected $imageManager;

    protected $session;

    protected $hasher;

    protected $str;

    protected $canvas;

    protected $image;

    protected $backgrounds = [];

    protected $fonts = [];

    protected $fontColors = [];

    protected $length = 5;

    protected $width = 120;

    protected $height = 36;

    protected $angle = 15;

    protected $lines = 3;

    protected $characters;

    protected $text;

    protected $contrast = 0;

    protected $quality = 90;

    protected $sharpen = 0;

    protected $blur = 0;

    protected $bgImage = true;

    protected $bgColor = '#ffffff';

    protected $invert = false;

    protected $sensitive = false;

    protected $math = false;

    protected $textLeftPadding = 4;

    protected $fontsDirectory;

    protected $expire = 60;

    protected $encrypt = true;

    protected $marginTop = 0;

    public function __construct(Filesystem   $files,Repository   $config,Session $session,Str $str)
    {
        $this->files = $files;
        $this->config = $config;
        $this->imageManager = new ImageManager(new Driver());
        $this->session = $session;
        $this->str = $str;
        $this->characters = config('captcha.characters', ['1', '2', '3', '4', '6', '7', '8', '9']);
        $this->fontsDirectory = config('captcha.fontsDirectory', module_path('Captcha', '/resources/assets/fonts'));
    }

    protected function configure($config)
    {
        if ($this->config->has('captcha.' . $config)) {
            foreach ($this->config->get('captcha.' . $config) as $key => $val) {
                $this->{$key} = $val;
            }
        }
    }

    public function create(string $config = 'default', bool $api = false)
    {
        $this->backgrounds = $this->files->files(module_path('Captcha', '/resources/assets/backgrounds'));
        $this->fonts = $this->files->files($this->fontsDirectory);

        if (version_compare(app()->version(), '5.5.0', '>=')) {
            $this->fonts = array_map(function ($file) {
                /* @var File $file */
                return $file->getPathName();
            }, $this->fonts);
        }

        $this->fonts = array_values($this->fonts);

        $this->configure($config);

        $generator = $this->generate();
        $this->text = $generator['value'];

        $this->canvas = $this->imageManager->create($this->width , $this->height)->fill('ccc');


        if ($this->bgImage) {
            $this->image = $this->imageManager->read($this->background())->resize(
                $this->width,
                $this->height
            );
            $this->canvas->place($this->image);
        } else {
            $this->image = $this->canvas;
        }

        if ($this->contrast != 0) {
            $this->image->contrast($this->contrast);
        }

        $this->text();

        $this->lines();

        if ($this->sharpen) {
            $this->image->sharpen($this->sharpen);
        }
        if ($this->invert) {
            $this->image->invert();
        }
        if ($this->blur) {
            $this->image->blur($this->blur);
        }

        Cache::put($this->get_cache_key($generator['key']), $generator['value'], $this->expire);

        return $api ? [
            'sensitive' => $generator['sensitive'],
            'key' => $generator['key'],
            'img' => $this->image->encode()->encoded
        ] : new Response($this->image->encode(), 200, [
            'Content-Type' => 'image/jpeg',
            'Content-Disposition' => 'inline; filename="image.jpg"',
        ]);
    }

    protected function background(): string
    {
        return $this->backgrounds[rand(0, count($this->backgrounds) - 1)];
    }

    protected function generate(): array
    {
        $characters = is_string($this->characters) ? str_split($this->characters) : $this->characters;

        $bag = [];

        if ($this->math) {
            $x = random_int(10, 30);
            $y = random_int(1, 9);
            $bag = "$x + $y = ";
            $key = $x + $y;
            $key .= '';
        } else {
            for ($i = 0; $i < $this->length; $i++) {
                $char = $characters[rand(0, count($characters) - 1)];
                $bag[] = $this->sensitive ? $char : $this->str->lower($char);
            }
            $key = implode('', $bag);
        }

        $hash = Hash::make($key);
        if ($this->encrypt) $hash = Crypt::encrypt($hash);

        $this->session->put('captcha', [
            'sensitive' => $this->sensitive,
            'key' => $hash,
            'encrypt' => $this->encrypt
        ]);

        return [
            'value' => $bag,
            'sensitive' => $this->sensitive,
            'key' => $hash
        ];
    }

    protected function text(): void
    {
        $marginTop = $this->image->height() / $this->length;
        if ($this->marginTop !== 0) {
            $marginTop = $this->marginTop;
        }

        $text = $this->text;
        if (is_string($text)) {
            $text = str_split($text);
        }

        foreach ($text as $key => $char) {
            $marginLeft = $this->textLeftPadding + ($key * ($this->image->width() - $this->textLeftPadding) / $this->length);

            $this->image->text($char, $marginLeft, $marginTop, function ($font) {
                /* @var Font $font */
                $font->file($this->font());
                $font->size($this->fontSize());
                $font->color($this->fontColor());
                $font->align('left');
                $font->valign('top');
                $font->angle($this->angle());
            });
        }
    }

    protected function font(): string
    {
        return $this->fonts[rand(0, count($this->fonts) - 1)];
    }

    protected function fontSize(): int
    {
        return rand($this->image->height() - 10, $this->image->height());
    }

    protected function fontColor(): string
    {
        if (!empty($this->fontColors)) {
            $color = $this->fontColors[rand(0, count($this->fontColors) - 1)];
        } else {
            $color = '#' . str_pad(dechex(mt_rand(0, 0xFFFFFF)), 6, '0', STR_PAD_LEFT);
        }

        return $color;
    }

    protected function angle(): int
    {
        return rand((-1 * $this->angle), $this->angle);
    }


    protected function lines()
    {
        for ($i = 0; $i <= $this->lines; $i++) {
            $this->image->drawLine(function (LineFactory $line) use ($i) {
                $line->from(rand(0, $this->image->width()) + $i * rand(0, $this->image->height()) , rand(0, $this->image->height()));
               $line->to( rand(0, $this->image->width()), rand(0, $this->image->height()));
                $line->color('ff00ff'); // color of line
                $line->width(5); // line width in pixels
            });
        }

        return $this->image;
    }

    public function check(string $value): bool
    {
        if (!$this->session->has('captcha')) return false;

        $key = $this->session->get('captcha.key');
        $sensitive = $this->session->get('captcha.sensitive');
        $encrypt = $this->session->get('captcha.encrypt');
        if (!Cache::pull($this->get_cache_key($key))) {
            $this->session->remove('captcha');
            return false;
        }


        if ($encrypt) $key = Crypt::decrypt($key);

        $check = Hash::check($value, $key);

        if ($check) {
            $this->session->remove('captcha');
        }

        return $check;
    }

    protected function get_cache_key($key)
    {
        return 'captcha_' . md5($key);
    }

    public function check_api($value, $key, $config = 'default'): bool
    {
        if (!Cache::pull($this->get_cache_key($key))) {
            return false;
        }

        $this->configure($config);

        if (!$this->sensitive) $value = $this->str->lower($value);
        if ($this->encrypt) $key = Crypt::decrypt($key);
        return $this->hasher->check($value, $key);
    }

    public function src(string $config = 'default'): string
    {
        return url('captcha/' . $config) . '?' . $this->str->random(8);
    }

    public function img(string $config = 'default', array $attrs = []): string
    {
        $attrs_str = '';
        foreach ($attrs as $attr => $value) {
            if ($attr == 'src') {
                //Neglect src attribute
                continue;
            }

            $attrs_str .= $attr . '="' . $value . '" ';
        }
        return new HtmlString('<img src="' . $this->src($config) . '" ' . trim($attrs_str) . '>');
    }
}
