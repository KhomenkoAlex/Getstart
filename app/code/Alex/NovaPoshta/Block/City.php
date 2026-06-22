<?php

namespace Alex\NovaPoshta\Block;

use Magento\Framework\View\Element\Template;
use Alex\NovaPoshta\Model\Warehouse;

class City extends Template
{
    public function __construct(
        Template\Context $context,
        Warehouse $warehouse,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->warehouse = $warehouse;
    }

    public function getRegionOptions($region): array
    {
         $cities = $this->warehouse->getCitiesByRegion($region);

        return $cities;
    }
}
