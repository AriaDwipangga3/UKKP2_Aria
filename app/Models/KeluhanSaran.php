<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KeluhanSaran extends Model
{
    use HasFactory;

    protected $table = 'keluhan_saran';

    protected $fillable = [
        'user_id',
        'kategori',
        'isi',
        'bukti_foto',
        'status',
        'respon_admin',
        'responded_by',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function respondedBy()
    {
        return $this->belongsTo(User::class, 'responded_by');
    }
}