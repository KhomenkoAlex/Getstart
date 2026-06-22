<?php declare(strict_types=1);
/**
 * Copyright © 2022 Amazon. All rights reserved.
 */
namespace Amazonfulfillment\AmazonMCF\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class Syncinfo extends AbstractDb
{

    /**
     * Initialize resource model
     *
     * @return void
     */
    public function _construct()
    {
        $this->_init("mcf_sync_info", "sync_id");
    }
}
