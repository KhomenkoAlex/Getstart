<?php
declare(strict_types=1);

namespace Fluid\ProductIcon\Controller\Adminhtml\Producticon;

use Fluid\ProductIcon\Api\Data\ProductIconInterfaceFactory;
use Magento\Backend\App\Action;
use Magento\Backend\Model\View\Result\Page;
use Magento\Backend\Model\View\Result\Redirect;
use Magento\Framework\Registry;
use Magento\Framework\View\Result\PageFactory;

class Edit extends ProductIconController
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
     * @var ProductIconInterfaceFactory
     */
    protected ProductIconInterfaceFactory $productIconFactory;

    /**
     * @param Action\Context $context
     * @param PageFactory $resultPageFactory
     * @param Registry $registry
     * @param ProductIconInterfaceFactory $productIconInterfaceFactory
     */
    public function __construct(
        Action\Context $context,
        PageFactory $resultPageFactory,
        Registry $registry,
        ProductIconInterfaceFactory $productIconInterfaceFactory
    ) {
        parent::__construct($context);
        $this->productIconFactory =  $productIconInterfaceFactory;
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
        $resultPage->setActiveMenu('Fluid_ProductIcon::Collection')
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
        $model = $this->productIconFactory->create();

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

        $this->coreRegistry->register('product_icon', $model);

        // 5. Build edit form
        /** @var Page $resultPage */
        $resultPage = $this->resultPageFactory->create();
        $this->initPage($resultPage)->addBreadcrumb(
            $id ? __('Edit Product icon') : __('New Product icon'),
            $id ? __('Edit Product icon') : __('New Product icon')
        );
        $resultPage->getConfig()->getTitle()->prepend(__('Product icons'));
        $resultPage->getConfig()->getTitle()->prepend($model->getId() ? $model->getName() :
            __('New Product icon'));

        return $resultPage;
    }
}
