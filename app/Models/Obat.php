<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Obat extends Model
{
    use HasFactory;

    protected $table = 'obat';

    protected $fillable = [
        'nama_obat',
        'kategori',
        'jumlah_stok',
        'satuan',
        'tanggal_kadaluarsa',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_stok' => 'integer',
            'tanggal_kadaluarsa' => 'date',
        ];
    }

    public function kunjungans(): HasMany
    {
        return $this->hasMany(Kunjungan::class, 'obat_id');
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when(!empty($filters['search']), function (Builder $q) use ($filters) {
                $search = trim((string) $filters['search']);
                $q->where('nama_obat', 'like', "%{$search}%");
            })
            ->when(!empty($filters['kategori']), function (Builder $q) use ($filters) {
                $q->where('kategori', $filters['kategori']);
            })
            ->when(!empty($filters['stok_status']), function (Builder $q) use ($filters) {
                match ($filters['stok_status']) {
                    'habis' => $q->where('jumlah_stok', '=', 0),
                    'menipis' => $q->whereBetween('jumlah_stok', [1, 5]),
                    'tersedia' => $q->where('jumlah_stok', '>', 5),
                    default => null,
                };
            });
    }
}
