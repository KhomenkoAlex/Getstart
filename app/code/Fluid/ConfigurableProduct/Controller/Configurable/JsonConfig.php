<?php

namespace Fluid\ConfigurableProduct\Controller\Configurable;

use Magento\Catalog\Api\Data\ProductInterface;
use Magento\ConfigurableProduct\Model\Product\Type\Configurable;
use Magento\Framework\Serialize\Serializer\Json;
use Magento\ConfigurableProduct\Model\ResourceModel\Product\Type\Configurable\Attribute\Collection;

class JsonConfig implements \Magento\Framework\App\Action\HttpGetActionInterface
{
    /** @var \Magento\Framework\App\RequestInterface  */
    private $request;
    /** @var \Magento\Framework\Controller\Result\JsonFactory  */
    private $resultFactory;
    /** @var \Magento\Catalog\Api\ProductRepositoryInterface  */
    private $productRepository;
    /** @var \Magento\InventorySales\Model\GetProductSalableQty  */
    private $getProductSalableQty;
    /** @var \Magento\ConfigurableProduct\Block\Product\View\Type\ConfigurableFactory  */
    private $blockFactory;
    /** @var \Magento\Catalog\Helper\Product  */
    private $helper;

    /**
     * @var Json
     */
    protected $json;

    public function __construct(
        \Magento\Framework\App\RequestInterface $request,
        \Magento\Framework\Controller\Result\JsonFactory $resultFactory,
        \Magento\Catalog\Api\ProductRepositoryInterface $productRepository,
        \Magento\InventorySales\Model\GetProductSalableQty $getProductSalableQty,
        \Magento\ConfigurableProduct\Block\Product\View\Type\ConfigurableFactory $blockFactory,
        \Magento\Catalog\Helper\Product $helper,
        Json $json
    ) {
        $this->request = $request;
        $this->resultFactory = $resultFactory;
        $this->productRepository = $productRepository;
        $this->getProductSalableQty = $getProductSalableQty;
        $this->blockFactory = $blockFactory;
        $this->helper = $helper;
        $this->json = $json;
    }

    public function execute()
    {
        $result = $this->resultFactory->create();

        $productId = $this->request->getParam('id');
        try {
            $product = $this->productRepository->getById($productId);
        } catch (\Magento\Framework\Exception\NoSuchEntityException $e) {
            return $result->setData([
                'error' => $e->getMessage(),
            ]);
        }

        if (\Magento\ConfigurableProduct\Model\Product\Type\Configurable::TYPE_CODE !== $product->getTypeId()) {
            return $result->setData([
                'error' => __('Only configurable products supported.')
            ]);
        }

        /** @var \Magento\ConfigurableProduct\Block\Product\View\Type\Configurable $block */
        $block = $this->blockFactory->create();
        $block->setData('product', $product);
        $product = $block->getProduct();
        $typeInstance = $product->getTypeInstance();
        if (!$typeInstance instanceof \Magento\ConfigurableProduct\Model\Product\Type\Configurable) {
            return $result->setData([
                'error' => __('Invalid type instance.')
            ]);
        }

        /** @var \Magento\ConfigurableProduct\Model\Product\Type\Configurable $typeInstance */
        $allProducts = $typeInstance->getUsedProducts($product, null);
        $allowProducts = array_filter($allProducts, function ($childProduct) {
            if ((int)$childProduct->getStatus() !== \Magento\Catalog\Model\Product\Attribute\Source\Status::STATUS_ENABLED) {
                return false;
            }

            return $this->getProductSalableQty->execute(
                $childProduct->getSku(),
                \Magento\CatalogInventory\Model\Stock::DEFAULT_STOCK_ID
            ) > 0;
        });
        //$block->setData('allow_products', $allowProducts);
        $this->helper->setSkipSaleableCheck(true);
        $config = $block->getJsonConfig();

        $config = $this->json->unserialize($config);
        $outOfStock = $this->getOutOfStockConfigurableChilds($product, array_diff_key($allProducts, $allowProducts));
        $config['out_of_stock'] = $outOfStock['out_of_stock'] ?? [];

        return $result->setJsonData($this->json->serialize($config));
    }

    /**
     * @param ProductInterface $product
     * @param array $allProducts
     *
     * @return array
     */
    protected function getOutOfStockConfigurableChilds(ProductInterface $product, array $allProducts): array
    {
        return $this->getOptions($product, $allProducts);
    }

    /**
     * @param $currentProduct
     * @param $allowedProducts
     * @return array
     */
    public function getOptions($currentProduct, $allowedProducts): array
    {
        $options = [];
        $allowAttributes = $this->getAllowAttributes($currentProduct);

        foreach ($allowedProducts as $product) {
            $productId = $product->getId();
            foreach ($allowAttributes as $attribute) {
                $productAttribute = $attribute->getProductAttribute();
                $productAttributeId = $productAttribute->getId();
                $attributeValue = $product->getData($productAttribute->getAttributeCode());
                $this->helper->setSkipSaleableCheck(true);
                $options['out_of_stock'][$productAttributeId][$attributeValue][] = $productId;
            }
        }

        return $options;
    }

    /**
     * @param ProductInterface $product
     * @return array|Collection
     */
    protected function getAllowAttributes(ProductInterface $product): array|Collection
    {
        return ($product->getTypeId() == Configurable::TYPE_CODE)
            ? $product->getTypeInstance()->getConfigurableAttributes($product)
            : [];
    }
}
