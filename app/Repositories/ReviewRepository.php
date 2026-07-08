<?php

namespace App\Repositories;

use App\Models\Review;
use App\Interfaces\ReviewRepositoryInterface;

class ReviewRepository extends BaseRepository implements ReviewRepositoryInterface
{
    public function __construct(Review $model)
    {
        parent::__construct($model);
    }

    public function findByProductId($productId)
    {
        return $this->model->where('product_id', $productId)->with('user')->get();
    }

    public function allWithRelations()
    {
        return $this->model->with(['user', 'product'])->orderBy('created_at', 'desc')->get();
    }
}
