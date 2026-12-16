<?php

namespace App\Models\KelolaUndangan;

use App\Models\Data;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FiturUcapan extends Model
{
    use HasFactory;
    protected $fillable=['data_id', 'isActive', 'publicIsActive','viewIsActive'];

    protected $casts = [
        'isActive' => 'boolean',
        'publicIsActive' => 'boolean',
        'viewIsActive' => 'boolean',
    ];

    public function data(){
        return $this->belongsTo(Data::class);
    }
}
