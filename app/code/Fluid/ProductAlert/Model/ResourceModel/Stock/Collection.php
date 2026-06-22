<?php

declare(strict_types = 1);

namespace Fluid\ProductAlert\Model\ResourceModel\Stock;

use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory as ProductCollectionFactory;
use Magento\ConfigurableProduct\Model\Product\ReadHandler;
use Magento\Framework\Data\Collection\Db\FetchStrategyInterface;
use Magento\Framework\Data\Collection\EntityFactoryInterface;
use Magento\Framework\DB\Adapter\AdapterInterface;
use Magento\Framework\Event\ManagerInterface;
use Magento\Framework\Model\ResourceModel\Db\AbstractDb;
use Magento\InventoryCatalog\Model\GetStockIdForCurrentWebsite;
use Magento\InventorySalesApi\Api\IsProductSalableInterface;
use Magento\ProductAlert\Model\ResourceModel\Stock\Collection as MagentoCollection;
use Psr\Log\LoggerInterface;

/**
 * Extension of Collection
 */
class Collection extends MagentoCollection
{
    /** @var ProductCollectionFactory */
    protected $productCollectionFactory;

    /** @var ReadHandler */
    protected $configurableReadHandler;

    /** @var IsProductSalableInterface */
    protected $isProductSalable;

    /** @var GetStockIdForCurrentWebsite */
    protected $getStockIdForCurrentWebsite;

    /**
     * Collection constructor.
     *
     * @param EntityFactoryInterface $entityFactory
     * @param LoggerInterface $logger
     * @param FetchStrategyInterface $fetchStrategy
     * @param ManagerInterface $eventManager
     * @param ProductCollectionFactory $productCollectionFactory
     * @param ReadHandler $configurableReadHandler
     * @param IsProductSalableInterface $isProductSalable
     * @param GetStockIdForCurrentWebsite $getStockIdForCurrentWebsite
     * @param AdapterInterface|null $connection
     * @param AbstractDb|null $resource
     * @SuppressWarnings(PHPMD.ExcessiveParameterList)
     */
    public function __construct(
        EntityFactoryInterface $entityFactory,
        LoggerInterface $logger,
        FetchStrategyInterface $fetchStrategy,
        ManagerInterface $eventManager,
        ProductCollectionFactory $productCollectionFactory,
        ReadHandler $configurableReadHandler,
        IsProductSalableInterface $isProductSalable,
        GetStockIdForCurrentWebsite $getStockIdForCurrentWebsite,
        AdapterInterface $connection = null,
        AbstractDb $resource = null
    ) {
        parent::__construct($entityFactory, $logger, $fetchStrategy, $eventManager, $connection, $resource);
        $this->productCollectionFactory = $productCollectionFactory;
        $this->configurableReadHandler = $configurableReadHandler;
        $this->isProductSalable = $isProductSalable;
        $this->getStockIdForCurrentWebsite = $getStockIdForCurrentWebsite;
    }

    /**
     * @inheritDoc
     * @SuppressWarnings(PHPMD.CamelCaseMethodName)
     */
    protected function _afterLoad()
    {
        $productIds = $this->getItemsColumnValue('product_id');
        $productIds = array_merge($productIds, $this->getItemsColumnValue('configurable_id'));
        $productIds = array_filter(array_unique($productIds));
        if (empty($productIds)) {
            return $this;
        }
        $collection = $this->productCollectionFactory->create();
        $collection->addAttributeToSelect('*');
        $collection->addIdFilter($productIds);
        $products = $collection->getItems();
        $stockId = $this->getStockIdForCurrentWebsite->execute();
        /** @var Product $product */
        foreach ($products as $product) {
            $this->configurableReadHandler->execute($product);
            $product->setData('is_salable', (int) $this->isProductSalable->execute($product->getSku(), $stockId));
        }
        foreach ($this->_items as $item) {
            $item['product'] = $products[$item->getProductId()] ?? null;
            if ($item->getData('configurable_id')) {
                $item['configurable'] = $products[$item->getData('configurable_id')] ?? null;
            }
        }

        return parent::_afterLoad();
    }

    /**
     * Get Items Column Value
     *
     * @param string $column
     *
     * @return array
     */
    protected function getItemsColumnValue(string $column): array
    {
        $result = [];
        foreach ($this->_items as $item) {
            $result[] = $item->getData($column);
        }

        return $result;
    }
}
