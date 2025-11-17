<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class WarehouseStaff extends Model
{
    use HasFactory;

    protected $table="warehouse_staffs";

    use SoftDeletes;

    protected $fillable = ['first_name',
    'last_name',
    'email',
    'type',
    'phone',
    'gender',
    'cnic',
    'status',
    ];

    public function warehouse(){
        return $this->belongsTo(Warehouse::class, "warehouse_id" , "id");
    }
    
    public function company(){
        return $this->belongsTo(company::class, "company_id" , "id"  );
    }
}
