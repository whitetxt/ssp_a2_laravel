<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pizza extends Model
{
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