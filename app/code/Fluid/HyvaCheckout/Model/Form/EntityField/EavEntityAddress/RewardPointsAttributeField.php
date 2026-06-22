<?php
declare(strict_types=1);

namespace Fluid\HyvaCheckout\Model\Form\EntityField\EavEntityAddress;

use Hyva\Checkout\Model\Form\EntityField\EavAttributeField;
use Magento\Config\Model\Config\Source\Nooptreq;
use Magento\Store\Model\ScopeInterface;

class RewardPointsAttributeField extends EavAttributeField
{
    /**
     * @return bool
     */
    public function canRender(): bool
    {
        $showRewardPoint = $this->scopeConfig->getValue(
            'magento_reward/general/is_enabled_on_front',
            ScopeInterface::SCOPE_STORE
        );
        return ! empty($showRewardPoint);
    }

    /**
     * @return bool
     */
    public function isRequired(): bool
    {
        $showRewardPoint = $this->scopeConfig->getValue(
            'magento_reward/general/is_enabled_on_front',
            ScopeInterface::SCOPE_STORE
        );
        return ! (empty($showRewardPoint) || $showRewardPoint !== Nooptreq::VALUE_REQUIRED);
    }
}
