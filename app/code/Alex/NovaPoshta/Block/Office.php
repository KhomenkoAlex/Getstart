<?php

namespace Alex\NovaPoshta\Block;

use Magento\Framework\View\Element\Template;
use Alex\NovaPoshta\Model\Warehouse;

class Office extends Template
{
    public function __construct(
        Template\Context $context,
        Warehouse $warehouse,
        \Alex\NovaPoshta\Helper\Helper $helper,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->warehouse = $warehouse;
        $this->helper = $helper;
    }

    public function getOfficeOptions($city): array
    {
        $offices = $this->warehouse->getOfficesByCity($city);

        return $offices;
    }

    public function getDescription($officeOption)
    {
        $descriptionKey = $this->helper->getDescriptionKey();

        return $officeOption[$descriptionKey];
    }
}
