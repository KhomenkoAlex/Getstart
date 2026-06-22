<?php
declare(strict_types=1);

namespace Fluid\ProductIcon\Model;

use Magento\Framework\Api\SearchResults;
use Fluid\ProductIcon\Api\Data\ProductIconSearchResultsInterface;

class ProductIconSearchResults extends SearchResults implements ProductIconSearchResultsInterface
{
}
