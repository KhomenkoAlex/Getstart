<?php
declare(strict_types=1);

namespace Fluid\PaymentIcon\Model;

use Magento\Framework\Api\SearchResults;
use Fluid\PaymentIcon\Api\Data\PaymentIconSearchResultsInterface;

class PaymentIconSearchResults extends SearchResults implements PaymentIconSearchResultsInterface
{
}
