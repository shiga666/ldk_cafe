<?php

namespace App\Interfaces;

interface UserRepositoryInterface extends BaseRepositoryInterface
{
    public function findByEmail($email);
    public function findByGoogleId($googleId);
}
