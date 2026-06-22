<?php

declare(strict_types = 1);

namespace Fluid\ProductAlert\Api;

use Exception;
use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\Api\SearchResultsInterface;
use Magento\Framework\Exception\AlreadyExistsException;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\ProductAlert\Model\Stock;

/**
 * Interface for Product Alert Stock Repository
 */
interface ProductAlertStockRepositoryInterface
{
    /**
     * Create
     *
     * @param array $data
     *
     * @return Stock
     */
    public function create(array $data = []): Stock;

    /**
     * Save
     *
     * @param Stock $stock
     *
     * @throws AlreadyExistsException
     */
    public function save(Stock $stock): void;

    /**
     * Is Unique
     *
     * @param Stock $stock
     *
     * @return bool
     * @throws LocalizedException
     */
    public function isUnique(Stock $stock): bool;

    /**
     * Get Guest Token by Email
     *
     * @param string $email
     *
     * @return string|null
     * @throws LocalizedException
     */
    public function getGuestTokenByEmail(string $email): ?string;

    /**
     * Delete
     *
     * @param Stock $stock
     *
     * @throws Exception
     */
    public function delete(Stock $stock): void;

    /**
     * Delete Guest
     *
     * @param string $token
     *
     * @throws LocalizedException
     */
    public function deleteGuest(string $token): void;

    /**
     * Delete Customer
     *
     * @param int $customerId
     *
     * @throws LocalizedException
     */
    public function deleteCustomer(int $customerId): void;

    /**
     * Load by
     *
     * @param Stock $stock
     *
     * @return Stock
     * @throws LocalizedException
     * @throws NoSuchEntityException
     */
    public function loadBy(Stock $stock): Stock;

    /**
     * Get List
     *
     * @param SearchCriteriaInterface $searchCriteria
     *
     * @return SearchResultsInterface
     */
    public function getList(SearchCriteriaInterface $searchCriteria): SearchResultsInterface;
}
