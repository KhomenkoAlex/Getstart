<?php

namespace Alex\NovaPoshta\Cron;

class UpdateNpOffices
{
    public function __construct(
        \Alex\NovaPoshta\Model\Warehouse $warehouse
    ) {
        $this->warehouse = $warehouse;
    }

    public function run(): void
    {
        $this->warehouse->updateOffices();
    }
}
