<?php

namespace Fluid\Catalog\Observer;

use Magento\Framework\App\RequestInterface;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Serialize\SerializerInterface;
class LinkedProductsObserver implements ObserverInterface
{
    const LINKED_PRODUCTS_ATTRIBUTE_CODE = 'linked_products';

    /**
     * Constructor
     * @param RequestInterface $request
     * @param SerializerInterface $serializer
     */
    public function __construct(
        protected RequestInterface $request,
        protected SerializerInterface $serializer
    ) {}

    /**
     * @param Observer $observer
     */
    public function execute(Observer $observer)
    {
        /** @var $product \Magento\Catalog\Model\Product */
        $product = $observer->getEvent()->getDataObject();
        $linkedProducts = $product->getLinkedProducts();

        if (!empty($linkedProducts)) {
            $product->setLinkedProducts(
                $this->serializer->serialize($this->collectSkus($linkedProducts))
            );
        }
    }

    /**
     * @param $linkedProducts
     * @return array
     */
    private function collectSkus($linkedProducts): array
    {
        $data = [];

        if (!is_array($linkedProducts)) {
            $linkedProducts = $this->serializer->unserialize($linkedProducts);
        }

        foreach ($linkedProducts as $sku) {
            if (isset($sku['sku'])) {
                $data[] = $sku['sku'];
            }
        }

        return $data;
    }
}
