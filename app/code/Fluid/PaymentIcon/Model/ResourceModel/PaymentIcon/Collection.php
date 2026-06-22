<?php
declare(strict_types=1);

namespace Fluid\PaymentIcon\Model\ResourceModel\PaymentIcon;

use Fluid\PaymentIcon\Model\PaymentIcon as PaymentIconModel;
use Fluid\PaymentIcon\Model\ResourceModel\PaymentIcon as PaymentIconResource;
use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{
    /**
     * @inheritDoc
     */
    public function _construct()
    {
        $this->_init(
            PaymentIconModel::class,
            PaymentIconResource::class
        );
        $this->_setIdFieldName('id');
    }
}
