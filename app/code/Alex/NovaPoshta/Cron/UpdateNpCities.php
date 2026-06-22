<?php

namespace Alex\NovaPoshta\Cron;

class UpdateNpCities
{
    public function __construct(
        \Alex\NovaPoshta\Model\ResourceModel\NpCity $npCity,
        \Alex\NovaPoshta\Model\Warehouse $warehouse
    ) {
        $this->npCity = $npCity;
        $this->warehouse = $warehouse;
    }

    public function run(): void
    {
        $this->npCity->clear();
        $this->warehouse->updateCities();
    }
}
