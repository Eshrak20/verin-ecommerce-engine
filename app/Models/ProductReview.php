<?php

namespace App\Models;

use App\Traits\DeletesCloudinaryMedia;
use Database\Factories\ProductReviewFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductReview extends Model
{
    use DeletesCloudinaryMedia, SoftDeletes;

    /** @use HasFactory<ProductReviewFactory> */
    use HasFactory;

    protected $fillable = ['product_id', 'user_id', 'rating', 'review', 'files'];

    protected array $imageFields = ['files'];

    protected function casts(): array
    {
        return ['rating' => 'integer', 'files' => 'array', 'approved_at' => 'datetime'];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
