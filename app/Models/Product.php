<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;
    protected $guarded = [];

    // protected function status() : Attribute{
    //     return Attribute::make(
    //         get:fn($value) => ($value == 1) ? 'Active' : 'Inactive'
    //     );
    // }

    // protected function isfavourite() : Attribute{
    //     return Attribute::make(
    //         get: fn($value) => $value == 1 ? 'Yes' : 'No'
    //     );
    // }

    public function getStatustextAttribute(){
        return ($this->status == 1 ? 'Active' : 'Inactive');
    }
    public function getIsFavouriteTextAttribute(){
        return ($this->is_favourite == 1 ? 'Yes' : 'No');
    }

    public function category(){
        return $this->hasone(Category::class,'id','category_id');
    }

    protected $appends = ['status_text', 'is_favourite_text'];
}

