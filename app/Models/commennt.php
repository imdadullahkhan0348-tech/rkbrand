<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class commennt extends Model
{
    use HasFactory;
        protected $table = 'commennts';

    protected $fillable = [
        'product_id',
        'user_id',
        'name',
        'email',
        'message',
    ];
      public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
