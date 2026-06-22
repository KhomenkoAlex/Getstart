<?php

declare(strict_types = 1);

namespace Fluid\ProductAlert\Controller\Customer;

use Magento\Customer\Controller\AbstractAccount;
use Magento\Framework\Controller\ResultFactory;

/**
 * Product Alert Index Action
 */
class Index extends AbstractAccount
{
    /**
     * @inheritDoc
     */
    public function execute()
    {
        return $this->resultFactory->create(ResultFactory::TYPE_PAGE);
    }
}
