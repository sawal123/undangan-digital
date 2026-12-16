<?php

namespace App\Models;

use App\Models\KelolaUndangan\Tamu;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvitationVisit extends Model
{
    use HasFactory;

    protected $fillable = [
        'data_id',
        'tamu_id',
        'kode',
        'visitor_hash',
        'visit_date',
        'views',
        'referrer',
        'referrer_source',
        'device',
    ];

    protected $casts = [
        'views' => 'integer',
    ];

    public function data()
    {
        return $this->belongsTo(Data::class);
    }

    public function tamu()
    {
        return $this->belongsTo(Tamu::class);
    }
}
