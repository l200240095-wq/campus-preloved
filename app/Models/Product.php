<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    public const KONDISI = ['Baru', 'Seperti Baru', 'Bekas'];

    protected $fillable = [
        'user_id', 'category_id', 'nama_produk', 'harga', 'deskripsi',
        'foto', 'lokasi', 'kondisi', 'status',
    ];

    protected $casts = ['user_id' => 'integer'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function scopeCari(Builder $query, array $filter): void
    {
        $query
            ->when($filter['q'] ?? null, fn ($q, $kata) => $q->where(
                fn ($w) => $w->where('nama_produk', 'like', "%{$kata}%")
                    ->orWhere('deskripsi', 'like', "%{$kata}%")
            ))
            ->when($filter['kategori'] ?? null, fn ($q, $id) => $q->where('category_id', $id));
    }

    public function linkWhatsapp(): ?string
    {
        $nomor = preg_replace('/\D/', '', $this->user?->no_whatsapp ?? '');

        if ($nomor === '') {
            return null;
        }

        if (str_starts_with($nomor, '0')) {
            $nomor = '62' . substr($nomor, 1);
        }

        $pesan = "Halo, apakah {$this->nama_produk} di Campus Preloved masih tersedia?";

        return "https://wa.me/{$nomor}?text=" . rawurlencode($pesan);
    }
}