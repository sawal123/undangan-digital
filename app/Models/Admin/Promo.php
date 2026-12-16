<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Promo extends Model
{
    use HasFactory;
    protected $fillable=['kode', 'promo', 'type','isActive','expired_at','minimum_transaction','usage_limit'];
}
