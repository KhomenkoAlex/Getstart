<?php

declare(strict_types = 1);

namespace Fluid\ProductAlert\Model;

use Fluid\ProductAlert\Block\Email\Stock;
use Fluid\ProductAlert\ViewModel\StockFactory as ViewModelFactory;
use Magento\Catalog\Api\Data\ProductInterface;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Customer\Helper\View;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Data\Collection\AbstractDb;
use Magento\Framework\Mail\Template\TransportBuilder;
use Magento\Framework\Model\Context;
use Magento\Framework\Model\ResourceModel\AbstractResource;
use Magento\Framework\Registry;
use Magento\ProductAlert\Helper\Data;
use Magento\ProductAlert\Model\Email as MagentoEmail;
use Magento\Store\Model\App\Emulation;
use Magento\Store\Model\StoreManagerInterface;

/**
 * Extension of Email Model
 *
 * @SuppressWarnings(PHPMD.CouplingBetweenObjects)
 */
class Email extends MagentoEmail
{
    /** @var array */
    protected $stockProductParents = [];

    /** @var ViewModelFactory|AbstractResource */
    protected $viewModelFactory;

    /**
     * Email constructor.
     *
     * @param Context $context
     * @param Registry $registry
     * @param Data $productAlertData
     * @param ScopeConfigInterface $scopeConfig
     * @param StoreManagerInterface $storeManager
     * @param CustomerRepositoryInterface $customerRepository
     * @param View $customerHelper
     * @param Emulation $appEmulation
     * @param TransportBuilder $transportBuilder
     * @param ViewModelFactory $viewModelFactory
     * @param AbstractResource|null $resource
     * @param AbstractDb|null $resourceCollection
     * @param array $data
     * @SuppressWarnings(PHPMD.ExcessiveParameterList)
     */
    public function __construct(
        Context $context,
        Registry $registry,
        Data $productAlertData,
        ScopeConfigInterface $scopeConfig,
        StoreManagerInterface $storeManager,
        CustomerRepositoryInterface $customerRepository,
        View $customerHelper,
        Emulation $appEmulation,
        TransportBuilder $transportBuilder,
        ViewModelFactory $viewModelFactory,
        AbstractResource $resource = null,
        AbstractDb $resourceCollection = null,
        array $data = []
    ) {
        parent::__construct(
            $context,
            $registry,
            $productAlertData,
            $scopeConfig,
            $storeManager,
            $customerRepository,
            $customerHelper,
            $appEmulation,
            $transportBuilder,
            $resource,
            $resourceCollection,
            $data
        );
        $this->viewModelFactory = $viewModelFactory;
    }

    /**
     * @inheritDoc
     */
    public function clean()
    {
        parent::clean();
        $this->stockProductParents = [];
        $this->setData('guest_token', null);
    }

    /**
     * Add Stock Product Parent
     *
     * @param int $productId
     * @param ProductInterface $parentProduct
     *
     * @return $this
     */
    public function addStockProductParent(int $productId, ProductInterface $parentProduct): self
    {
        $this->stockProductParents[$productId] = $parentProduct;

        return $this;
    }

    /**
     * @inheritDoc
     * @SuppressWarnings(PHPMD.CamelCaseMethodName)
     */
    protected function _getStockBlock()
    {
        if ($this->_stockBlock === null) {
            $this->_stockBlock = $this->_productAlertData->createBlock(Stock::class);
            $this->_stockBlock->setData('view_model', $this->viewModelFactory->create());
        }
        $this->_stockBlock->addData([
            'product_parents' => $this->stockProductParents,
            'guest_token'     => $this->getData('guest_token'),
        ]);

        return $this->_stockBlock;
    }
}
