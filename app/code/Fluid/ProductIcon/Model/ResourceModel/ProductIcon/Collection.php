<?php
declare(strict_types=1);

namespace Fluid\ProductIcon\Model\ResourceModel\ProductIcon;

use Fluid\ProductIcon\Model\ProductIcon as ProductIconModel;
use Fluid\ProductIcon\Model\ResourceModel\ProductIcon as ProductIconResource;
use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{
    /**
     * @inheritDoc
     */
    public function _construct()
    {
        $this->_init(
            ProductIconModel::class,
            ProductIconResource::class
        );
        $this->_setIdFieldName('id');
    }
}
