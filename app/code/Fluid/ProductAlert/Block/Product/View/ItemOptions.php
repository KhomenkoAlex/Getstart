<?php

declare(strict_types = 1);

namespace Fluid\ProductAlert\Block\Product\View;

use Magento\Framework\View\Element\Template;

/**
 * ItemOptions Block
 */
class ItemOptions extends Template
{
    const SIZE_CODE = 'product_size';

    /**
     * IsSizeOption
     *
     * @param string $code
     *
     * @return bool
     */
    public function isSizeOption(string $code): bool
    {
        return $code == self::SIZE_CODE;
    }
}
