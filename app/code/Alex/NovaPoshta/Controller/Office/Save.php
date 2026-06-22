<?php

declare(strict_types=1);

namespace Alex\NovaPoshta\Controller\Office;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\ResponseInterface;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\App\Action\Context;

class Save extends Action implements HttpGetActionInterface
{
    public function __construct(
        ResponseInterface $response,
        \Magento\Checkout\Model\Session $checkoutSession,
        \Alex\NovaPoshta\Model\Quote $quote,
        \Magento\Framework\App\Request\Http $request,
        Context $context,
        \Alex\NovaPoshta\Model\Warehouse $warehouse
    ) {
        parent::__construct($context);
        $this->response = $response;
        $this->checkoutSession = $checkoutSession;
        $this->quote = $quote;
        $this->request = $request;
        $this->warehouse = $warehouse;
    }

    public function execute()
    {
        $warehouseOffice= $this->request->getParam('office') ?? '';
        // update quote
        $quote = $this->checkoutSession->getQuote();
        $quote->setWarehouseOffice($warehouseOffice);
        $quoteIsUpdated = $this->quote->updateQuote($quote);
    }
}
