<?php
declare(strict_types=1);

namespace Fluid\PaymentIcon\Api\Data;

use Magento\Framework\Api\SearchResultsInterface;

interface PaymentIconSearchResultsInterface extends SearchResultsInterface
{
    /**
     * Get payment icon list.
     *
     * @return PaymentIconInterface[]
     */
    public function getItems();

    /**
     * Set payment icon list.
     *
     * @param PaymentIconInterface[] $items
     * @return $this
     */
    public function setItems(array $items);
}
