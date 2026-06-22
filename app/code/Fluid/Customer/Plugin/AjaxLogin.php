<?php
namespace Fluid\Customer\Plugin;

use Magento\Customer\Controller\Ajax\Login;
use Magento\Customer\Model\Account\Redirect;
use Magento\Framework\Stdlib\Cookie\CookieMetadataFactory;
use Magento\Framework\Stdlib\CookieManagerInterface;
use Magento\Framework\App\Response\RedirectInterface;
use Psr\Log\LoggerInterface;

class AjaxLogin
{
    /**
     * @param CookieManagerInterface $cookieManager
     * @param CookieMetadataFactory  $cookieMetadataFactory
     * @param RedirectInterface      $redirect
     * @param LoggerInterface        $logger
     */
    public function __construct(
        protected CookieManagerInterface $cookieManager,
        protected CookieMetadataFactory  $cookieMetadataFactory,
        protected RedirectInterface      $redirect,
        protected LoggerInterface        $logger
    ) {
    }

    /**
     * @param Login $subject
     *
     * @return void
     */
    public function beforeExecute(Login $subject): void
    {
        $metadata = $this->cookieMetadataFactory
            ->createPublicCookieMetadata()
            ->setDuration(86400)
            ->setSecure(true)
            ->setHttpOnly(false);

        try {
            $this->cookieManager->setPublicCookie(
                Redirect::LOGIN_REDIRECT_URL,
                $this->redirect->getRefererUrl(),
                $metadata
            );
        } catch (\Exception $exception) {
            $this->logger->error($exception->getMessage());
        }
    }
}
