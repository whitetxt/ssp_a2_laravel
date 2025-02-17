<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pizza extends Model
{
    /**
     * @var string
     */
    protected $table = 'pizza';

    /**
     * @var string
     */
    protected $primaryKey = 'name';
    /**
     * @var string
     */
    protected $keyType = 'string';

    /**
     * @var mixed
     */
    public $incrementing = true;

    /**
     * @return mixed
     */
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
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