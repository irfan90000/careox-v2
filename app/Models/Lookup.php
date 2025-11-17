<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Lookup extends Model
{
    use HasFactory;
    use SoftDeletes;

    public function logs()
    {
        return $this->morphMany(ActivityLog::class, 'logable');
    }
}
