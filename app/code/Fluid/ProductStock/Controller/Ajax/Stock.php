<?php

namespace Fluid\ProductStock\Controller\Ajax;

use Magento\Catalog\Api\Data\ProductInterface;
use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\ConfigurableProduct\Model\ResourceModel\Product\Type\Configurable as ConfigurableProduct;
use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\Result\JsonFactory;
use Magento\Framework\Controller\ResultFactory;
use Magento\InventorySales\Model\GetProductSalableQty;
use Psr\Log\LoggerInterface;

class Stock extends Action
{
    /**
     * @var ProductHelper
     */
    protected $productHelper;

    /**
     * @var GetProductSalableQty
     */
    protected $getProductSalableQty;

    /**
     * @var LoggerInterface
     */
    protected $logger;

    /**
     * @var bool
     */
    protected $isInStock;

    /**
     * @var JsonFactory
     */
    protected $json;

    /**
     * @var bool
     */
    protected $almostGone;

    /**
     * @var bool
     */
    protected $isOutOfStock;

    /**
     * @var ProductRepositoryInterface
     */
    protected $productRepository;

    /**
     * @var ConfigurableProduct
     */
    protected $configurableProductResource;

    /**
     * @param Context $context
     * @param GetProductSalableQty $getProductSalableQty
     * @param JsonFactory $json
     * @param LoggerInterface $logger
     * @param ProductRepositoryInterface $productRepository
     * @param ConfigurableProduct $configurableProductResource
     */
    public function __construct(
        Context $context,
        GetProductSalableQty $getProductSalableQty,
        JsonFactory $json,
        LoggerInterface $logger,
        ProductRepositoryInterface $productRepository,
        ConfigurableProduct $configurableProductResource
    ) {
        parent::__construct($context);
        $this->getProductSalableQty = $getProductSalableQty;
        $this->logger = $logger;
        $this->json = $json;
        $this->productRepository = $productRepository;
        $this->configurableProductResource = $configurableProductResource;
        $this->isInStock = false;
        $this->almostGone = false;
        $this->isOutOfStock = false;
    }

    public function execute()
    {
        $resultRedirect = $this->resultFactory->create(ResultFactory::TYPE_REDIRECT);
        if ($this->getRequest()->getParam('is_ajax')) {
            $data = [];
            $request = $this->getRequest();
            $parentProductId = $request->getParam('parent_id');
            $selectedOption = $request->getParam('selected_option');
            $configurableProduct = $this->productRepository->getById($parentProductId);
            $children = $configurableProduct->getTypeInstance()->getUsedProducts($configurableProduct);
            $selectedChild = $this->getSelectedConfigurableChild($children, (int) $selectedOption);

            if ($parentProductId) {
                if ($configurableProduct->getTypeId() === 'configurable' && empty($selectedOption)) {
                    $children = $configurableProduct->getTypeInstance()->getUsedProducts($configurableProduct);
                    foreach ($children as $child) {
                        $this->isPurchasable($child);
                    }
                } else {
                    $this->isPurchasable($selectedChild);
                    $this->isAlmostGone($selectedChild);
                    $this->isOutOfStock($selectedChild);
                }

                $data = [
                    "in_stock" => $this->isInStock,
                    "is_almost_gone" => $this->almostGone,
                    "is_out_of_stock" => $this->isOutOfStock
                ];
            }
            return $this->json->create()->setData($data);
        }

        return $resultRedirect->setPath('/');
    }

    /**
     * @param array $children
     * @param int $selectedOption
     * @return ProductInterface
     */
    protected function getSelectedConfigurableChild(array $children, int $selectedOption): ProductInterface
    {
        foreach ($children as $simpleProduct) {
            if ((int)$simpleProduct->getProductSize() === (int)$selectedOption) {
                $selectedChild = $simpleProduct;
                break;
            }
        }

        return $selectedChild;
    }

    /**
     * @param ProductInterface $product
     */
    public function isPurchasable(ProductInterface $product): void
    {
        try {
            if ($product->isSaleable() && $this->getProductSalableQty->execute($product->getSku(), 1) > 10) {
                $this->isInStock = true;
            }
        } catch (\Exception $e) {
            $this->logger->critical($e->getMessage());
        }
    }

    /**
     * @param ProductInterface $product
     *
     * @return void
     */
    public function isOutOfStock(ProductInterface $product): void
    {
        try {
            if (!$product->isSaleable() && $this->getProductSalableQty->execute($product->getSku(), 1) <= 0) {
                $this->isOutOfStock = true;
            }
        } catch (\Exception $e) {
            $this->logger->critical($e->getMessage());
        }
    }

    /**
     * @param ProductInterface $product
     *
     * @return void
     */
    public function isAlmostGone(ProductInterface $product)
    {
        try {
            if ($product->isSaleable() && $this->getProductSalableQty->execute($product->getSku(), 1) < 10) {
                $this->almostGone = $this->getProductSalableQty->execute($product->getSku(), 1);
            }
        } catch (\Exception $e) {
            $this->logger->critical($e->getMessage());
        }
    }
}
