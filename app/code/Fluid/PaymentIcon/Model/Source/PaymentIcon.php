<?php
declare(strict_types=1);

namespace Fluid\PaymentIcon\Model\Source;

use Fluid\PaymentIcon\Model\ResourceModel\PaymentIcon\CollectionFactory;
use Magento\Eav\Model\Entity\Attribute\Source\Boolean;
use Magento\Eav\Model\ResourceModel\Entity\AttributeFactory;

class PaymentIcon extends Boolean
{
    /**
     * @var CollectionFactory
     */
    protected CollectionFactory $collectionFactory;

    /**
     * @param AttributeFactory $eavAttrEntity
     * @param CollectionFactory $collectionFactory
     */
    public function __construct(
        AttributeFactory $eavAttrEntity,
        CollectionFactory $collectionFactory
    ) {
        parent::__construct($eavAttrEntity);
        $this->collectionFactory = $collectionFactory;
    }

    /**
     * Retrieve all options array.
     *
     * @return array
     */
    public function getAllOptions(): array
    {
        if ($this->_options === null) {
            $data = $this->collectionFactory->create();
            $this->_options = [];
            if (!empty($data)) {
                foreach ($data as $value) {
                    $this->_options[] = ['label' => $value->getName(), 'value' => $value->getEntityId()];
                }
            }
        }
        return $this->_options;
    }
}
