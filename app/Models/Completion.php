<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Completion extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'habit_id',
        'completed_date',
    ];
    
    // Matikan update timestamp karena kita tidak membutuhkannya
    public $timestamps = false;

    public function habit()
    {
        return $this->belongsTo(Habit::class);
    }
}