<?php

declare(strict_types = 1);

namespace Fluid\ProductAlert\Controller\Unsubscribe;

use Fluid\ProductAlert\Api\ProductAlertStockRepositoryInterface;
use Fluid\ProductAlert\Controller\Unsubscribe;
use Exception;
use Magento\Customer\Model\Session as CustomerSession;
use Magento\Framework\App\Action\Context;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\Exception\LocalizedException;

/**
 * Unsubscribe All Stock Action
 */
class StockAll extends Unsubscribe implements HttpGetActionInterface
{
    /** @var ProductAlertStockRepositoryInterface */
    protected $alertStockRepository;

    /**
     * StockAll constructor.
     *
     * @param Context $context
     * @param CustomerSession $customerSession
     * @param ProductAlertStockRepositoryInterface $alertStockRepository
     */
    public function __construct(
        Context $context,
        CustomerSession $customerSession,
        ProductAlertStockRepositoryInterface $alertStockRepository
    ) {
        parent::__construct($context, $customerSession);
        $this->alertStockRepository = $alertStockRepository;
    }

    /**
     * @inheritDoc
     */
    public function execute()
    {
        try {
            $this->delete();
            $this->messageManager->addSuccessMessage(__('You will no longer receive stock alerts.'));
        } catch (Exception $e) {
            $this->messageManager->addExceptionMessage($e, __('Unable to update the alert subscription.'));
        }

        return $this->createRedirect()->setPath(
            $this->getRequest()->getParam('guest_token') ? '/' : 'customer/account/'
        );
    }

    /**
     * Delete
     *
     * @throws LocalizedException
     */
    protected function delete(): void
    {
        $guestToken = $this->getRequest()->getParam('guest_token');
        if ($guestToken) {
            $this->alertStockRepository->deleteGuest((string) $guestToken);

            return;
        }
        $this->alertStockRepository->deleteCustomer((int) $this->customerSession->getCustomerId());
    }
}
