<?php
declare(strict_types=1);

namespace Fluid\ProductIcon\Controller\Adminhtml\Producticon;

use Fluid\ProductIcon\Api\ProductIconRepositoryInterface;
use Magento\Backend\App\Action;
use Magento\Backend\Model\View\Result\Redirect;
use Magento\Framework\Controller\ResultInterface;

class Delete extends ProductIconController
{
    /**
     * @var ProductIconRepositoryInterface
     */
    protected ProductIconRepositoryInterface $productIconRepositoy;

    /**
     * @param Action\Context $context
     * @param ProductIconRepositoryInterface $productIconRepository
     */
    public function __construct(
        Action\Context $context,
        ProductIconRepositoryInterface $productIconRepository
    ) {
        $this->productIconRepositoy = $productIconRepository;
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
                $productIcon = $this->productIconRepositoy->getById($id);
                $this->productIconRepositoy->delete($productIcon);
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
