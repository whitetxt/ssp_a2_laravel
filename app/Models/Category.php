<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    /**
     * @var string
     */
    protected $table = 'category';

    /**
     * @var string
     */
    protected $primaryKey = 'id';

    /**
     * @var mixed
     */
    public $incrementing = true;

    /**
     * @return mixed
     */
    public function pizzas(): HasMany
    {
        return $this->hasMany(Pizza::class);
    }
}
