<?php
declare(strict_types=1);

namespace Fluid\PaymentIcon\Controller\Adminhtml\PaymentIcon;

use Magento\Backend\App\Action;
use Magento\Backend\Model\View\Result\Page;

abstract class PaymentIconController extends Action
{
    const ADMIN_RESOURCE = 'Fluid_PaymentIcon::collection';

    /**
     * Init page
     *
     * @param Page $resultPage
     * @return Page
     */
    protected function initPage($resultPage)
    {
        $resultPage->setActiveMenu('Fluid_PaymentIcon::collection')
            ->addBreadcrumb(__('Payment Icon'), __('Payment Icon'))
            ->addBreadcrumb(__('Payment Icon'), __('Payment Icon'));

        return $resultPage;
    }
}
