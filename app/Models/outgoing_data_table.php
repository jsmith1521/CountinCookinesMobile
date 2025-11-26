<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class outgoing_data_table extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'outgoing_data_table';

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
        'nameofOutgoing',
        'typeofOutgoing',
        'frequencyofOutgoing',
        'amountofOutgoing',
        'dueDate',
        'datePaid',
        'budgetMonthYear',
        'created_at',
        'updated_at',
    ];
}
