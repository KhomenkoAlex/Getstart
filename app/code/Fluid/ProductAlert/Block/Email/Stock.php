<?php

declare(strict_types = 1);

namespace Fluid\ProductAlert\Block\Email;

use Magento\Catalog\Model\Product;
use Magento\ProductAlert\Block\Email\Stock as MagentoStock;

/**
 * Stock Email Block
 */
class Stock extends MagentoStock
{
    /**
     * @inheritDoc
     * @SuppressWarnings(PHPMD.CamelCaseMethodName)
     */
    protected function _getUrlParams()
    {
        $params = parent::_getUrlParams();
        if ($this->getData('guest_token')) {
            $params['guest_token'] = $this->getData('guest_token');
        }

        return $params;
    }

    /**
     * Get Configurable Product by Simple Id
     *
     * @param int $simpleProductId
     *
     * @return Product|null
     */
    public function getConfigurableProductBySimpleId(int $simpleProductId): ?Product
    {
        $parents = $this->getData('product_parents') ?? [];

        return $parents[$simpleProductId] ?? null;
    }
}
