<?php

namespace App\Support;

/**
 * A small stand-in for Laravel 4's Form builder (Form::open, Form::text, ...),
 * which no longer exists, so the original views can be kept as they were.
 * Use it as {!! Form::text(...) !!}. Every value is HTML-escaped.
 *
 * Like the original, a field gets id="name" when a label with the same name
 * came before it, unless an id is given.
 *
 * New pages should write plain HTML forms with @csrf instead.
 */
class Form
{
    /** Names of labels output so far on this request. */
    private static array $labels = [];

    /** @param array{url?: string, method?: string} $options plus any HTML attributes */
    public static function open(array $options = []): string
    {
        $method = strtoupper($options['method'] ?? 'POST');
        $url = url($options['url'] ?? request()->path());
        unset($options['url'], $options['method']);

        $attributes = ['method' => $method === 'GET' ? 'GET' : 'POST', 'action' => $url, 'accept-charset' => 'UTF-8'] + $options;
        $html = '<form'.self::attributes($attributes).'>';

        if ($method !== 'GET') {
            $html .= self::hidden('_token', csrf_token());
        }
        if (! in_array($method, ['GET', 'POST'])) {
            $html .= self::hidden('_method', $method);
        }

        return $html;
    }

    public static function close(): string
    {
        return '</form>';
    }

    public static function label(string $name, ?string $value = null, array $options = []): string
    {
        self::$labels[] = $name;

        return '<label'.self::attributes(['for' => $name] + $options).'>'
            .e($value ?? ucwords(str_replace('_', ' ', $name))).'</label>';
    }

    public static function input(string $type, ?string $name, mixed $value = null, array $options = []): string
    {
        $id = $options['id'] ?? (in_array($name, self::$labels, true) ? $name : null);

        return '<input'.self::attributes(['name' => $name, 'type' => $type, 'value' => $value, 'id' => $id] + $options).'>';
    }

    public static function text(string $name, mixed $value = null, array $options = []): string
    {
        return self::input('text', $name, $value, $options);
    }

    public static function password(string $name, array $options = []): string
    {
        return self::input('password', $name, '', $options);
    }

    public static function hidden(string $name, mixed $value = null, array $options = []): string
    {
        return self::input('hidden', $name, $value, $options);
    }

    public static function submit(?string $value = null, array $options = []): string
    {
        return self::input('submit', null, $value, $options);
    }

    public static function button(?string $value = null, array $options = []): string
    {
        return '<button'.self::attributes(['type' => 'button'] + $options).'>'.e($value ?? '').'</button>';
    }

    /** @param array<string|int, string> $list value => label */
    public static function select(string $name, array $list = [], mixed $selected = null, array $options = []): string
    {
        $id = $options['id'] ?? (in_array($name, self::$labels, true) ? $name : null);

        $html = '<select'.self::attributes(['id' => $id, 'name' => $name] + $options).'>';
        foreach ($list as $value => $label) {
            $isSelected = $selected !== null && (string) $value === (string) $selected;
            $html .= '<option'.self::attributes(['value' => $value, 'selected' => $isSelected ? 'selected' : null]).'>'.e($label).'</option>';
        }

        return $html.'</select>';
    }

    private static function attributes(array $attributes): string
    {
        $html = '';
        foreach ($attributes as $key => $value) {
            if ($value === null) {
                continue;
            }
            // Like Laravel 4, ['autofocus'] (a numeric key) means autofocus="autofocus".
            if (is_int($key)) {
                $key = $value;
            }
            $html .= ' '.$key.'="'.e((string) $value).'"';
        }

        return $html;
    }
}
