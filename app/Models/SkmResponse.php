<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SkmResponse extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_responden',
        'instansi',
        'layanan_dinilai',
        'rating',
        'komentar',
        'is_published',
        'submitted_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'is_published' => 'boolean',
            'submitted_at' => 'datetime',
        ];
    }

    /**
     * Scope to only published SKM responses ordered by most recent.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderByDesc('submitted_at')->orderByDesc('id');
    }

    /**
     * Get the respondent's initials for avatar display.
     */
    public function getInitialsAttribute(): string
    {
        $words = preg_split('/\s+/', trim($this->nama_responden)) ?: [];
        $initials = '';

        foreach (array_slice($words, 0, 2) as $word) {
            $initials .= mb_strtoupper(mb_substr($word, 0, 1));
        }

        return $initials !== '' ? $initials : 'SK';
    }
}
