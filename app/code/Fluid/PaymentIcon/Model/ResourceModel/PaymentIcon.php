<?php
declare(strict_types=1);

namespace Fluid\PaymentIcon\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class PaymentIcon extends AbstractDb
{
    const TABLE_NAME = 'fluid_payment_icon';
    const ID_FIELD_NAME = 'id';

    /**
     * @inheritDoc
     */
    public function _construct()
    {
        $this->_init(self::TABLE_NAME, self::ID_FIELD_NAME);
    }
}
