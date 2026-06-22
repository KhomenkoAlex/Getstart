<?php
declare(strict_types=1);

namespace Fluid\ProductIcon\Controller\Adminhtml\Producticon;

use Magento\Backend\App\Action;
use Magento\Backend\Model\View\Result\Page;

abstract class ProductIconController extends Action
{
    const ADMIN_RESOURCE = 'Fluid_ProductIcon::collection';

    /**
     * Init page
     *
     * @param Page $resultPage
     * @return Page
     */
    protected function initPage($resultPage)
    {
        $resultPage->setActiveMenu('Fluid_ProductIcon::collection')
            ->addBreadcrumb(__('Product Icon'), __('Product Icon'))
            ->addBreadcrumb(__('Product Icon'), __('Product Icon'));

        return $resultPage;
    }
}
