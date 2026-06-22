<?php

namespace Fluid\LinkedCoverProduct\Observer;

use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Quote\Api\CartItemRepositoryInterface;

class RemoveLinkedCoverProduct implements ObserverInterface
{
    /**
     * @param CartItemRepositoryInterface $quoteItemRepository
     */
    public function __construct(
        protected CartItemRepositoryInterface $quoteItemRepository
    ) {}

    /**
     * @param Observer $observer
     * @return void
     */
    public function execute(Observer $observer)
    {
        $item = $observer->getEvent()->getQuoteItem();

        $product = $item->getProduct();
        $linkedProduct1 = $product->getResource()->getAttributeRawValue($product->getEntityId(), 'linked_product_1', 1);
        $linkedProduct1Price = $product->getResource()->getAttributeRawValue($product->getEntityId(), 'linked_product_1_special_price', 1);

        $linkedProduct2 = $product->getResource()->getAttributeRawValue($product->getEntityId(), 'linked_product_2', 1);
        $linkedProduct2Price = $product->getResource()->getAttributeRawValue($product->getEntityId(), 'linked_product_2_special_price', 1);

        $linkedProducts = [
            ['sku' => $linkedProduct1, 'price' => $linkedProduct1Price],
            ['sku' => $linkedProduct2, 'price' => $linkedProduct2Price]
        ];

        $quote = $item->getQuote();
        $quoteId = $quote->getEntityId();
        $items = $quote->getAllItems();
        foreach ($items as $item) {
            $itemSku = $item->getSku();
            $itemPrice = $item->getOriginalCustomPrice();

            foreach ($linkedProducts as $linkedProduct) {
                if ($linkedProduct['sku'] == $itemSku && $linkedProduct['price'] == $itemPrice) {
                    $this->quoteItemRepository->deleteById($quoteId, $item->getItemId());
                }
            }
        }
    }
}