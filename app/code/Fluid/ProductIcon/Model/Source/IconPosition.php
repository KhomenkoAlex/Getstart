<?php
declare(strict_types=1);

namespace Fluid\ProductIcon\Model\Source;

use Fluid\ProductIcon\Model\ResourceModel\ProductIcon\CollectionFactory;
use Magento\Eav\Model\Entity\Attribute\Source\Boolean;
use Magento\Eav\Model\ResourceModel\Entity\AttributeFactory;

class IconPosition extends Boolean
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
        $this->_options = [
             ['value' => 'top_left', 'label' => __('Top Left')],
             ['value' => 'top_right', 'label' => __('Top Right')],
             ['value' => 'bottom_left', 'label' => __('Bottom Left')],
             ['value' => 'bottom_right', 'label' => __('Bottom Right')],
        ];

        return  $this->_options;

    }
}
