<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class section extends Model
{
   public function products()
          {
              return $this->hasMany(Product::class, 'section_id');
          }

}
