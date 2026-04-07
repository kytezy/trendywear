<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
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
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the addresses for the user.
     */
    public function addresses(): HasMany
    {
        return $this->hasMany(Address::class);
    }

    /**
     * Get the orders for the user.
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Get the reviews for the user.
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Get the wishlist products.
     */
    public function wishlistProducts(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'wishlists')->withTimestamps();
    }

    /**
     * Check if user has a product in wishlist.
     */
    public function hasInWishlist(Product $product): bool
    {
        return $this->wishlistProducts()->where('product_id', $product->id)->exists();
    }

    /**
     * Get default shipping address.
     */
    public function defaultShippingAddress()
    {
        return $this->addresses()->where('is_default', true)
            ->whereIn('address_type', ['shipping', 'both'])
            ->first();
    }

    /**
     * Get default billing address.
     */
    public function defaultBillingAddress()
    {
        return $this->addresses()->where('is_default', true)
            ->whereIn('address_type', ['billing', 'both'])
            ->first();
    }

    /**
     * Get completed orders count.
     */
    public function getCompletedOrdersCountAttribute(): int
    {
        return $this->orders()->where('status', 'delivered')->count();
    }

    /**
     * Check if user is an admin.
     */
    public function isAdmin(): bool
    {
        return $this->is_admin || in_array($this->role, ['admin', 'super_admin']);
    }

    /**
     * Check if user is a super admin.
     */
    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    /**
     * Check if user has a specific role.
     */
    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }

    /**
     * Scope to filter admin users.
     */
    public function scopeAdmins($query)
    {
        return $query->where('is_admin', true)
            ->orWhereIn('role', ['admin', 'super_admin']);
    }

    /**
     * Scope to filter regular users.
     */
    public function scopeRegularUsers($query)
    {
        return $query->where('is_admin', false)
            ->where('role', 'user');
    }
}
