<?php
declare(strict_types=1);

namespace Fluid\PaymentIcon\Controller\Adminhtml\PaymentIcon;

use Fluid\PaymentIcon\Api\PaymentIconRepositoryInterface;
use Magento\Backend\App\Action;
use Magento\Backend\Model\View\Result\Redirect;
use Magento\Framework\Controller\ResultInterface;

class Delete extends PaymentIconController
{
    /**
     * @var PaymentIconRepositoryInterface
     */
    protected PaymentIconRepositoryInterface $paymentIconRepository;

    /**
     * @param Action\Context $context
     * @param PaymentIconRepositoryInterface $paymentIconRepository
     */
    public function __construct(
        Action\Context $context,
        PaymentIconRepositoryInterface $paymentIconRepository
    ) {
        $this->paymentIconRepository = $paymentIconRepository;
        parent::__construct($context);
    }

    /**
     * Delete action
     *
     * @return ResultInterface
     */
    public function execute()
    {
        /** @var Redirect $resultRedirect */
        $resultRedirect = $this->resultRedirectFactory->create();
        $id = $this->getRequest()->getParam('id');
        if ($id) {
            try {
                $paymentIcon = $this->paymentIconRepository->getById($id);
                $this->paymentIconRepository->delete($paymentIcon);
                $this->messageManager->addSuccessMessage(__('The benefit has been deleted.'));
                return $resultRedirect->setPath('*/*/');
            } catch (\Exception $exception) {
                $this->messageManager->addErrorMessage($exception->getMessage());
                return $resultRedirect->setPath('*/*/edit', ['id' => $id]);
            }
        }
        $this->messageManager->addErrorMessage(__('We can\'t find the benefit to delete.'));

        return $resultRedirect->setPath('*/*/');
    }
}
