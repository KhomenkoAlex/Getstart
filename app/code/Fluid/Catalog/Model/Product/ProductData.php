<?php

namespace Fluid\Catalog\Model\Product;

use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Catalog\Model\Product;
use Magento\CatalogUrlRewrite\Model\ProductUrlRewriteGenerator;
use Magento\Framework\Api\SearchCriteriaBuilder;
use Magento\Framework\Serialize\SerializerInterface;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Swatches\Helper\Data;
use Magento\UrlRewrite\Model\UrlFinderInterface;
use Magento\UrlRewrite\Service\V1\Data\UrlRewrite;

class ProductData
{
    /**
     * LinkedProducts constructor.
     *
     * @param ProductRepositoryInterface $productRepository
     * @param SearchCriteriaBuilder $searchCriteriaBuilder
     * @param StoreManagerInterface $storeManager
     * @param UrlFinderInterface $urlFinder
     * @param SerializerInterface $serializer
     * @param Data $swatchHelper
     */
    public function __construct(
        protected ProductRepositoryInterface $productRepository,
        protected SearchCriteriaBuilder $searchCriteriaBuilder,
        protected StoreManagerInterface $storeManager,
        protected UrlFinderInterface $urlFinder,
        protected SerializerInterface $serializer,
        protected Data $swatchHelper
    ) {}

    /**
     * @param $skus
     * @return array
     */
    public function getLinkedProducts($skus): array
    {

        $searchCriteria = $this->searchCriteriaBuilder->addFilter(
            'sku',
            $this->serializer->unserialize($skus),
            'in'
        )->create();
        $products = $this->productRepository->getList($searchCriteria)->getItems();

        return $this->collectDataFromProducts($products);
    }

    /**
     * @param Product $product
     * @return array
     */
    public function getProductColorData(Product $product): array
    {
        $colorData = [];

        $colorData['label'] = $this->getProductColorLabel($product);
        $colorData['value'] = $this->getProductColorSwatchHex($product);

        return $colorData;
    }

    /**
     * @param array $products
     * @return array
     */
    protected function collectDataFromProducts( array $products): array
    {
        $data = [];

        foreach ($products as $product) {
            $data[] = [
                'sku' => $this->getProductSku($product),
                'product_colour' => $this->getProductColorLabel($product),
                'hex_value' => $this->getProductColorSwatchHex($product),
                'url' => $this->getProductUrl($product)
            ];
        }

        return $data;
    }

    /**
     * @param Product $product
     * @return string
     */
    protected function getProductColorLabel(Product $product): string
    {
        return $product->getProductColour() ?
            $this->getOptionLabelByValue($product, 'product_colour', $product->getProductColour())
            : '';
    }

    /**
     * @param Product $product
     * @return string
     */
    protected function getProductSku(Product $product): string
    {
        return $product->getSku();
    }

    /**
     * @param Product $product
     * @return string
     */
    protected function getProductUrl(Product $product): string
    {
        $baseUrl = $this->storeManager->getDefaultStoreView()->getBaseUrl();
        $url = $this->urlFinder->findOneByData([
            UrlRewrite::ENTITY_ID => $product->getId(),
            UrlRewrite::ENTITY_TYPE => ProductUrlRewriteGenerator::ENTITY_TYPE,
            UrlRewrite::STORE_ID => $this->storeManager->getDefaultStoreView()->getId()
        ]);

        if ($url == null) {
            return $baseUrl . $product->getUrlKey();
        }
        return $baseUrl . $url->getRequestPath();
    }


    /**
     * @param Product $product
     *
     * @return string|null
     */
    protected function getProductColorSwatchHex(Product $product): ?string
    {
        $swatchData = $this->swatchHelper->getSwatchesByOptionsId([$product->getProductColour()]);

        return isset($swatchData[$product->getProductColour()]['value']) ? $swatchData[$product->getProductColour()]['value'] : null;
    }

    /**
     * @param Product $product
     * @param string $attributeCode
     * @param int $optionId
     *
     * @return string
     */
    public function getOptionLabelByValue(Product $product, string $attributeCode, int $optionId): string
    {
        $isAttributeExist = $product->getResource()->getAttribute($attributeCode);
        $optionText = '';
        if ($isAttributeExist && $isAttributeExist->usesSource()) {
            $optionText = $isAttributeExist->getSource()->getOptionText($optionId);
        }
        return $optionText;
    }
}
