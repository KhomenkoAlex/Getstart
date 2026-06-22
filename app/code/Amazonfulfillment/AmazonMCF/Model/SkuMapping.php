<?php declare(strict_types=1);
/**
 * Copyright © 2022 Amazon. All rights reserved.
 */
namespace Amazonfulfillment\AmazonMCF\Model;

use Magento\Framework\Model\AbstractModel;

class SkuMapping extends AbstractModel
{
    /**
     * Set resource model
     */
    public function _construct()
    {
        $this->_init(\Amazonfulfillment\AmazonMCF\Model\ResourceModel\SkuMapping::class);
    }
}
