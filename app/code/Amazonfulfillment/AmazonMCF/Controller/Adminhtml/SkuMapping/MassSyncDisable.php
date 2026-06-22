<?php declare(strict_types=1);
/**
 * Copyright © 2022 Amazon. All rights reserved.
 */
namespace Amazonfulfillment\AmazonMCF\Controller\Adminhtml\SkuMapping;

use Magento\Backend\App\Action\Context;
use Magento\Framework\Registry;
use Magento\Framework\View\Result\LayoutFactory;
use Magento\Framework\View\Result\PageFactory;
use Psr\Log\LoggerInterface;
use Amazonfulfillment\AmazonMCF\Model\ConfigManager;
use Magento\Ui\Component\MassAction\Filter;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory;
use Amazonfulfillment\AmazonMCF\Api\SkuMappingRepositoryInterface;
use Amazonfulfillment\AmazonMCF\Api\Data\SkuMappingInterface;
use Amazonfulfillment\AmazonMCF\Api\Data\SkuMappingInterfaceFactory;
use Magento\Framework\Api\SearchCriteriaBuilder;
use Magento\Framework\App\RequestInterface as Request;
use Amazonfulfillment\AmazonMCF\Helper\Data;
use Amazonfulfillment\AmazonMCF\Model\McfLogManager;
use Magento\Framework\Stdlib\DateTime\DateTime;
use Amazonfulfillment\AmazonMCF\Controller\Adminhtml\SkuMapping as Skumapping;

class MassSyncDisable extends Skumapping
{
    /**
     * @var \Psr\Log\LoggerInterface
     */
    protected $logger;
    /**
     * @var ConfigManager
     */
    private $configManager;
    /**
     * @var Filter
     */
    private $filter;
    /**
     * @var CollectionFactory
     */
    private $collectionFactory;
    /**
     * @var SkuMappingRepositoryInterface
     */
    private $skuMappingRepository;
    /**
     * @var SkuMappingInterfaceFactory
     */
    private $skuMappingInterfaceFactory;
    /**
     * @var SearchCriteriaBuilder
     */
    private $searchCriteriaBuilder;
    /**
     * @var Request
     */
    private $request;
    /**
     * @var Data
     */
    private $helper;
    /**
     * @var McfLogManager
     */
    private $mcfLogManager;
    /**
     * @var DateTime
     */
    private $date;
    /**
     * @param Context $context
     * @param Registry $coreRegistry
     * @param LayoutFactory $resultLayoutFactory
     * @param LoggerInterface $logger
     * @param ConfigManager $configManager
     * @param Filter $filter
     * @param CollectionFactory $collectionFactory
     * @param SkuMappingRepositoryInterface $skuMappingRepository
     * @param SkuMappingInterfaceFactory $skuMappingInterfaceFactory
     * @param SearchCriteriaBuilder $searchCriteriaBuilder
     * @param Request $request
     * @param Data $helper
     * @param McfLogManager $mcfLogManager
     * @param DateTime $date
     */

    public function __construct(
        Context $context,
        Registry $coreRegistry,
        LayoutFactory $resultLayoutFactory,
        LoggerInterface $logger,
        ConfigManager $configManager,
        Filter $filter,
        CollectionFactory $collectionFactory,
        SkuMappingRepositoryInterface $skuMappingRepository,
        SkuMappingInterfaceFactory $skuMappingInterfaceFactory,
        SearchCriteriaBuilder $searchCriteriaBuilder,
        Request $request,
        Data $helper,
        McfLogManager $mcfLogManager,
        DateTime $date
    ) {
        $this->collectionFactory = $collectionFactory;
        $this->filter = $filter;
        $this->skuMappingRepository = $skuMappingRepository;
        $this->skuMappingInterfaceFactory = $skuMappingInterfaceFactory;
        $this->searchCriteriaBuilder = $searchCriteriaBuilder;
        $this->configManager = $configManager;
        $this->request = $request;
        $this->helper = $helper;
        $this->mcfLogManager = $mcfLogManager;
        $this->date = $date;
        parent::__construct($context, $coreRegistry, $resultLayoutFactory, $logger, $configManager);
    }
    /**
     * Sku Mapping index action
     *
     * @return \Magento\Backend\Model\View\Result\Forward
     */
    public function execute()
    {
        $resultRedirect = $this->resultRedirectFactory->create();
        $connected = $this->isConnected();
        $date = $this->date->gmtDate();
        if (empty($connected)) {
            return $resultRedirect->setPath('amazonmcf/setup/index/');
        }
        $websiteExist = 0 ;
        if ($this->request->getParam('website')) {
            $activeWebsites[] = [$this->request->getParam('website')];
            $websiteExist = $this->request->getParam('website');
        } else {
            $activeWebsites = $this->helper->getActiveConnections();
        }
        $skuList = [];
        $collectionList = [];
        $flagArr = [];
        $disabledArr = [];
        foreach ($activeWebsites as $activeWebsite) {
            if ($this->helper->isConnectedExist($activeWebsite[0], 'spapi_oauth_code')) {
                $collection = $this->filter->getCollection($this->collectionFactory->create());
                $collectionSize = $collection->getSize();
                foreach ($collection as $block) {
                    if ($websiteExist == 0) {
                        $collectionList[] = $block->getSku();
                    }
                    $searchCriteria = $this->searchCriteriaBuilder
                        ->addFilter('product_id', $block->getId(), 'eq')
                        ->addFilter('website', $activeWebsite[0], 'eq')->create();
                    $skuData = $this->skuMappingRepository->getList($searchCriteria);
                    if (count($skuData->getItems()) > 0) {
                        foreach ($skuData->getItems() as $value) {
                            $skuMapId = $value['id'];
                            $skuMapProductId = $value['product_id'];
                            $productSku = $value['sku'];
                        }
                        if ($block->getId() != $skuMapProductId) {
                            continue;
                        }
                        $rawData = $this->skuMappingRepository->getById($skuMapId);
                        if ($rawData->getStatus() == '1') {
                            $rawData->setSyncStatus('0');
                            $rawData->setUpdatedAt($date);
                            $result = $this->skuMappingRepository->save($rawData);
                            $disabledArr[] = $block->getSku();
                        } else {
                            $flagArr[] = $block->getSku();
                        }
                        if ($websiteExist == 0 && $rawData->getStatus() != '1') {
                            $skuList[] = $block->getSku();
                        }
                    } else {
                        $flagArr[] = $block->getSku();
                        if ($websiteExist == 0) {
                            $skuList[] = $block->getSku();
                        }
                    }
                }
            }
        }
        if (count($flagArr)>0) {
            $flagArr = array_diff($flagArr, $disabledArr);
            $flag = implode(", ", array_unique($flagArr));
            if ($flag != '') {
                $this->messageManager
                ->addWarning(__('Product(s) with SKU <b>"%1"</b> not mapped yet to disable.', $flag));
                $logData = [
                    'area' => __('Mass MCF Disable'),
                    'type' => __('Error'),
                    'details' => __('No mapped product(s) with SKU <b>"%1"</b> are found to disable.', $flag),
                ];
                if (isset($logData)) {
                    $this->mcfLogManager->addLog($logData);
                }
            }
            $collectionSize = $collectionSize-count($flagArr);
            if ($websiteExist  == 0) {
                $collectionSize = count($collectionList)-count($skuList);
            }
        }
        $this->messageManager->addSuccess(__('A total of %1 record(s) have been disabled.', $collectionSize));
        $logData = [
            'area' => __('Mass MCF Disable'),
            'type' => __('Success'),
            'details' => __('A total of %1 record(s) have been disabled.', $collectionSize),
        ];
        if (isset($logData)) {
            $this->mcfLogManager->addLog($logData);
        }
        if ($websiteExist  != 0) {
            return $resultRedirect->setPath('amazonmcf/skumapping/index/', ['website' => $websiteExist]);
        } else {
            return $resultRedirect->setPath('amazonmcf/skumapping/index/');
        }
    }
}
