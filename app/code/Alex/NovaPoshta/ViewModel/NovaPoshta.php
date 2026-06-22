<?php

declare(strict_types=1);

namespace Alex\NovaPoshta\ViewModel;

class NovaPoshta implements \Magento\Framework\View\Element\Block\ArgumentInterface
{

    public function __construct(
        \Alex\NovaPoshta\Model\Warehouse $warehouse,
        \Alex\NovaPoshta\Helper\Helper $helper
    ) {
        $this->warehouse = $warehouse;
        $this->helper = $helper;
    }

    public function getCities()
    {
        $result = [];
        return array_slice($result, 0, 10);
    }

    public function getRegions()
    {
        $result = [];
        $descriptionKey = $this->helper->getDescriptionKey();
        $data = $this->warehouse->getRegions();

        foreach ($data['data'] as $region) {
            $result[] = [
                'value' => $region['Ref'],
                'label' => $region[$descriptionKey]
            ];
        }

        return $result;
    }

    public function getRegionByRef($regionRef)
    {
        return $this->warehouse->getRegionByRef($regionRef);
    }

    public function getCityByRef($cityRef)
    {
        return $this->warehouse->getCityByRef($cityRef);
    }
}
