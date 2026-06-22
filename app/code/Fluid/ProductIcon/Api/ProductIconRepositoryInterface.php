<?php
declare(strict_types=1);

namespace Fluid\ProductIcon\Api;

use Fluid\ProductIcon\Api\Data\ProductIconInterface;
use Fluid\ProductIcon\Api\Data\ProductIconSearchResultsInterface;
use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\LocalizedException;

interface ProductIconRepositoryInterface
{
    /**
     * Save product icon
     *
     * @param ProductIconInterface $entity
     *
     * @return ProductIconInterface
     * @throws CouldNotSaveException
     */
    public function save(ProductIconInterface $entity): ProductIconInterface;

    /**
     * Retrieve product icon.
     *
     * @param string $productIconId
     * @return ProductIconInterface
     * @throws LocalizedException
     */
    public function getById($productIconId);

    /**
     * Retrieve product icons matching the specified criteria.
     *
     * @param SearchCriteriaInterface $searchCriteria
     * @return ProductIconSearchResultsInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function getList(SearchCriteriaInterface $searchCriteria);

    /**
     * Delete product icon.
     *
     * @param ProductIconInterface $productIcon
     * @return bool true on success
     * @throws LocalizedException
     */
    public function delete(ProductIconInterface $productIcon);
}
