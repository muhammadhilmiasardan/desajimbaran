<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Message extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'contact',
        'subject',
        'message',
        'status',
        'internal_note',
        'consent',
    ];

    protected function casts(): array
    {
        return [
            'consent' => 'boolean',
        ];
    }

    public function scopeNew($query)
    {
        return $query->where('status', 'new');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'new'         => 'Baru',
            'in_progress' => 'Diproses',
            'resolved'    => 'Selesai',
            'spam'        => 'Spam',
            default       => ucfirst($this->status),
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'new'         => 'info',
            'in_progress' => 'warning',
            'resolved'    => 'success',
            'spam'        => 'danger',
            default       => 'gray',
        };
    }
}
