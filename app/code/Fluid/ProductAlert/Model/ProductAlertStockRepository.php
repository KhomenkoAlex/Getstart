<?php

declare(strict_types = 1);

namespace Fluid\ProductAlert\Model;

use Fluid\ProductAlert\Api\ProductAlertStockRepositoryInterface;
use Fluid\ProductAlert\Model\ResourceModel\Stock as ResourceModel;
use Fluid\ProductAlert\Model\ResourceModel\Stock\Collection;
use Fluid\ProductAlert\Model\ResourceModel\Stock\CollectionFactory;
use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\Api\SearchCriteria\CollectionProcessorInterface;
use Magento\Framework\Api\SearchResultsInterface;
use Magento\Framework\Api\SearchResultsInterfaceFactory;
use Magento\ProductAlert\Model\Stock;
use Magento\ProductAlert\Model\StockFactory;

/**
 * Product Alert Stock Repository Implementation
 */
class ProductAlertStockRepository implements ProductAlertStockRepositoryInterface
{
    /** @var ResourceModel */
    protected $resource;

    /** @var StockFactory */
    protected $stockFactory;

    /** @var CollectionFactory */
    protected $collectionFactory;

    /** @var CollectionProcessorInterface */
    protected $collectionProcessor;

    /** @var SearchResultsInterfaceFactory */
    protected $searchResultFactory;

    /**
     * ProductAlertStockRepository constructor.
     *
     * @param ResourceModel $resource
     * @param StockFactory $stockFactory
     * @param CollectionFactory $collectionFactory
     * @param CollectionProcessorInterface $collectionProcessor
     * @param SearchResultsInterfaceFactory $searchResultFactory
     */
    public function __construct(
        ResourceModel $resource,
        StockFactory $stockFactory,
        CollectionFactory $collectionFactory,
        CollectionProcessorInterface $collectionProcessor,
        SearchResultsInterfaceFactory $searchResultFactory
    ) {
        $this->resource = $resource;
        $this->stockFactory = $stockFactory;
        $this->collectionFactory = $collectionFactory;
        $this->collectionProcessor = $collectionProcessor;
        $this->searchResultFactory = $searchResultFactory;
    }

    /**
     * @inheritDoc
     */
    public function create(array $data = []): Stock
    {
        return $this->stockFactory->create($data);
    }

    /**
     * @inheritDoc
     */
    public function isUnique(Stock $stock): bool
    {
        return $this->resource->isUnique($stock);
    }

    /**
     * @inheritDoc
     */
    public function save(Stock $stock): void
    {
        $this->resource->save($stock);
    }

    /**
     * @inheritDoc
     */
    public function getGuestTokenByEmail(string $email): ?string
    {
        return $this->resource->getGuestTokenByEmail($email);
    }

    /**
     * @inheritDoc
     */
    public function delete(Stock $stock): void
    {
        $this->resource->delete($stock);
    }

    /**
     * @inheritDoc
     */
    public function loadBy(Stock $stock): Stock
    {
        $this->resource->loadBy($stock);

        return $stock;
    }

    /**
     * @inheritDoc
     */
    public function deleteGuest(string $token): void
    {
        $this->resource->deleteGuest($token);
    }

    /**
     * @inheritDoc
     */
    public function deleteCustomer(int $customerId): void
    {
        $this->resource->deleteCustomer($this->create(), $customerId);
    }

    /**
     * @inheritDoc
     */
    public function getList(SearchCriteriaInterface $searchCriteria): SearchResultsInterface
    {
        /** @var Collection $collection */
        $collection = $this->collectionFactory->create();
        $this->collectionProcessor->process($searchCriteria, $collection);
        $collection->load();

        $searchResult = $this->searchResultFactory->create();
        $searchResult->setSearchCriteria($searchCriteria);
        $searchResult->setItems($collection->getItems());
        $searchResult->setTotalCount($collection->getSize());

        return $searchResult;
    }
}
