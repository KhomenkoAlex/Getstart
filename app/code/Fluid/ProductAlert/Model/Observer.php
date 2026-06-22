<?php

declare(strict_types = 1);

namespace Fluid\ProductAlert\Model;

use Fluid\ProductAlert\Model\Mailing\Publisher;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\DB\Select;
use Magento\ProductAlert\Model\Mailing\AlertProcessor;
use Magento\ProductAlert\Model\Observer as MagentoObserver;
use Magento\ProductAlert\Model\ResourceModel\Price\CollectionFactory as PriceCollectionFactory;
use Magento\ProductAlert\Model\ResourceModel\Stock\CollectionFactory as StockCollectionFactory;
use Magento\Store\Model\ScopeInterface;
use Magento\Store\Model\StoreManagerInterface;

/**
 * Extension of Observer
 *
 * @SuppressWarnings(PHPMD.CouplingBetweenObjects)
 */
class Observer extends MagentoObserver
{
    /**
     * @var ScopeConfigInterface
     */
    protected $scopeConfig;

    /**
     * @var StoreManagerInterface
     */
    protected $storeManager;

    /**
     * @var PriceCollectionFactory
     */
    protected $priceCollectionFactory;

    /**
     * @var StockCollectionFactory
     */
    protected $stockCollectionFactory;

    /**
     * @var Publisher
     */
    protected $publisher;

    /**
     * @param ScopeConfigInterface $scopeConfig
     * @param StoreManagerInterface $storeManager
     * @param PriceCollectionFactory $priceCollectionFactory
     * @param StockCollectionFactory $stockCollectionFactory
     * @param Publisher $publisher
     */
    public function __construct(
        ScopeConfigInterface $scopeConfig,
        StoreManagerInterface $storeManager,
        PriceCollectionFactory $priceCollectionFactory,
        StockCollectionFactory $stockCollectionFactory,
        Publisher $publisher
    ) {
        parent::__construct(
            $scopeConfig,
            $storeManager,
            $priceCollectionFactory,
            $stockCollectionFactory,
            $publisher
        );
        $this->scopeConfig = $scopeConfig;
        $this->storeManager = $storeManager;
        $this->publisher = $publisher;
        $this->priceCollectionFactory = $priceCollectionFactory;
        $this->stockCollectionFactory = $stockCollectionFactory;
    }

    /**
     * @return void
     */
    public function process(): void
    {
        $alertTypes = [AlertProcessor::ALERT_TYPE_PRICE, AlertProcessor::ALERT_TYPE_STOCK];
        foreach ($alertTypes as $alertType) {
            foreach ($this->storeManager->getWebsites() as $website) {
                if (!$website->getDefaultGroup() || !$website->getDefaultGroup()->getDefaultStore()) {
                    continue;
                }
                $storeId = $website->getDefaultGroup()->getDefaultStore()->getId();

                $allowConfigPath = $alertType === AlertProcessor::ALERT_TYPE_PRICE
                    ? self::XML_PATH_PRICE_ALLOW : self::XML_PATH_STOCK_ALLOW;
                if (!$this->scopeConfig->getValue($allowConfigPath, ScopeInterface::SCOPE_STORE, $storeId)) {
                    continue;
                }

                $customerEmails = $this->loadCustomerEmails($alertType, (int)$website->getId());
                if (!empty($customerEmails)) {
                    $this->publisher->execute($alertType, $customerEmails, (int)$website->getId());
                }
            }
        }
    }

    /**
     * Load alert customers
     *
     * @param string $alertType
     * @param int $websiteId
     * @return array
     */
    private function loadCustomerEmails(string $alertType, int $websiteId): array
    {
        switch ($alertType) {
            case AlertProcessor::ALERT_TYPE_PRICE:
                $alertCollection = $this->priceCollectionFactory->create();
                break;
            case AlertProcessor::ALERT_TYPE_STOCK:
                $alertCollection = $this->stockCollectionFactory->create();
                break;
            default:
                return [];
        }

        $select = $alertCollection->getSelect();
        $select->reset(Select::COLUMNS);
        $select->columns('email')
            ->group('email');
        $select->where('website_id = ?', $websiteId);
        if ($alertType === AlertProcessor::ALERT_TYPE_STOCK) {
            $select->where('status = ?', 0);
        }

        return $alertCollection->getConnection()->fetchCol($select);
    }
}
