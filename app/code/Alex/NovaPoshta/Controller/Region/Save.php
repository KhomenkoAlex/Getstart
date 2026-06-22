<?php

declare(strict_types=1);

namespace Alex\NovaPoshta\Controller\Region;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\App\Action\Context;

class Save extends Action implements HttpGetActionInterface
{
    public function __construct(
        Context $context,
        \Magento\Checkout\Model\Session $checkoutSession,
        \Alex\NovaPoshta\Model\Quote $quote,
        \Magento\Framework\App\Request\Http $request,
        \Alex\NovaPoshta\Model\Warehouse $warehouse,
        \Magento\Framework\View\Result\PageFactory $pageFactory
    ) {
        parent::__construct($context);
        $this->checkoutSession = $checkoutSession;
        $this->quote = $quote;
        $this->request = $request;
        $this->warehouse = $warehouse;
        $this->resultPageFactory = $pageFactory;
    }


    public function execute()
    {
        $cities = [];
        $warehouseRegion= $this->request->getParam('region') ?? '';
        // update quote
        $quote = $this->checkoutSession->getQuote();
        $quote->setWarehouseRegion($warehouseRegion);
        $quoteIsUpdated = $this->quote->updateQuote($quote);

        $resultPage = $this->resultPageFactory->create();
        $block = $resultPage->getLayout()
            ->getBlock('novaposhta_city.content')
            ->setData('region', $warehouseRegion)
            ->toHtml();

        $this->getResponse()->setBody($block);
    }
}
