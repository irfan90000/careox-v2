<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ShippmentItem extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $softDelete = true;
    protected $fillable = [

        'company_id',
        'freight_forwarder_id',
        'item_name',
        'carton',
        'qty_ctn',
        'total_qty',
        'unit_price'
    ];

    public function shippments()
    {
        return $this->belongsTo(Shippment::class, 'shippment_id','id');
    }

    public function logs()
    {
        return $this->morphMany(ActivityLog::class, 'logable');
    }
}
