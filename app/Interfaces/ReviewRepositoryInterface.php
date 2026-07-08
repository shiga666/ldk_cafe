<?php

namespace App\Interfaces;

interface ReviewRepositoryInterface extends BaseRepositoryInterface
{
    public function findByProductId($productId);
    public function allWithRelations();
}
