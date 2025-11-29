<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = ['category_id', 'name', 'mobile', 'email', 'subject', 'status', 'description'];

    public function category()
    {
    	return $this->belongsTo(Category::class);
    }
}
