<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class user_access_tokens extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'user_access_tokens';

    /**
     * The primary key associated with the table.
     *
     * @var string
     */

    protected $primaryKey = 'user_id';

    /**
     * Indicates if the model's ID is auto-incrementing.
     *
     * @var bool
     */

    public $incrementing = false;

    protected $fillable = [
        'id',
        'user_id',
        'institution_id',
        'institution_name',
        'access_token',
        'iv',
        'created_at',
        'updated_at',
    ];
}
