<?php
declare(strict_types=1);

namespace Fluid\ProductIcon\Model;

use Fluid\ProductIcon\Api\Data\ProductIconInterface;
use Fluid\ProductIcon\Api\Data\ProductIconSearchResultsInterfaceFactory;
use Fluid\ProductIcon\Api\ProductIconRepositoryInterface;
use Fluid\ProductIcon\Model\ResourceModel\ProductIcon as ResourceProductIcon;
use Fluid\ProductIcon\Model\ResourceModel\ProductIcon\CollectionFactory as ProductIconCollectionFactory;
use Magento\Framework\Api\SearchCriteria\CollectionProcessorInterface;
use Magento\Framework\Exception\CouldNotDeleteException;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Api\SearchCriteriaInterface;

class ProductIconRepository implements ProductIconRepositoryInterface
{
    /**
     * @var ResourceProductIcon
     */
    protected ResourceProductIcon $resourceProductIcon;

    /**
     * @var ProductIconFactory
     */
    protected ProductIconFactory $productIconFactory;

    /**
     * @var ProductIconCollectionFactory
     */
    protected ProductIconCollectionFactory $productIconCollectionFactory;

    /**
     * @var ProductIconSearchResultsInterfaceFactory
     */
    protected ProductIconSearchResultsInterfaceFactory $searchResultsFactory;

    /**
     * @var CollectionProcessorInterface
     */
    protected CollectionProcessorInterface $collectionProcessor;

    /**
     * @param ResourceProductIcon $resourceProductIcon
     * @param \Fluid\ProductIcon\Model\ProductIconFactory $productIconFactory
     * @param ProductIconCollectionFactory $productIconCollectionFactory
     * @param ProductIconSearchResultsInterfaceFactory $searchResultsFactory
     * @param CollectionProcessorInterface $collectionProcessor
     */
    public function __construct(
        ResourceProductIcon $resourceProductIcon,
        ProductIconFactory $productIconFactory,
        ProductIconCollectionFactory $productIconCollectionFactory,
        ProductIconSearchResultsInterfaceFactory $searchResultsFactory,
        CollectionProcessorInterface $collectionProcessor
    ) {
        $this->resourceProductIcon = $resourceProductIcon;
        $this->productIconFactory = $productIconFactory;
        $this->productIconCollectionFactory = $productIconCollectionFactory;
        $this->searchResultsFactory = $searchResultsFactory;
        $this->collectionProcessor = $collectionProcessor;
    }

    /**
     * Save product icon data
     *
     * @param ProductIconInterface $entity
     * @return ProductIconInterface
     * @throws CouldNotSaveException
     */
    public function save(ProductIconInterface $entity): ProductIconInterface
    {
        try {
            $this->resourceProductIcon->save($entity);
        } catch (\Exception $e) {
            throw new CouldNotSaveException(__('Could not save product icon'), $e);
        }

        return $entity;
    }

    /**
     * Load Product icon data by given Product icon Identity
     *
     * @param string $productIconId
     * @return ProductIcon
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getById($productIconId)
    {
        $productIcon = $this->productIconFactory->create();
        $this->resourceProductIcon->load($productIcon, $productIconId);
        if (!$productIcon->getId()) {
            throw new NoSuchEntityException(__('The Product icon block with the "%1" ID doesn\'t exist.', $productIconId));
        }

        return $productIcon;
    }

    public function getList(SearchCriteriaInterface $criteria)
    {
        /** @var \Fluid\ProductIcon\Model\ResourceModel\ProductIcon\Collection $collection */
        $collection = $this->productIconCollectionFactory->create();

        $this->collectionProcessor->process($criteria, $collection);

        $searchResults = $this->searchResultsFactory->create();
        $searchResults->setSearchCriteria($criteria);
        $searchResults->setItems($collection->getItems());
        return $searchResults;
    }

    /**
     * Delete Block
     *
     * @param ProductIconInterface $block
     * @return bool
     * @throws CouldNotDeleteException
     */
    public function delete(ProductIconInterface $productIcon)
    {
        try {
            $this->resourceProductIcon->delete($productIcon);
        } catch (\Exception $exception) {
            throw new CouldNotDeleteException(__($exception->getMessage()));
        }
        return true;
    }
}
