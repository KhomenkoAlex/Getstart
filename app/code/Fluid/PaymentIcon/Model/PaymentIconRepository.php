<?php
declare(strict_types=1);

namespace Fluid\PaymentIcon\Model;

use Fluid\PaymentIcon\Api\Data\PaymentIconInterface;
use Fluid\PaymentIcon\Api\Data\PaymentIconSearchResultsInterfaceFactory;
use Fluid\PaymentIcon\Api\PaymentIconRepositoryInterface;
use Fluid\PaymentIcon\Model\ResourceModel\PaymentIcon as ResourcePaymentIcon;
use Fluid\PaymentIcon\Model\ResourceModel\PaymentIcon\CollectionFactory as PaymentIconCollectionFactory;
use Magento\Framework\Api\SearchCriteria\CollectionProcessorInterface;
use Magento\Framework\Exception\CouldNotDeleteException;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Api\SearchCriteriaInterface;

class PaymentIconRepository implements PaymentIconRepositoryInterface
{
    /**
     * @var ResourcePaymentIcon
     */
    protected ResourcePaymentIcon $resourcePaymentIcon;

    /**
     * @var PaymentIconFactory
     */
    protected PaymentIconFactory $paymentIconFactory;

    /**
     * @var PaymentIconCollectionFactory
     */
    protected PaymentIconCollectionFactory $paymentIconCollectionFactory;

    /**
     * @var PaymentIconSearchResultsInterfaceFactory
     */
    protected PaymentIconSearchResultsInterfaceFactory $searchResultsFactory;

    /**
     * @var CollectionProcessorInterface
     */
    protected CollectionProcessorInterface $collectionProcessor;


    public function __construct(
        ResourcePaymentIcon $resourcePaymentIcon,
        PaymentIconFactory $paymentIconFactory,
        PaymentIconCollectionFactory $paymentIconCollectionFactory,
        PaymentIconSearchResultsInterfaceFactory $searchResultsFactory,
        CollectionProcessorInterface $collectionProcessor
    ) {
        $this->resourcePaymentIcon = $resourcePaymentIcon;
        $this->paymentIconFactory = $paymentIconFactory;
        $this->paymentIconCollectionFactory = $paymentIconCollectionFactory;
        $this->searchResultsFactory = $searchResultsFactory;
        $this->collectionProcessor = $collectionProcessor;
    }

    /**
     * Save payment icon data
     *
     * @param PaymentIconInterface $entity
     * @return PaymentIconInterface
     * @throws CouldNotSaveException
     */
    public function save(PaymentIconInterface $entity): PaymentIconInterface
    {
        try {
            $this->resourcePaymentIcon->save($entity);
        } catch (\Exception $e) {
            throw new CouldNotSaveException(__('Could not save payment icon'), $e);
        }

        return $entity;
    }

    /**
     * Load Payment icon data by given Payment icon Identity
     *
     * @param string $paymentIconId
     * @return PaymentIcon
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getById($paymentIconId)
    {
        $paymentIcon = $this->paymentIconFactory->create();
        $this->resourcePaymentIcon->load($paymentIcon, $paymentIconId);
        if (!$paymentIcon->getId()) {
            throw new NoSuchEntityException(__('The Payment icon block with the "%1" ID doesn\'t exist.', $paymentIconId));
        }

        return $paymentIcon;
    }

    public function getByCode($paymentIconCode)
    {
        $paymentIcon = $this->paymentIconFactory->create();
        $this->resourcePaymentIcon->load($paymentIcon, $paymentIconCode, 'payment_method');
        return $paymentIcon;
    }

    public function getList(SearchCriteriaInterface $criteria)
    {
        /** @var \Fluid\PaymentIcon\Model\ResourceModel\PaymentIcon\Collection $collection */
        $collection = $this->paymentIconCollectionFactory->create();

        $this->collectionProcessor->process($criteria, $collection);

        $searchResults = $this->searchResultsFactory->create();
        $searchResults->setSearchCriteria($criteria);
        $searchResults->setItems($collection->getItems());
        return $searchResults;
    }

    /**
     * Delete Block
     *
     * @param PaymentIconInterface $block
     * @return bool
     * @throws CouldNotDeleteException
     */
    public function delete(PaymentIconInterface $paymentIcon)
    {
        try {
            $this->resourcePaymentIcon->delete($paymentIcon);
        } catch (\Exception $exception) {
            throw new CouldNotDeleteException(__($exception->getMessage()));
        }
        return true;
    }
}
