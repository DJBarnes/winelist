<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * A wine. Its id is the company's item number, e.g. 11482.
 */
class Item extends Model
{
    protected $table = 'item';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = ['id', 'name', 'slot_location', 'pack'];

    /**
     * The original's filter: item number, slot location and pack size match
     * from the start, the name matches anywhere. Blank means "anything".
     *
     * (The original pasted the values into the SQL, so the filter allowed SQL
     * injection; these are bound parameters.)
     */
    public static function allByFilter(?string $itemNum, ?string $itemDesc, ?string $slotLoc, ?string $itemPack)
    {
        return static::query()
            ->select('id', 'name', 'slot_location', 'pack')
            ->where('id', 'like', self::escapeLike($itemNum).'%')
            ->where('name', 'like', '%'.self::escapeLike($itemDesc).'%')
            ->where('slot_location', 'like', self::escapeLike($slotLoc).'%')
            ->where('pack', 'like', self::escapeLike($itemPack).'%')
            ->get();
    }

    /** Make % and _ in what was typed match themselves. */
    private static function escapeLike(?string $value): string
    {
        return str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], (string) $value);
    }
}
