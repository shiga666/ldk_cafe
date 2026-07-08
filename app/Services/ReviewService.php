<?php

namespace App\Services;

use App\Interfaces\ReviewRepositoryInterface;

class ReviewService
{
    protected $reviewRepository;

    public function __construct(ReviewRepositoryInterface $reviewRepository)
    {
        $this->reviewRepository = $reviewRepository;
    }

    public function createReview($userId, array $data)
    {
        $data['user_id'] = $userId;
        return $this->reviewRepository->create($data);
    }

    public function getProductReviews($productId)
    {
        return $this->reviewRepository->findByProductId($productId);
    }

    public function getAllReviews()
    {
        return $this->reviewRepository->allWithRelations();
    }

    public function deleteReview($id)
    {
        return $this->reviewRepository->delete($id);
    }
}
