<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Shippment extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $softDelete = true;
    protected $fillable = [

        'company_id',
        'supplier_id',
        'freight_forwarder_id',
        'warehouse_id',
        'container_number',
        'shipment_date',
        'delivery_date',
        'comment'
    ];

    public function mainCompany()
    {
        return $this->belongsTo(Company::class, 'company_id', 'id');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'id');
    }

    public function freightForwarder()
    {
        return $this->belongsTo(Company::class, 'freight_forwarder_id', 'id');
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id', 'id');
    }

    public function shippmentitems()
    {
        return $this->hasMany(ShippmentItem::class);
    }

    public function documents()
    {
        return $this->morphMany(Documents::class, 'documentable');
    }
    public function invoices()
    {
        return $this->morphMany(Invoice::class, 'invoiceable');
    }
    public function logs()
    {
        return $this->morphMany(ActivityLog::class, 'logable');
    }
}
