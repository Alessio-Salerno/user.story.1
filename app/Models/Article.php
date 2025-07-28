<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Article extends Model
{

protected $fillable = [
'title', 'description', 'price', 'category', 'user_id'

];


public function user() : BelongsTo
{
    return $this->BelongsTo(User::class);
}




public function category() : BelongsTo
{
    return $this->BelongsTo(Category::class);
}



}
