<?php declare(strict_types=1);
/**
 * Copyright © 2022 Amazon. All rights reserved.
 */
namespace Amazonfulfillment\AmazonMCF\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class InventorySyncinfo extends AbstractDb
{

    /**
     * Initialize resource model
     *
     * @return void
     */
    public function _construct()
    {
        $this->_init("mcf_inventory_sync_info", "id");
    }
}
