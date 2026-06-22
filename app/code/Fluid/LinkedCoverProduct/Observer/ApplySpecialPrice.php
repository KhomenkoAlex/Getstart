<?php

namespace Fluid\LinkedCoverProduct\Observer;

use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;

class ApplySpecialPrice implements ObserverInterface
{
    public function __construct(
        \Magento\Framework\App\RequestInterface $request,
        \Magento\Catalog\Model\ProductRepository $productRepository
    ) {
        $this->request = $request;
        $this->productRepository = $productRepository;
    }

    /**
     * @param Observer $observer
     * @return $this|void
     */
    public function execute(Observer $observer)
    {
        $parentProductId = $this->request->getParam('parent') ?? '';

        if (!empty($parentProductId)) {

            try {
                $parentProduct = $this->productRepository->getById($parentProductId);
            } catch (\Exception $e) {
                return $this;
            }
            
            $linkedProductSku1 = $parentProduct->getData('linked_product_1') ?? '';
            $linkedProductSku2 = $parentProduct->getData('linked_product_2') ?? '';
            $linkedProductSpecialPrice1 = $parentProduct->getData('linked_product_1_special_price') ?? '';
            $linkedProductSpecialPrice2 = $parentProduct->getData('linked_product_2_special_price') ?? '';

            $item = $observer->getEvent()->getData('quote_item');

            switch ($item->getSku()) {
                case $linkedProductSku1:
                    $price = $linkedProductSpecialPrice1;
                    break;
                case $linkedProductSku2;
                    $price = $linkedProductSpecialPrice2;
                    break;
                default:
                    $price = null;
            }

            if (!empty($price)) {
                $item->setCustomPrice($price);
                $item->setOriginalCustomPrice($price);
                $item->getProduct()->setIsSuperMode(true);
            }
        }
    }
}
