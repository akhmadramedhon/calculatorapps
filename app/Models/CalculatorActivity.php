<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CalculatorActivity extends Model
{
    use HasFactory;
    protected $fillable = ['session_id', 'action_type', 'action_value', 'expression', 'result'];
}