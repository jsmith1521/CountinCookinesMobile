<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class pfc_taxonomy extends Model
{
    protected $table = 'pfc_taxonomy';

    protected $fillable = [
        'pfcv2_primary',
        'pfcv2_detailed',
        'pfcv2_description',
        'pfcv1_primary',
        'pfcv1_detailed',
        'pfcv1_description',
    ];
}
