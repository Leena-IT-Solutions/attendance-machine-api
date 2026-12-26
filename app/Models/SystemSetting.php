<?php

namespace App\Models;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Schema;

class SystemSetting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'is_encrypted',
    ];

    protected function casts(): array
    {
        return [
            'is_encrypted' => 'boolean',
        ];
    }

    public static function getValue(string $key, mixed $default = null): mixed
    {
        try {
            $cached = Cache::remember("system_setting:{$key}", 3600, function () use ($key) {
                if (! Schema::hasTable('system_settings')) {
                    return ['__missing' => true];
                }

                $record = static::where('key', $key)->first();
                if (! $record) {
                    return ['__missing' => true];
                }

                $val = $record->value;
                if ($record->is_encrypted && ! empty($val)) {
                    try {
                        $val = Crypt::decryptString($val);
                    } catch (DecryptException) {
                        $val = null;
                    }
                }

                return ['value' => $val];
            });

            if (is_array($cached) && ($cached['__missing'] ?? false)) {
                return $default;
            }

            $val = is_array($cached) ? ($cached['value'] ?? null) : $cached;

            return ($val !== null && $val !== '') ? $val : $default;
        } catch (\Throwable) {
            return $default;
        }
    }

    public static function setValue(string $key, mixed $value, bool $encrypt = false): void
    {
        $storedValue = $value !== null ? (string) $value : null;

        if ($encrypt && ! empty($storedValue)) {
            $storedValue = Crypt::encryptString($storedValue);
        }

        static::updateOrCreate(
            ['key' => $key],
            [
                'value' => $storedValue,
                'is_encrypted' => $encrypt && ! empty($value),
            ]
        );

        Cache::forget("system_setting:{$key}");
    }
}
