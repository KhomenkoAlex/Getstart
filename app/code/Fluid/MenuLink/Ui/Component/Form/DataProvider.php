<?php

namespace Fluid\MenuLink\Ui\Component\Form;

use Fluid\MenuLink\Model\ResourceModel\MenuLink\CollectionFactory;
use Magento\Ui\DataProvider\AbstractDataProvider;
class DataProvider extends AbstractDataProvider
{
    protected array $loadedData = [];
    public function __construct(
        $name,
        $primaryFieldName,
        $requestFieldName,
        CollectionFactory $collectionFactory,
        array $meta = [],
        array $data = []
    ) {
        $this->collection = $collectionFactory->create();
        parent::__construct($name, $primaryFieldName, $requestFieldName, $meta, $data);
    }

    public function getData(): array
    {
        if (!empty($this->loadedData)) {
            return $this->loadedData;
        }

        foreach ($this->collection->getItems() as $item) {
            $item->setUrlInfo($item->getUrlInfo());
            $this->loadedData[$item->getLinkId()] = $item->getData();
        }

        return $this->loadedData;

    }
}
