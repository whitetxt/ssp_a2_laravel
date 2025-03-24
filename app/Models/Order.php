<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    /**
     * @var string
     */
    protected $table = 'order';

    /**
     * @var string
     */
    protected $primaryKey = 'id';

    /**
     * @var bool
     */
    public $incrementing = true;

    /**
     * @var array
     */
    protected $fillable = [
        'user_id',
        'is_delivery',
    ];

    /**
     * @return mixed
     */
    public function pizzas(): HasMany
    {
        return $this->hasMany(OrderPizza::class);
    }
}
