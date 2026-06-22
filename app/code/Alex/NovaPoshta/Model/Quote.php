<?php

declare(strict_types=1);

namespace Alex\NovaPoshta\Model;

use Magento\Quote\Api\CartRepositoryInterface;

class Quote
{
    public $cartRepository;

    public function __construct(
        CartRepositoryInterface $cartRepository
    ) {
        $this->cartRepository = $cartRepository;
    }

    public function updateQuote($quote): bool
    {
        $result = false;
        try {
            $this->cartRepository->save($quote);
            $result = true;
        } catch (\Exception $e) {}

        return $result;
    }
}
