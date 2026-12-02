<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeBudget extends Model
{
    protected $table = 'home_budgets';

    protected $fillable = ['month', 'rent', 'food', 'left_over', 'note'];

    protected $casts = ['rent' => 'decimal:2', 'food' => 'decimal:2', 'left_over' => 'decimal:2'];
}
