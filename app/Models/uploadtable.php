<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Uploadtable extends Model
{
    protected $table = 'documents';

    protected $fillable = [
        'title',
        'description',
        'file_path',
        'file_type'
    ];
}
