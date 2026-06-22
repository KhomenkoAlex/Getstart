<?php
declare(strict_types=1);

namespace Fluid\PaymentIcon\Model\Source;

use Magento\Payment\Model\Config;
use Magento\Framework\App\Config\ScopeConfigInterface;

class PaymentMethods implements \Magento\Framework\Option\ArrayInterface
{
    protected $scopeConfigInterface;

    protected $paymentModelConfig;

    public function __construct(
        ScopeConfigInterface $scopeConfigInterface,
        Config $paymentModelConfig
    )
    {
        $this->scopeConfigInterface = $scopeConfigInterface;
        $this->paymentModelConfig = $paymentModelConfig;
    }

    public function toOptionArray()
    {
        $payments = $this->paymentModelConfig->getActiveMethods();
        $methods = array();
        foreach ($payments as $paymentCode => $paymentModel)
        {
            $paymentTitle = $this->scopeConfigInterface->getValue('payment/' . $paymentCode . '/title');
            $methods[$paymentCode] = [
                'label' => $paymentTitle,
                'value' => $paymentCode
            ];
            $methods['klarna_pay_later'] = [
                'label' => 'Pay in 30 days',
                'value' => 'klarna_pay_later'
            ];
            $methods['klarna_pay_over_time'] = [
                'label' => '3 interest-free instalments',
                'value' => 'klarna_pay_over_time'
            ];
        }

        return $methods;
    }
}