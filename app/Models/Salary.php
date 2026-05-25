<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Salary extends Model
{
    protected $fillable = [

    'employee_id',

    'amount',

    'payment_id',

    'order_id',

    'pay_date'
];
}
