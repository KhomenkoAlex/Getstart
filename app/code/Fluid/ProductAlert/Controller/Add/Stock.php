<?php

declare(strict_types = 1);

namespace Fluid\ProductAlert\Controller\Add;

use Fluid\ProductAlert\Api\ProductAlertStockRepositoryInterface;
use Fluid\ProductAlert\Model\Validator\Stock as Validator;
use Magento\Catalog\Api\Data\ProductInterface;
use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\Controller\Result\Json;
use Magento\Framework\Data\Form\FormKey\Validator as FormKeyValidator;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Math\Random;
use Magento\Store\Model\StoreManagerInterface;
use Psr\Log\LoggerInterface;

/**
 * Add Stock Controller Action
 */
class Stock extends Action
{
    /** @var ProductAlertStockRepositoryInterface */
    protected $alertStockRepository;

    /** @var StoreManagerInterface */
    protected $storeManager;


    /** @var Validator */
    protected $validator;

    /** @var CustomerRepositoryInterface */
    protected $customerRepository;

    /** @var LoggerInterface */
    protected $logger;

    /** @var Random */
    protected $randomMath;
    /**
     * @var ProductRepositoryInterface
     */
    protected $productRepository;


    /**
     * @param Context $context
     * @param Validator $validator
     * @param ProductAlertStockRepositoryInterface $alertStockRepository
     * @param Random $randomMath
     * @param StoreManagerInterface $storeManager
     * @param CustomerRepositoryInterface $customerRepository
     * @param LoggerInterface $logger
     * @param ProductRepositoryInterface $productRepository
     */
    public function __construct(
        Context $context,
        Validator $validator,
        ProductAlertStockRepositoryInterface $alertStockRepository,
        Random $randomMath,
        StoreManagerInterface $storeManager,
        CustomerRepositoryInterface $customerRepository,
        LoggerInterface $logger,
        ProductRepositoryInterface $productRepository
    ) {
        parent::__construct($context);
        $this->alertStockRepository = $alertStockRepository;
        $this->storeManager = $storeManager;
        $this->validator = $validator;
        $this->customerRepository = $customerRepository;
        $this->logger = $logger;
        $this->randomMath = $randomMath;
        $this->productRepository = $productRepository;
    }

    /**
     * @inheritDoc
     */
    public function execute()
    {
        try {
            $parentProductId = $this->getRequest()->getParam('parent_id');
            $selectedOption = $this->getRequest()->getParam('selected_option');
            $configurableProduct = $this->productRepository->getById($parentProductId);
            $children = $configurableProduct->getTypeInstance()->getUsedProducts($configurableProduct);
            $selectedChild = $this->getSelectedConfigurableChild($children, (int) $selectedOption);

            $store = $this->storeManager->getStore();
            $stock = $this->alertStockRepository->create();
            $stock->setWebsiteId($store->getWebsiteId())
                  ->setStoreId($store->getId())
                  ->setCustomerId($this->getCustomerId())
                  ->setProductId((int) $selectedChild->getId())
                  ->setData('configurable_id', (int) $this->getRequest()->getParam('parent_id') ?: null)
                  ->setData('email', $this->getRequest()->getParam('email'))
                  ->setData('guest_token', $stock->getCustomerId() ? null : $this->getGuestToken());

            if (!$this->validator->validate($stock)->isValid()) {
                return $this->createGeneralErrorJsonResponse();
            }
            if (!$this->alertStockRepository->isUnique($stock)) {
                return $this->createJsonResponse([
                    'success' => false,
                    'message' => __('Alert subscription already exists.'),
                ]);
            }
            $this->alertStockRepository->save($stock);

        } catch (LocalizedException $e) {
            $this->logger->error('Product Alert: ' . $e->getMessage());

            return $this->createGeneralErrorJsonResponse();
        }

        return $this->createJsonResponse([
            'success' => true,
            'message' => __('You have successfully signed up to receive product availability notifications'),
        ]);
    }

    /**
     * Create JSON Response
     *
     * @param array $data
     *
     * @return Json
     */
    protected function createJsonResponse(array $data): Json
    {
        /** @var Json $response */
        $response = $this->resultFactory->create(ResultFactory::TYPE_JSON);
        $response->setData($data);

        return $response;
    }

    /**
     * Create General Error Json Response
     *
     * @return Json
     */
    protected function createGeneralErrorJsonResponse(): Json
    {
        return $this->createJsonResponse([
            'success' => false,
            'message' => __('An error has occurred, please try again later.'),
        ]);
    }

    /**
     * Get Customer Id
     *
     * @return int|null
     */
    protected function getCustomerId(): ?int
    {
        try {
            $customer = $this->customerRepository->get($this->getRequest()->getParam('email'));

            return (int) $customer->getId();
        } catch (LocalizedException $e) {
            return null;
        }
    }

    /**
     * Get Guest Token
     *
     * @return string|null
     * @throws LocalizedException
     */
    protected function getGuestToken(): ?string
    {
        $email = (string) $this->getRequest()->getParam('email');

        return $this->alertStockRepository->getGuestTokenByEmail($email) ?: $this->randomMath->getUniqueHash();
    }

    /**
     * @param array $children
     * @param int $selectedOption
     * @return ProductInterface|null
     */
    protected function getSelectedConfigurableChild(array $children, int $selectedOption): ?ProductInterface
    {
        $selectedChild = null;
        foreach ($children as $simpleProduct) {
            if ((int) $simpleProduct->getProductSize() === (int) $selectedOption) {
                $selectedChild = $simpleProduct;
                break;
            }
        }

        return $selectedChild;
    }
}
