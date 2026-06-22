<?php
declare(strict_types=1);

namespace Fluid\ProductIcon\Model\ProductIcon;

use Fluid\ProductIcon\Api\Data\ProductIconInterface;
use Fluid\ProductIcon\Helper\ProductIconHelper;
use Fluid\ProductIcon\Model\ResourceModel\ProductIcon\Collection;
use Fluid\ProductIcon\Model\ResourceModel\ProductIcon\CollectionFactory;
use Magento\Framework\App\ObjectManager;
use Magento\Framework\App\Request\DataPersistorInterface;
use Magento\Framework\AuthorizationInterface;
use Magento\Ui\DataProvider\Modifier\PoolInterface;
use Magento\Ui\DataProvider\ModifierPoolDataProvider;

/**
 * Class DataProvider
 */
class DataProvider extends ModifierPoolDataProvider
{
    /**
     * @var Collection
     */
    protected $collection;

    /**
     * @var DataPersistorInterface
     */
    protected $dataPersistor;

    /**
     * @var array
     */
    protected $loadedData;

    /**
     * @var AuthorizationInterface
     */
    protected $auth;

    /**
     * @var ProductIconHelper
     */
    protected $productIconHelper;

    /**
     * @param string $name
     * @param string $primaryFieldName
     * @param string $requestFieldName
     * @param CollectionFactory $collectionFactory
     * @param DataPersistorInterface $dataPersistor
     * @param ProductIconHelper $productIconHelper
     * @param array $meta
     * @param array $data
     * @param PoolInterface|null $pool
     * @param AuthorizationInterface|null $auth
     */
    public function __construct(
        string $name,
        string $primaryFieldName,
        string $requestFieldName,
        CollectionFactory $collectionFactory,
        DataPersistorInterface $dataPersistor,
        ProductIconHelper $productIconHelper,
        array $meta = [],
        array $data = [],
        PoolInterface $pool = null,
        ?AuthorizationInterface $auth = null
    ) {
        $this->collection = $collectionFactory->create();
        $this->dataPersistor = $dataPersistor;
        $this->productIconHelper = $productIconHelper;
        parent::__construct($name, $primaryFieldName, $requestFieldName, $meta, $data, $pool);
        $this->auth = $auth ?? ObjectManager::getInstance()->get(AuthorizationInterface::class);
        $this->meta = $this->prepareMeta($this->meta);
    }

    /**
     * Prepares Meta
     *
     * @param array $meta
     * @return array
     */
    public function prepareMeta(array $meta)
    {
        return $meta;
    }

    /**
     * Get data
     *
     * @return array
     */
    public function getData()
    {
        if (isset($this->loadedData)) {
            return $this->loadedData;
        }

        $items = $this->collection->getItems();
        /** @var $productIcon ProductIconInterface */
        foreach ($items as $productIcon) {
            $this->loadedData[$productIcon->getId()] = $productIcon->getData();

            if ($productIcon->getImage()) {
                $fieldData['image'][0]['name'] = $productIcon->getImage();
                $fieldData['image'][0]['url'] = $this->productIconHelper->getMediaUrl() . $productIcon->getImage();
                $fullData = $this->loadedData;
                $this->loadedData[$productIcon->getId()] = array_merge($fullData[$productIcon->getId()], $fieldData);
            }
        }

        $data = $this->dataPersistor->get('fluid_product_icon');

        if (!empty($data)) {
            $productIcon = $this->collection->getNewEmptyItem();
            $productIcon->setData($data);
            $this->loadedData[$productIcon->getId()] = $productIcon->getData();
            $this->dataPersistor->clear('fluid_product_icon');
        }

        return $this->loadedData;
    }
}
