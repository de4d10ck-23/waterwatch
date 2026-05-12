<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WaterSource extends Model
{
    protected $fillable = [
        'name', 'type', 'status',
        'latitude', 'longitude',
        'barangay', 'notes', 'last_checked_at'
    ];

    protected $casts = [
        'last_checked_at' => 'datetime',
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    public function reports()
    {
        return $this->hasMany(Report::class);
    }
}