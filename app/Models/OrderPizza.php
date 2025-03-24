<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderPizza extends Model
{
    /**
     * @var string
     */
    protected $table = 'order_pizzas';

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
        'order_id',
        'pizza_id',
        'quantity',
        'size',
    ];

    /**
     * @return mixed
     */
    public function order(): HasOne
    {
        return $this->hasOne(Order::class)->withTrashed();
    }

    /**
     * @return mixed
     */
    public function pizza(): BelongsTo
    {
        return $this->belongsTo(Pizza::class)->withTrashed();
    }
}
