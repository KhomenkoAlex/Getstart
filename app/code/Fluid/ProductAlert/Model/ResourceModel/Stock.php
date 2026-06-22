<?php

declare(strict_types = 1);

namespace Fluid\ProductAlert\Model\ResourceModel;

use Magento\Framework\DB\Sql\Expression;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\ProductAlert\Model\ResourceModel\Stock as MagentoStock;
use Magento\ProductAlert\Model\Stock as StockModel;

/**
 * Extension of Stock Resource Model
 */
class Stock extends MagentoStock
{
    const FOUND = '1';

    /**
     * Is Unique
     *
     * @param StockModel $stock
     *
     * @return bool
     * @throws LocalizedException
     */
    public function isUnique(StockModel $stock): bool
    {
        $select = $this->getConnection()->select();
        $select->from($this->getMainTable(), new Expression(self::FOUND));
        $select->where('website_id = ?', $stock->getWebsiteId());
        $select->where('product_id = ?', $stock->getProductId());
        if ($stock->getCustomerId()) {
            $select->where('customer_id = ?', $stock->getCustomerId());
        }
        if ($stock->getData('email')) {
            $select->where('email = ?', $stock->getData('email'));
        }
        $select->where('send_date IS NULL');
        $select->limit(1);

        return self::FOUND !== $this->getConnection()->fetchOne($select);
    }

    /**
     * get Guest Token by Email
     *
     * @param string $email
     *
     * @return string|null
     * @throws LocalizedException
     */
    public function getGuestTokenByEmail(string $email): ?string
    {
        if (empty($email)) {
            return null;
        }
        $select = $this->getConnection()->select();
        $select->from($this->getMainTable(), 'guest_token');
        $select->where('email = ?', $email);
        $select->limit(1);

        return (string) $this->getConnection()->fetchOne($select) ?: null;
    }

    /**
     * @param StockModel $stock
     *
     * @return self
     * @throws NoSuchEntityException
     * @throws LocalizedException
     */
    public function loadBy(StockModel $stock): self
    {
        $identityField = $stock->getData('guest_token') ? 'guest_token' : 'customer_id';
        if (!$stock->getProductId() || !$stock->getWebsiteId() || !$stock->getData($identityField)) {
            throw new NoSuchEntityException();
        }

        $connection = $this->getConnection();
        $select = $connection->select();
        $select->from($this->getMainTable());
        $select->where('website_id = ?', $stock->getWebsiteId());
        $select->where('product_id = ?', $stock->getProductId());
        $select->where($connection->quoteIdentifier($identityField) . ' = ?', $stock->getData($identityField));
        $select->limit(1);

        $data = $connection->fetchRow($select);
        if (!$data) {
            throw new NoSuchEntityException();
        }
        $stock->setData($data);

        return $this;
    }

    /**
     * Delete Guest
     *
     * @param string $token
     *
     * @return Stock
     * @throws LocalizedException
     */
    public function deleteGuest(string $token): self
    {
        if (!empty($token)) {
            $this->getConnection()->delete($this->getMainTable(), ['guest_token = ?' => $token]);
        }

        return $this;
    }
}
