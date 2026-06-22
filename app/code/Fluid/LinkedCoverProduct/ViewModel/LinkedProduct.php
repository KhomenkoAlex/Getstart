<?php

namespace Fluid\LinkedCoverProduct\ViewModel;

use Magento\Catalog\Model\Product;
use Magento\Framework\App\ActionInterface;

class LinkedProduct implements \Magento\Framework\View\Element\Block\ArgumentInterface
{
    private $addToCartUrl = [];

    private $linkedProducts = [];

    /**
     * @param \Magento\Catalog\Model\ResourceModel\Product\CollectionFactory $productCollectionFactory
     * @param \Magento\Catalog\Model\ProductRepository $productRepository
     * @param \Magento\Checkout\Helper\Cart $cartHelper
     * @param \Magento\Framework\Data\Helper\PostHelper $postHelper
     * @param \Magento\Checkout\Helper\Data $checkoutHelper
     * @param \Magento\Catalog\Block\Product\ImageFactory $imageFactory
     * @param \Magento\Framework\Module\Manager $moduleManager
     */
    public function __construct(
        \Magento\Catalog\Model\ResourceModel\Product\CollectionFactory $productCollectionFactory,
        \Magento\Catalog\Model\ProductRepository $productRepository,
        \Magento\Checkout\Helper\Cart $cartHelper,
        \Magento\Framework\Data\Helper\PostHelper $postHelper,
        \Magento\Checkout\Helper\Data $checkoutHelper,
        \Magento\Catalog\Block\Product\ImageFactory $imageFactory,
        \Magento\Framework\Module\Manager $moduleManager
    ) {
        $this->productCollectionFactory = $productCollectionFactory;
        $this->productRepository = $productRepository;
        $this->cartHelper = $cartHelper;
        $this->postHelper = $postHelper;
        $this->checkoutHelper = $checkoutHelper;
        $this->imageFactory = $imageFactory;
        $this->moduleManager = $moduleManager;
    }

    /**
     * @param $product
     * @return array|\Magento\Catalog\Model\ResourceModel\Product\Collection
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getLinkedProducts($product)
    {
        $result = [];
        $product = $this->productRepository->getById($product->getId());

        $linkedProductSku1 = $product->getData('linked_product_1') ?? '';
        $linkedProductSku2 = $product->getData('linked_product_2') ?? '';
        $linkedProductSpecialPrice1 = $product->getData('linked_product_1_special_price') ?? '';
        $linkedProductSpecialPrice2 = $product->getData('linked_product_2_special_price') ?? '';

        if (!empty($linkedProductSku1)) {
            $this->linkedProducts[$linkedProductSku1] = $linkedProductSpecialPrice1;
        }
        if (!empty($linkedProductSku2)) {
            $this->linkedProducts[$linkedProductSku2] = $linkedProductSpecialPrice2;
        }

        $skus = [];
        if ($linkedProductSku1) {
            $skus[] = $linkedProductSku1;
        }

        if ($linkedProductSku2) {
            $skus[] = $linkedProductSku2;
        }

        foreach ($skus as $sku) {
            $this->getAddToCartUrlForProduct($sku);
        }

        /** @var $collection \Magento\Catalog\Model\ResourceModel\Product\Collection */
        if ($skus) {
            $result = $this->productCollectionFactory->create()
                ->addAttributeToSelect('*')
                ->addAttributeToFilter('status', array('eq' => 1))
                ->addAttributeToFilter('sku', ['in' => $skus])
                ->load();
        }

        return $result;
    }

    /**
     * @param $productSku
     * @return mixed|string
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getAddToCartUrlForProduct($productSku)
    {
        $product = $this->productRepository->get($productSku);

        if (empty($this->addToCartUrl[$product->getId()])) {
            $this->addToCartUrl[$product->getId()] = $this->cartHelper->getAddUrl($product);
        }

        return $this->addToCartUrl[$product->getId()];
    }

    /**
     * @param $product
     * @param $linkedProduct
     * @return string
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getAddToCartPostParams($product, $linkedProduct)
    {
        $url = $this->getAddToCartUrlForProduct($linkedProduct->getSku()) . 'parent/' . $product->getID();

        return $this->postHelper->getPostData($url, ['product' => $linkedProduct->getEntityId()]);
    }

    /**
     * @param $product
     * @return mixed
     */
    public function getProductUrl($product)
    {
        return $product->getUrlModel()->getUrl($product);
    }

    /**
     * @param $product
     * @return bool
     */
    public function hasProductUrl($product)
    {
        return $product->getUrlModel()->getUrl($product) ? true : false;
    }

    /**
     * @param $linkedProduct
     * @return int|mixed
     */
    public function getNewPrice($linkedProduct)
    {
        return $this->linkedProducts[$linkedProduct->getSku()] ?? null;
    }

    /**
     * @param $price
     * @return string
     */
    public function formatPrice($price)
    {
        return $this->checkoutHelper->formatPrice($price);
    }

    /**
     * @param $product
     * @param $imageId
     * @param $attributes
     * @return \Magento\Catalog\Block\Product\Image
     */
    public function getImage($product, $imageId, $attributes = [])
    {
        return $this->imageFactory->create($product, $imageId, $attributes);
    }

    /**
     * Returns if module enabled or not
     *
     * @return bool
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function isEnabled()
    {
        return $this->moduleManager->isEnabled('Fluid_LinkedCoverProduct');
    }
}
