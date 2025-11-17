<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Supplier extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function documents()
    {
        return $this->morphMany(Documents::class, 'documentable');
    }

    public function lookup()
    {
        return $this->belongsTo(Lookup::class, 'country', 'id');
    }

//    public function invoices()
//    {
//        return $this->morphMany(Invoice::class, 'invoiceable');
//    }
}
