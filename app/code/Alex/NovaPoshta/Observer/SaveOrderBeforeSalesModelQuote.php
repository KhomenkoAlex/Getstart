<?php

namespace Alex\NovaPoshta\Observer;

use Magento\Framework\DataObject\Copy;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Quote\Model\Quote;
use Magento\Sales\Model\Order;

class SaveOrderBeforeSalesModelQuote implements ObserverInterface
{
    public $objectCopyService;

    public function __construct(
        Copy $objectCopyService
    ) {
        $this->objectCopyService = $objectCopyService;
    }

    public function execute(Observer $observer)
    {
        $warehouseRegion = $observer->getEvent()->getQuote()->getWarehouseRegion();
        $warehouseCity = $observer->getEvent()->getQuote()->getWarehouseCity();
        $warehouseOffice = $observer->getEvent()->getQuote()->getWarehouseOffice();
        $order = $observer->getEvent()->getOrder();
        $order->setWarehouseRegion($warehouseRegion);
        $order->setWarehouseCity($warehouseCity);
        $order->setWarehouseOffice($warehouseOffice);

        return $this;
    }
}
