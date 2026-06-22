<?php
declare(strict_types=1);

namespace Fluid\PaymentIcon\Api;

use Fluid\PaymentIcon\Api\Data\PaymentIconInterface;
use Fluid\PaymentIcon\Api\Data\PaymentIconSearchResultsInterface;
use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\LocalizedException;

interface PaymentIconRepositoryInterface
{
    /**
     * Save payment icon
     *
     * @param PaymentIconInterface $entity
     *
     * @return PaymentIconInterface
     * @throws CouldNotSaveException
     */
    public function save(PaymentIconInterface $entity): PaymentIconInterface;

    /**
     * Retrieve payment icon.
     *
     * @param string $paymentIconId
     * @return PaymentIconInterface
     * @throws LocalizedException
     */
    public function getById($paymentIconId);

    /**
     * Retrieve payment icon by method code.
     *
     * @param string $paymentIconCode
     * @return PaymentIconInterface
     * @throws LocalizedException
     */
    public function getByCode($paymentIconCode);

    /**
     * Retrieve payment icons matching the specified criteria.
     *
     * @param SearchCriteriaInterface $searchCriteria
     * @return PaymentIconSearchResultsInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function getList(SearchCriteriaInterface $searchCriteria);

    /**
     * Delete payment icon.
     *
     * @param PaymentIconInterface $paymentIcon
     * @return bool true on success
     * @throws LocalizedException
     */
    public function delete(PaymentIconInterface $paymentIcon);
}
