<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocHtml extends Model
{
    protected $table = 'DOCS_HTML';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
        'HTML',
    ];
}
