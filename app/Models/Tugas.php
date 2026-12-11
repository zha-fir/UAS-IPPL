<?php

namespace App\Models;

use Database\Factories\TugasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tugas extends Model
{
    /** @use HasFactory<TugasFactory> */
    use HasFactory;

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'kesulitan' => 2,
    ];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'mata_kuliah',
        'judul',
        'deadline',
        'kesulitan',
        'selesai',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'deadline' => 'date',
            'kesulitan' => 'integer',
            'selesai' => 'boolean',
        ];
    }

    /**
     * Urutkan tugas berdasarkan prioritas pengerjaan: deadline terdekat
     * lebih dulu, lalu kesulitan tertinggi.
     */
    public function scopeUrutPrioritas(Builder $query): Builder
    {
        return $query
            ->orderBy('deadline')
            ->orderByDesc('kesulitan')
            ->orderBy('id');
    }

    /**
     * Label kesulitan yang mudah dibaca.
     */
    public function labelKesulitan(): string
    {
        return match ($this->kesulitan) {
            1 => 'Mudah',
            3 => 'Sulit',
            default => 'Sedang',
        };
    }
}
