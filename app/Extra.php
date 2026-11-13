<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Extra extends Model
{
    protected $fillable = ['name', 'price'];

    /**
     * Extras as plain arrays (id, name, price) for blade views and the Vue component.
     */
    public static function options()
    {
        return static::orderBy('id')->get(['id', 'name', 'price'])
            ->map(function ($extra) {
                return ['id' => $extra->id, 'name' => $extra->name, 'price' => (float) $extra->price];
            })->all();
    }
}
