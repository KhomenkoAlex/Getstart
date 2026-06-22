<?php

declare(strict_types = 1);

namespace Fluid\ProductAlert\Controller\Unsubscribe;

use Fluid\ProductAlert\Api\ProductAlertStockRepositoryInterface;
use Fluid\ProductAlert\Controller\Unsubscribe;
use Exception;
use Magento\Catalog\Api\Data\ProductInterface;
use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Customer\Model\Session as CustomerSession;
use Magento\Framework\App\Action\Context;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\ProductAlert\Model\Stock as StockModel;
use Magento\Store\Model\StoreManagerInterface;

/**
 * Stock Unsubscribe Action
 */
class Stock extends Unsubscribe implements HttpGetActionInterface, HttpPostActionInterface
{
    /** @var ProductRepositoryInterface */
    protected $productRepository;

    /** @var StoreManagerInterface */
    protected $storeManager;

    /** @var ProductAlertStockRepositoryInterface */
    protected $alertStockRepository;

    /**
     * Stock constructor.
     *
     * @param Context $context
     * @param CustomerSession $customerSession
     * @param ProductRepositoryInterface $productRepository
     * @param StoreManagerInterface $storeManager
     * @param ProductAlertStockRepositoryInterface $alertStockRepository
     */
    public function __construct(
        Context $context,
        CustomerSession $customerSession,
        ProductRepositoryInterface $productRepository,
        StoreManagerInterface $storeManager,
        ProductAlertStockRepositoryInterface $alertStockRepository
    ) {
        parent::__construct($context, $customerSession);
        $this->productRepository = $productRepository;
        $this->storeManager = $storeManager;
        $this->alertStockRepository = $alertStockRepository;
    }

    /**
     * @inheritDoc
     */
    public function execute()
    {
        if (!$this->getProductId()) {
            return $this->createRedirect()->setPath('/');
        }

        $product = null;
        $redirectPath = $this->customerSession->isLoggedIn() ? 'productalert/customer/' : '/';
        try {
            $product = $this->retrieveProduct();
            $model = $this->alertStockRepository->loadBy($this->createSearchModel());
            if ($model->getId()) {
                $this->alertStockRepository->delete($model);
            }
            $this->messageManager->addSuccessMessage(__('You will no longer receive stock alerts for this product.'));
        } catch (NoSuchEntityException $noEntityException) {
            $this->messageManager->addErrorMessage(__('The product was not found.'));
        } catch (Exception $e) {
            $this->messageManager->addExceptionMessage(
                $e,
                __("The alert subscription couldn't update at this time. Please try again later.")
            );
        }

        return $product && !$this->customerSession->isLoggedIn()
            ? $this->createRedirect()->setUrl($product->getProductUrl())
            : $this->createRedirect()->setPath($redirectPath);
    }

    /**
     * Get Product Id
     *
     * @return int
     */
    protected function getProductId(): int
    {
        return (int) $this->getRequest()->getParam('product');
    }

    /**
     * Create Search Model
     *
     * @return StockModel
     * @throws NoSuchEntityException
     */
    protected function createSearchModel(): StockModel
    {
        $guestToken = $this->getRequest()->getParam('guest_token');
        $store = $this->storeManager->getStore();
        $model = $this->alertStockRepository->create();
        $model->setCustomerId($guestToken ? null : $this->customerSession->getCustomerId())
              ->setProductId($this->getProductId())
              ->setWebsiteId($store->getWebsiteId())
              ->setStoreId($store->getId())
              ->setData('guest_token', $guestToken);

        return $model;
    }

    /**
     * Retrieve Product
     *
     * @return ProductInterface
     * @throws NoSuchEntityException
     */
    protected function retrieveProduct(): ProductInterface
    {
        $product = $this->productRepository->getById($this->getProductId());
        if (!$product->isVisibleInCatalog()) {
            throw new NoSuchEntityException();
        }

        return $product;
    }
}
