<?php

declare(strict_types=1);

namespace Alex\NovaPoshta\Model;

class Warehouse
{
    public function __construct(
        \Alex\NovaPoshta\Model\ApiClient\NovaPoshtaApi2 $np,
        \Alex\NovaPoshta\Model\ResourceModel\NpCity $npCity,
        \Alex\NovaPoshta\Model\ResourceModel\NpOffice $npOffice,
        \Alex\NovaPoshta\Helper\Helper $helper,
        \Magento\Framework\Stdlib\DateTime $dateTime
    ) {
        $this->npCity = $npCity;
        $this->npOffice = $npOffice;
        $this->np = $np;
        $this->helper = $helper;
        $this->dateTime = $dateTime;
    }

    public function getRegions()
    {
        $result = $this->np->getAreas() ?? [];

        return $result;
    }

    public function getCitiesByRegion($warehouseRegion): array
    {
        $result = [];

        if ($this->npCity->isTableEmpty() === true) {
            $cities = $this->updateCities();
        }

        $langCode = $this->helper->getCurrentLangCode();
        $result = $this->npCity->getCitiesByRegionRef($warehouseRegion, $langCode);

        return $result;
    }

    public function updateCities()
    {
        $cities = $this->np->getCities() ?? [];
        $cities = $cities['data'] ?? [];

        foreach ($cities as $city) {
            $this->npCity->set(
                (int) $city['CityID'],
                $city['Ref'],
                $city['Area'],
                $city['Description'],
                $city['DescriptionRu']
            );
        }
    }

    public function getOfficesByCity($warehouseCity = '')
    {
        $offices = $this->npOffice->getOfficesByCityRef($warehouseCity) ?? [];

        if (empty($offices)) {
            $this->setOfficesByCityRef($warehouseCity);
        }

        $offices = $this->npOffice->getOfficesByCityRef($warehouseCity) ?? [];

        return $offices;
    }

    public function getRegionByRef($regionRef)
    {
        $cityData = $this->np->getAreas($regionRef);
        $descriptionKey = $this->helper->getDescriptionKey();

        return $cityData['data'][0][$descriptionKey] ?? '';
    }

    public function getCityByRef($cityRef)
    {
        $cityData = $this->np->getCities(1,'', $cityRef);
        $descriptionKey = $this->helper->getDescriptionKey();

        return $cityData['data'][0][$descriptionKey] ?? '';
    }

    public function setOfficesByCityRef($cityRef)
    {
        $offices = $this->np->getWarehouses($cityRef);;
        if (!empty($offices['data'])) {
            $this->npOffice->clearByCityRef($cityRef);
            $officesData = [];

            foreach ($offices['data'] as $office) {
                $officesData[] = [
                    'ref' => $office['Ref'],
                    'city_ref' => $cityRef,
                    'description' => $office['Description'],
                    'description_ru' => $office['DescriptionRu'],
                    'updated_at' => $this->dateTime->formatDate(true),
                ];
            }

            $this->npOffice->setByCity($officesData);
        }
    }
}
