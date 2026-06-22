<?php declare(strict_types=1);
/**
 * Copyright © 2022 Amazon. All rights reserved.
 */
namespace Amazonfulfillment\AmazonMCF\Model;

use Magento\Framework\Model\AbstractModel;

class InventorySyncinfo extends AbstractModel
{
    /**
     * Set resource model
     */
    public function _construct()
    {
        $this->_init(\Amazonfulfillment\AmazonMCF\Model\ResourceModel\InventorySyncinfo::class);
    }
}
