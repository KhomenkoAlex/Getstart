<?php

namespace Fluid\PaymentIcon\ViewModel;

use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\Framework\Filesystem;
use Magento\Framework\View\Element\Block\ArgumentInterface;
use Magento\Store\Model\StoreManagerInterface;
use Fluid\PaymentIcon\Api\PaymentIconRepositoryInterface;
use Fluid\PaymentIcon\Helper\PaymentIconHelper;
class PaymentMethodIconViewModel implements ArgumentInterface
{
    public function __construct(
        private PaymentIconRepositoryInterface $paymentIconRepository,
        private PaymentIconHelper $iconHelper

    ) {}

    public function getPaymentIconByMethodCode(string $paymentMethodCode): string
    {
        $paymentIcon = $this->paymentIconRepository->getByCode($paymentMethodCode);
        $result =  $paymentIcon->getImage() ?
            $this->iconHelper->getMediaUrl() . $paymentIcon->getImage() : '';
        return $result;
    }
}
