<?php
declare(strict_types=1);

namespace Fluid\ProductIcon\Controller\Adminhtml\Producticon;

use Fluid\ProductIcon\Api\Data\ProductIconInterface;
use Fluid\ProductIcon\Api\Data\ProductIconInterfaceFactory;
use Fluid\ProductIcon\Api\ProductIconRepositoryInterface;
use Magento\Backend\App\Action;
use Magento\Backend\Model\View\Result\Redirect;
use Magento\Catalog\Model\ImageUploader;
use Magento\Framework\App\Request\DataPersistor;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\View\Result\PageFactory;

/**
 * Class Save
 *
 * @author  Fluid Digital
 */
class Save extends ProductIconController
{
    /**
     * @var PageFactory
     */
    protected PageFactory $resultPageFactory;

    /**
     * @var DataPersistor
     */
    protected DataPersistor $dataPersistor;

    /**
     * @var ImageUploader
     */
    protected ImageUploader $imageUploader;

    /**
     * @var ProductIconRepositoryInterface
     */
    protected ProductIconRepositoryInterface $productIconRepository;

    /**
     * @var ProductIconInterfaceFactory
     */
    protected ProductIconInterfaceFactory $productIconFactory;

    /**
     * @param Action\Context $context
     * @param PageFactory $resultPageFactory
     * @param DataPersistor $dataPersistor
     * @param ProductIconRepositoryInterface $productIconRepository
     * @param ProductIconInterfaceFactory $productIconInterfaceFactory
     * @param ImageUploader $imageUploader
     */
    public function __construct(
        Action\Context $context,
        PageFactory $resultPageFactory,
        DataPersistor $dataPersistor,
        ProductIconRepositoryInterface $productIconRepository,
        ProductIconInterfaceFactory $productIconInterfaceFactory,
        ImageUploader $imageUploader
    ) {
        parent::__construct($context);
        $this->resultPageFactory = $resultPageFactory;
        $this->dataPersistor = $dataPersistor;
        $this->productIconRepository = $productIconRepository;
        $this->productIconFactory = $productIconInterfaceFactory;
        $this->imageUploader = $imageUploader;
    }

    /**
     * Save action
     *
     * @return ResultInterface
     */
    public function execute()
    {
        /** @var Redirect $resultRedirect */
        $resultRedirect = $this->resultRedirectFactory->create();
        $data = $this->getRequest()->getPostValue();
        if ($data) {
            if (empty($data['id'])) {
                $data['id'] = null;
            }

            /** @var ProductIconInterface $model */
            $model = $this->productIconFactory->create();

            $id = $this->getRequest()->getParam('id');
            if ($id) {
                try {
                    $model = $this->productIconRepository->getById($id);
                } catch (LocalizedException $e) {
                    $this->messageManager->addErrorMessage(__('This product icon no longer exists.'));
                    return $resultRedirect->setPath('*/*/');
                }
            }

            $data = $this->filterProductIconData($data);

            $model->setData($data);

            try {
                $this->productIconRepository->save($model);
                $this->messageManager->addSuccessMessage(__('You saved the product icon.'));
                $this->dataPersistor->clear('fluid_product_icon');

                return $this->processProductIconReturn($model, $data, $resultRedirect);
            } catch (LocalizedException $e) {
                $this->messageManager->addErrorMessage($e->getMessage());
            } catch (\Exception $e) {
                $this->messageManager->addExceptionMessage($e,
                    __('Something went wrong while saving the product icon.')
                );
            }

            $this->dataPersistor->set('fluid_product_icon', $data);

            return $resultRedirect->setPath('*/*/edit', ['id' => $id]);
        }

        return $resultRedirect->setPath('*/*/');
    }

    /**
     * Process and set the product icon return
     *
     * @param ProductIconInterface $model
     * @param array $data
     * @param ResultInterface $resultRedirect
     *
     * @return ResultInterface
     */
    private function processProductIconReturn(ProductIconInterface $model, array $data, ResultInterface $resultRedirect)
    {
        $redirect = $data['back'] ?? 'close';

        if ($redirect ==='continue') {
            $resultRedirect->setPath('*/*/edit', ['id' => $model->getId()]);
        } elseif ($redirect === 'close') {
            $resultRedirect->setPath('*/*/');
        }

        return $resultRedirect;
    }

    /**
     * Set image to null if it is deleted
     *
     * @param array $data
     *
     * @return array
     */
    protected function filterProductIconData(array $data): array
    {
        if (isset($data['image'][0]['name']) && isset($data['image'][0]['tmp_name'])) {
            $data['image'] = $data['image'][0]['name'];
            $this->imageUploader->moveFileFromTmp($data['image']);
        } elseif (isset($data['image'][0]['name']) && !isset($data['image'][0]['tmp_name'])) {
            $data['image'] = $data['image'][0]['name'];
        } else {
            $data['image'] = null;
        }

        return $data;
    }
}
