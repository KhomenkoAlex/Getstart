<?php

namespace Fluid\Catalog\Plugin\Product\ProductList;

class Toolbar
{
    public function beforeSetCollection(
        \Magento\Catalog\Block\Product\ProductList\Toolbar $toolbar,
        $collection
    ) {
        $collection->setOrder('is_salable', 'desc');
        return [$collection];
    }
}
