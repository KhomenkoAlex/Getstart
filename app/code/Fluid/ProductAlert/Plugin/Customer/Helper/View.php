<?php

declare(strict_types = 1);

namespace Fluid\ProductAlert\Plugin\Customer\Helper;

use Magento\Customer\Api\Data\CustomerInterface;
use Magento\Customer\Helper\View as Subject;

/**
 * Customer View Helper Plugin
 */
class View
{
    /**
     * After Get Customer Name
     *
     * Return empty string for guest customer
     *
     * @param Subject $subject
     * @param string $result
     * @param CustomerInterface $customerData
     *
     * @return string
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public function afterGetCustomerName(Subject $subject, string $result, CustomerInterface $customerData): string
    {
        return $result === ' ' ? '' :  $customerData->getFirstname();
    }
}
