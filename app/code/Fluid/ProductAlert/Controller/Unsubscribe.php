<?php
declare(strict_types = 1);

namespace Fluid\ProductAlert\Controller;

use Magento\Customer\Model\Session as CustomerSession;
use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Controller\Result\Redirect;
use Magento\Framework\Controller\ResultFactory;

/**
 * Abstract Unsubscribe Action
 */
abstract class Unsubscribe extends Action
{
    /** @var CustomerSession */
    protected $customerSession;

    /**
     * Unsubscribe constructor.
     *
     * @param Context $context
     * @param CustomerSession $customerSession
     */
    public function __construct(Context $context, CustomerSession $customerSession)
    {
        parent::__construct($context);
        $this->customerSession = $customerSession;
    }

    /**
     * Create Redirect
     *
     * @return Redirect
     */
    protected function createRedirect(): Redirect
    {
        return $this->resultFactory->create(ResultFactory::TYPE_REDIRECT);
    }

    /**
     * @inheritDoc
     */
    public function dispatch(RequestInterface $request)
    {
        if (!$this->authenticate()) {
            $this->_actionFlag->set('', 'no-dispatch', true);
        }

        return parent::dispatch($request);
    }

    /**
     * Authenticate
     *
     * @return bool
     */
    protected function authenticate(): bool
    {
        if ($this->getRequest()->getParam('guest_token')) {
            return true;
        }
        $loggedIn = $this->customerSession->authenticate();
        if (!$loggedIn && !$this->customerSession->getBeforeUrl()) {
            $this->customerSession->setBeforeUrl($this->_redirect->getRefererUrl());
        }

        return $loggedIn;
    }
}
