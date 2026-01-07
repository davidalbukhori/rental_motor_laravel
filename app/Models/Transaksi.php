<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaksi extends Model
{
    use HasFactory, SoftDeletes;

    protected $table='transaksis';
    protected $primaryKey='id';
    protected $fillable=['id','user_id','motor_id','nama','ponsel','alamat','tgl_pesan','total','lama','status'];

    public function user():BelongsTo
    {
        return $this->belongsTo(User::class);

    } 
    public function motor():BelongsTo
    {
        return $this->belongsTo(Motor::class);
    }
}
