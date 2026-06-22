<?php

declare(strict_types = 1);

namespace Fluid\ProductAlert\ViewModel;

use Exception;
use Magento\Catalog\Api\Data\ProductExtension;
use Magento\Catalog\Block\Product\Image;
use Magento\Catalog\Block\Product\ImageFactory;
use Magento\Catalog\Model\Product;
use Magento\Catalog\Pricing\Price\FinalPrice;
use Magento\ConfigurableProduct\Model\Product\Type\Configurable\Attribute;
use Magento\Customer\Model\Session as CustomerSession;
use Magento\Eav\Model\Entity\Attribute\FrontendLabel;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\App\Http\Context;
use Magento\Framework\App\ObjectManager;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Pricing\Render;
use Magento\Framework\View\Element\Block\ArgumentInterface;
use Magento\Framework\View\Element\BlockInterface;
use Magento\Framework\View\LayoutFactory;
use Magento\Framework\View\LayoutInterface;
use Magento\Store\Model\ScopeInterface;

/**
 * Stock Alert View Model
 */
class Stock implements ArgumentInterface
{
    /** @var ImageFactory */
    protected $imageProvider;

    /** @var LayoutInterface */
    protected $layout;

    /** @var LayoutFactory */
    protected $layoutFactory;

    /** @var LayoutInterface */
    protected $itemOptionsLayout;

    /**
     * Core store config.
     *
     * @var ScopeConfigInterface
     */
    protected $scopeConfig;

    /**
     * @var CustomerSession
     */
    protected $customerSession;

    /**
     * @var Context
     */
    protected $httpContext;

    /**
     * @param ImageFactory $imageProvider
     * @param LayoutInterface $layout
     * @param LayoutFactory $layoutFactory
     * @param ScopeConfigInterface $scopeConfig
     * @param Context $httpContext
     * @param CustomerSession|null $customerSession
     */
    public function __construct(
        ImageFactory $imageProvider,
        LayoutInterface $layout,
        LayoutFactory $layoutFactory,
        ScopeConfigInterface $scopeConfig,
        Context $httpContext,
        CustomerSession $customerSession = null
    ) {
        $this->imageProvider = $imageProvider;
        $this->layout = $layout;
        $this->itemOptionsLayout = $layoutFactory->create(['cacheable' => $layout->isCacheable()]);
        $this->scopeConfig = $scopeConfig;
        $this->httpContext = $httpContext;
        $this->customerSession = $customerSession ?: ObjectManager::getInstance()->get(CustomerSession::class);
    }

    /**
     * Retrieve Product Image.
     *
     * @param Product $product
     * @param string $imageId
     * @param array $attributes
     *
     * @return Image
     * @throws Exception
     */
    public function getImage(Product $product, string $imageId, array $attributes = []): Image
    {
        return $this->imageProvider->create($product, $imageId, $attributes);
    }

    /**
     * Get Product Price.
     *
     * @param Product $product
     *
     * @param array $arguments
     *
     * @return string
     */
    public function getProductPriceHtml(Product $product, array $arguments = []): string
    {
        $arguments = array_merge(
            [
                'include_container' => true,
                'display_minimal_price' => true,
                'zone' => Render::ZONE_ITEM_LIST,
                'list_category_page' => true,
            ],
            $arguments
        );

        $htmlPrice = $this->getPriceRender()->render(FinalPrice::PRICE_CODE, $product, $arguments);
        return str_replace('<span class="old-price">', '<br><span class="old-price">', $htmlPrice);
    }

    /**
     * Get Price Render
     *
     * @return BlockInterface
     */
    protected function getPriceRender(): BlockInterface
    {
        $block = $this->layout->getBlock('product.price.render.default');
        if (!$block) {
            $block = $this->layout->createBlock(
                Render::class,
                '',
                ['data' => ['price_render_handle' => 'catalog_product_prices']]
            );
        }
        $block->setData('is_product_list', true);

        return $block;
    }

    /**
     * Get Item Options
     *
     * @param Product $simple
     *
     * @param Product|null $configurable
     *
     * @return array
     */
    public function getItemOptions(Product $simple, ?Product $configurable): array
    {
        $itemOptions = [];

        if ($simple->getData('product_size')) {
            $itemOptions[] = [
                'code'  => 'product_size',
                'value' => $simple->getAttributeText('product_size'),
            ];
        }

        if (!$configurable) {
            return $itemOptions;
        }

        /** @var ProductExtension $extensionAttributes */
        $extensionAttributes = $configurable->getExtensionAttributes();
        if (!$extensionAttributes) {
            return $itemOptions;
        }
        $options = $extensionAttributes->getConfigurableProductOptions() ?? [];
        /** @var Attribute $option */
        foreach ($options as $option) {
            $attribute = $option->getProductAttribute();
            if (!$attribute) {
                continue;
            }
            /** @var FrontendLabel $label */
            $label = current($attribute->getFrontendLabels()) ?? null;
            if (!$label) {
                continue;
            }
            $itemOptions[] = [
                'code'  => $attribute->getAttributeCode(),
                'label' => $label->getLabel(),
                'value' => $simple->getAttributeText($attribute->getAttributeCode()),
            ];
        }

        return $itemOptions;
    }

    /**
     * Get Item Options HTML
     *
     * @param Product $simple
     * @param Product|null $configurable
     *
     * @return string
     * @throws LocalizedException
     */
    public function getItemOptionsHtml(Product $simple, ?Product $configurable): string
    {
        $itemOptions = $this->getItemOptions($simple, $configurable);
        if (!$itemOptions) {
            return '';
        }
        $this->itemOptionsLayout->getUpdate()->addHandle('product_alert_stock_item_options')->load();
        $this->itemOptionsLayout->generateXml();
        $this->itemOptionsLayout->generateElements();

        $block = $this->itemOptionsLayout->getBlock('render.stock.item.options');
        $block->setData('item_options', $itemOptions);

        return $block->toHtml();
    }

    /**
     * Get store name.
     *
     * @return string
     */
    public function getStoreName(): string
    {
        return strtoupper($this->scopeConfig->getValue(
            'general/store_information/name',
            ScopeInterface::SCOPE_STORE
        ) ?? '');
    }

    /**
     * @return string
     */
    public function getCustomerEmail(): string
    {
        return $this->getCustomerIsLoggedIn() ? ($this->httpContext->getValue('customer_email') ?? '') : '';
    }

    /**
     * @return bool
     */
    private function getCustomerIsLoggedIn(): bool
    {
        return (bool)$this->httpContext->getValue(\Magento\Customer\Model\Context::CONTEXT_AUTH);
    }
}

