<?php
declare(strict_types=1);

namespace Fluid\ProductIcon\Api\Data;

use Magento\Framework\Api\SearchResultsInterface;

interface ProductIconSearchResultsInterface extends SearchResultsInterface
{
    /**
     * Get product icon list.
     *
     * @return ProductIconInterface[]
     */
    public function getItems();

    /**
     * Set product icon list.
     *
     * @param ProductIconInterface[] $items
     * @return $this
     */
    public function setItems(array $items);
}
