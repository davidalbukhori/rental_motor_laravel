<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo; // Tambahkan ini

class Motor extends Model
{
    use HasFactory, SoftDeletes; // Pastikan S besar

    protected $table = 'motors';
    protected $primaryKey = 'id';
    protected $fillable = ['id', 'user_id', 'nopolisi', 'merk', 'jenis', 'kapasitas', 'harga', 'foto'];

    public function user(): BelongsTo // Sekarang ini tidak akan merah lagi
    {
        return $this->belongsTo(User::class);
    }
}