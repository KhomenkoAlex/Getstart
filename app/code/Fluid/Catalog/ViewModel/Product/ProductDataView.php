<?php

namespace Fluid\Catalog\ViewModel\Product;

use Fluid\Catalog\Model\Product\ProductData;
use Magento\Catalog\Model\Product;
use Magento\Framework\View\Element\Block\ArgumentInterface;

class ProductDataView implements ArgumentInterface
{
    /**
     * ProductData constructor.
     * @param ProductData $productData
     */
    public function __construct(
        protected ProductData $productData
    ) {}

    /**
     * @param $linkedProducts
     * @return mixed
     */
    public function getLinkedProducts($linkedProducts)
    {
        if (!empty($linkedProducts)) {
            return $this->productData->getLinkedProducts($linkedProducts);
        }

        return [];
    }

    /**
     * @param Product $product
     *
     * @return array
     */
    public function getProductColorData(Product $product): array
    {
        return $this->productData->getProductColorData($product);
    }
}
