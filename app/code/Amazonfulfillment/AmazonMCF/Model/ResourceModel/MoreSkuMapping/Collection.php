<?php declare(strict_types=1);
/**
 * Copyright © 2022 Amazon. All rights reserved.
 */
namespace Amazonfulfillment\AmazonMCF\Model\ResourceModel\MoreSkuMapping;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

use Amazonfulfillment\AmazonMCF\Model\SkuMapping as RequestModel;
use Amazonfulfillment\AmazonMCF\Model\ResourceModel\SkuMapping as RequestResourceModel;

class Collection extends AbstractCollection
{
    /**
     * @var _idFieldName
     */
    protected $_idFieldName = 'entity_id';

    /**
     * Initialize resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init(
            RequestModel::class,
            RequestResourceModel::class
        );
    }
}
