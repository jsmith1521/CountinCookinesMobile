<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class incoming_data_table extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'incoming_data_table';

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
        'name',
        'nameofIncome',
        'typeofIncome',
        'frequencyofIncome',
        'amountofIncome',
        'budgetMonthYear',
        'created_at',
        'updated_at',
    ];
}
