<?php

declare(strict_types = 1);

namespace Fluid\ProductAlert\Observer\Customer\RegisterSuccess;

use Magento\Customer\Api\Data\CustomerInterface;
use Magento\Framework\App\ResourceConnection;
use Magento\Framework\DB\Adapter\AdapterInterface;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;

/**
 * Assign Stock Customer Id by Email
 */
class AssignStockCustomerId implements ObserverInterface
{
    /** @var ResourceConnection */
    protected $resource;

    /** @var AdapterInterface */
    protected $connection;

    /**
     * AssignStockCustomerId constructor.
     *
     * @param ResourceConnection $resourceConnection
     */
    public function __construct(ResourceConnection $resourceConnection)
    {
        $this->resource = $resourceConnection;
        $this->connection = $resourceConnection->getConnection();
    }

    /**
     * @inheritDoc
     */
    public function execute(Observer $observer)
    {
        /** @var CustomerInterface $customer */
        $customer = $observer->getData('customer');

        $this->connection->update(
            $this->resource->getTableName('product_alert_stock'),
            ['customer_id' => $customer->getId()],
            ['email = ?' => $customer->getEmail()]
        );
    }
}
