<?php
declare(strict_types=1);

namespace Fluid\PaymentIcon\Model\PaymentIcon;

use Fluid\PaymentIcon\Api\Data\PaymentIconInterface;
use Fluid\PaymentIcon\Helper\PaymentIconHelper;
use Fluid\PaymentIcon\Model\ResourceModel\PaymentIcon\Collection;
use Fluid\PaymentIcon\Model\ResourceModel\PaymentIcon\CollectionFactory;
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
     * @var PaymentIconHelper
     */
    protected $paymentIconHelper;

    /**
     * @param string $name
     * @param string $primaryFieldName
     * @param string $requestFieldName
     * @param CollectionFactory $collectionFactory
     * @param DataPersistorInterface $dataPersistor
     * @param PaymentIconHelper $paymentIconHelper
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
        PaymentIconHelper $paymentIconHelper,
        array $meta = [],
        array $data = [],
        PoolInterface $pool = null,
        ?AuthorizationInterface $auth = null
    ) {
        $this->collection = $collectionFactory->create();
        $this->dataPersistor = $dataPersistor;
        $this->paymentIconHelper = $paymentIconHelper;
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
        /** @var $paymentIcon PaymentIconInterface */
        foreach ($items as $paymentIcon) {
            $this->loadedData[$paymentIcon->getId()] = $paymentIcon->getData();

            if ($paymentIcon->getImage()) {
                $fieldData['image'][0]['name'] = $paymentIcon->getImage();
                $fieldData['image'][0]['url'] = $this->paymentIconHelper->getMediaUrl() . $paymentIcon->getImage();
                $fullData = $this->loadedData;
                $this->loadedData[$paymentIcon->getId()] = array_merge($fullData[$paymentIcon->getId()], $fieldData);
            }
        }

        $data = $this->dataPersistor->get('fluid_payment_icon');

        if (!empty($data)) {
            $paymentIcon = $this->collection->getNewEmptyItem();
            $paymentIcon->setData($data);
            $this->loadedData[$paymentIcon->getId()] = $paymentIcon->getData();
            $this->dataPersistor->clear('fluid_payment_icon');
        }

        return $this->loadedData;
    }
}
