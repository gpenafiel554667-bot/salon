<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class appointment extends Model
{
   protected $fillable = ['customer_name', 'contact', 'service_id', 'schedule'];

public function service() {
    return $this->belongsTo(Service::class);
}
}
