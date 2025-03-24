<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pizza extends Model
{
    use HasFactory;
    use SoftDeletes;

    /**
     * @var string
     */
    protected $table = 'pizza';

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
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * @var array
     */
    protected $fillable = [
        'name',
        'description',
        'small_price',
        'medium_price',
        'large_price',
        'category_id',
        'image_url',
    ];
}
