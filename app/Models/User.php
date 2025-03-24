<?php

namespace App\Models;

use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory;
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'password_needs_reset',
        'is_admin',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at'    => 'datetime',
            'password'             => 'hashed',
            'password_needs_reset' => 'boolean',
            'is_admin'             => 'boolean',
        ];
    }

    /**
     * @return mixed
     */
    public function current_order(): Order
    {
        $order = Order::where('user_id', '=', $this->id)->where('is_placed', '=', false)->first();
        if ($order === null) {
            $order = Order::create([
                'user_id'     => $this->id,
                'is_delivery' => false,
                'is_placed'   => false,
            ]);
        }
        return $order;
    }
}
