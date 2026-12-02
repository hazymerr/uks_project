<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Siswa extends Model
{
    use HasFactory;

    protected $table = 'siswa';

    protected $fillable = [
        'nama',
        'kelas',
        'jurusan',
        'jenis_kelamin',
        'no_hp',
    ];

    public function kunjungans(): HasMany
    {
        return $this->hasMany(Kunjungan::class, 'siswa_id');
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when(!empty($filters['search']), function (Builder $q) use ($filters) {
                $search = trim((string) $filters['search']);
                $q->where('nama', 'like', "%{$search}%");
            })
            ->when(!empty($filters['kelas']), function (Builder $q) use ($filters) {
                $q->where('kelas', $filters['kelas']);
            })
            ->when(!empty($filters['jurusan']), function (Builder $q) use ($filters) {
                $q->where('jurusan', $filters['jurusan']);
            })
            ->when(!empty($filters['jenis_kelamin']), function (Builder $q) use ($filters) {
                $q->where('jenis_kelamin', $filters['jenis_kelamin']);
            });
    }
}
