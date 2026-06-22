<?php

namespace Fluid\MenuLink\Controller\Adminhtml\Index;

use Fluid\MenuLink\Api\Data\MenuLinkInterfaceFactory;
use Fluid\MenuLink\Api\MenuLinkRepositoryInterface;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Catalog\Api\ProductRepositoryInterface\Proxy as ProductRepository;
use Magento\Catalog\Api\CategoryRepositoryInterface\Proxy as CategoryRepository;
use Magento\Cms\Helper\Page as CmsPageHelper;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\Exception\NoSuchEntityException;

class Save extends Action
{
    /**
     * @param Context $context
     * @param MenuLinkInterfaceFactory $menuLinkFactory
     * @param MenuLinkRepositoryInterface $menuLinkRepository
     * @param ProductRepository $productRepository
     * @param CategoryRepository $categoryRepository
     * @param CmsPageHelper $cmsPageHelper
     */
    public function __construct(
        Context                               $context,
        protected MenuLinkInterfaceFactory    $menuLinkFactory,
        protected MenuLinkRepositoryInterface $menuLinkRepository,
        protected ProductRepository           $productRepository,
        protected CategoryRepository          $categoryRepository,
        protected CmsPageHelper               $cmsPageHelper
    ) {
        parent::__construct($context);
    }

    /**
     * @return \Magento\Framework\Controller\Result\Redirect
     */
    public function execute()
    {
        $resultRedirect = $this->resultFactory->create(ResultFactory::TYPE_REDIRECT);

        try {
            $formData = $this->getRequest()->getPostValue();
            $menuLink = $this->menuLinkFactory->create();
            $menuLink->setIsActive($formData['is_active'] ?? false);
            $menuLink->setTitle($formData['title'] ?? '');
            $menuLink->setSortOrder($formData['sort_order'] ?? 0);
            $menuLink->setLinkId($formData['link_id'] ?? null);
            $menuLink->setUrl($this->getLinkUrl($formData));
            $menuLink->setUrlInfo($formData['url_info']);
            $this->menuLinkRepository->save($menuLink);
            $this->messageManager->addSuccessMessage(__('Menu link is saved!'));
        } catch (\Exception $exception) {
            $this->messageManager->addErrorMessage($exception->getMessage());
        }

        $resultRedirect->setPath('*/*/listing');

        return $resultRedirect;
    }

    /**
     * @param array $formData
     *
     * @return string
     */
    protected function getLinkUrl(array $formData): string
    {
        $linkUrl = $formData['url_info']['default'] ?? '';
        $getEntityUrlMethodName = $this->getUrlMethodName($formData['url_info']['type']);

        if (method_exists($this, $getEntityUrlMethodName)) {
            $linkUrl = $this->$getEntityUrlMethodName($formData['url_info']);
        }

        return $linkUrl;
    }

    protected function getUrlMethodName(string $entityType): string
    {
        return sprintf('get%sUrl', ucfirst($entityType));
    }

    /**
     * @param array $urlData
     *
     * @return string
     * @throws NoSuchEntityException
     */
    protected function getProductUrl(array $urlData): string
    {
        $product = $this->productRepository->getById($urlData[$urlData['type']]);

        return $product->getProductUrl() ?? '';
    }

    /**
     * @param array $urlData
     *
     * @return string
     * @throws NoSuchEntityException
     */
    protected function getCategoryUrl(array $urlData): string
    {
        $category = $this->categoryRepository->get($urlData[$urlData['type']]);

        return $category->getUrl() ?? '';
    }

    /**
     * @param array $urlData
     *
     * @return string
     */
    protected function getPageUrl(array $urlData): string
    {
        return $this->cmsPageHelper->getPageUrl($urlData[$urlData['type']]) ?? '';
    }



}
