<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;

class Lugar extends Model
{
    public static function obtenerTodos()
    {
        $json = File::get(storage_path('app/data/lugares.json'));
        return json_decode($json, true);
    }

    public static function find($id)
    {
        $lugares = self::obtenerTodos();
        return collect($lugares)->firstWhere('id', (int) $id);
        
    }
}

