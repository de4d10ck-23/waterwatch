<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $fillable = [
        'event', 'color', 'performed_by', 'details'
    ];

    public static function log($event, $color = 'blue', $by = null, $details = null)
    {
        return self::create([
            'event'        => $event,
            'color'        => $color,
            'performed_by' => $by ?? (auth()->check() ? auth()->user()->first_name ?? auth()->user()->name : 'System'),
            'details'      => $details,
        ]);
    }
}