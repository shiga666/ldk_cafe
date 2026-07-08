<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReviewRequest;
use App\Http\Resources\ReviewResource;
use App\Services\ReviewService;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    protected $reviewService;

    public function __construct(ReviewService $reviewService)
    {
        $this->reviewService = $reviewService;
    }

    /**
     * Create a review for a product
     */
    public function store(StoreReviewRequest $request)
    {
        $review = $this->reviewService->createReview(
            $request->user()->id,
            $request->validated()
        );

        return response()->json([
            'success' => true,
            'message' => 'Review submitted.',
            'data' => new ReviewResource($review->load('user')),
        ], 201);
    }

    /**
     * Get all reviews for a product (public)
     */
    public function productReviews($productId)
    {
        $reviews = $this->reviewService->getProductReviews($productId);

        return response()->json([
            'success' => true,
            'message' => 'Reviews retrieved.',
            'data' => ReviewResource::collection($reviews),
        ]);
    }
}
