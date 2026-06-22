<?php
declare(strict_types=1);

namespace Fluid\PaymentIcon\Controller\Adminhtml\PaymentIcon;

use Fluid\PaymentIcon\Api\Data\PaymentIconInterfaceFactory;
use Magento\Backend\App\Action;
use Magento\Backend\Model\View\Result\Page;
use Magento\Backend\Model\View\Result\Redirect;
use Magento\Framework\Registry;
use Magento\Framework\View\Result\PageFactory;

class Edit extends PaymentIconController
{
    /**
     * @var Registry
     */
    protected Registry $coreRegistry;

    /**
     * @var PageFactory
     */
    protected PageFactory $resultPageFactory;

    /**
     * @var PaymentIconInterfaceFactory
     */
    protected PaymentIconInterfaceFactory $paymentIconFactory;

    /**
     * @param Action\Context $context
     * @param PageFactory $resultPageFactory
     * @param Registry $registry
     * @param PaymentIconInterfaceFactory $paymentIconFactory
     */
    public function __construct(
        Action\Context $context,
        PageFactory $resultPageFactory,
        Registry $registry,
        PaymentIconInterfaceFactory $paymentIconFactory
    ) {
        parent::__construct($context);
        $this->paymentIconFactory =  $paymentIconFactory;
        $this->resultPageFactory = $resultPageFactory;
        $this->coreRegistry = $registry;
    }

    /**
     * Init actions
     *
     * @return Page
     */
    protected function _initAction()
    {
        // load layout, set active menu and breadcrumbs
        /** @var Page $resultPage */
        $resultPage = $this->resultPageFactory->create();
        $resultPage->setActiveMenu('Fluid_PaymentIcon::Collection')
            ->addBreadcrumb(__('Collection'), __('Collection'))
            ->addBreadcrumb(__('Manage Collection'), __('Manage Collection'));

        return $resultPage;
    }

    /**
     * Edit Collection
     *
     * @return Page|Redirect|\Magento\Framework\Controller\Result\Redirect
     * @SuppressWarnings(PHPMD.NPathComplexity)
     */
    public function execute()
    {
        // 1. Get ID and create model
        $id = $this->getRequest()->getParam('id');
        $model = $this->paymentIconFactory->create();

        // 2. Initial checking
        if ($id) {
            $model->load($id);
            if (!$model->getId()) {
                $this->messageManager->addErrorMessage(__('This block no longer exists.'));
                /** @var Redirect $resultRedirect */
                $resultRedirect = $this->resultRedirectFactory->create();

                return $resultRedirect->setPath('*/*/');
            }
        }

        $this->coreRegistry->register('payment_icon', $model);

        // 5. Build edit form
        /** @var Page $resultPage */
        $resultPage = $this->resultPageFactory->create();
        $this->initPage($resultPage)->addBreadcrumb(
            $id ? __('Edit Payment icon') : __('New Payment icon'),
            $id ? __('Edit Payment icon') : __('New Payment icon')
        );
        $resultPage->getConfig()->getTitle()->prepend(__('Payment icons'));
        $resultPage->getConfig()->getTitle()->prepend($model->getId() ? $model->getName() :
            __('New Payment icon'));

        return $resultPage;
    }
}
