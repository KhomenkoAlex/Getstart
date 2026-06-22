<?php
declare(strict_types=1);

namespace Fluid\PaymentIcon\Controller\Adminhtml\PaymentIcon;

use Fluid\PaymentIcon\Api\Data\PaymentIconInterface;
use Fluid\PaymentIcon\Api\Data\PaymentIconInterfaceFactory;
use Fluid\PaymentIcon\Api\PaymentIconRepositoryInterface;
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
class Save extends PaymentIconController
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
     * @var PaymentIconRepositoryInterface
     */
    protected PaymentIconRepositoryInterface $paymentIconRepository;

    /**
     * @var PaymentIconInterfaceFactory
     */
    protected PaymentIconInterfaceFactory $paymentIconFactory;

    /**
     * @param Action\Context $context
     * @param PageFactory $resultPageFactory
     * @param DataPersistor $dataPersistor
     * @param PaymentIconRepositoryInterface $paymentIconRepository
     * @param PaymentIconInterfaceFactory $paymentIconInterfaceFactory
     * @param ImageUploader $imageUploader
     */
    public function __construct(
        Action\Context $context,
        PageFactory $resultPageFactory,
        DataPersistor $dataPersistor,
        PaymentIconRepositoryInterface $paymentIconRepository,
        PaymentIconInterfaceFactory $paymentIconFactory,
        ImageUploader $imageUploader
    ) {
        parent::__construct($context);
        $this->resultPageFactory = $resultPageFactory;
        $this->dataPersistor = $dataPersistor;
        $this->paymentIconRepository = $paymentIconRepository;
        $this->paymentIconFactory = $paymentIconFactory;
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

            /** @var PaymentIconInterface $model */
            $model = $this->paymentIconFactory->create();

            $id = $this->getRequest()->getParam('id');
            if ($id) {
                try {
                    $model = $this->paymentIconRepository->getById($id);
                } catch (LocalizedException $e) {
                    $this->messageManager->addErrorMessage(__('This payment icon no longer exists.'));
                    return $resultRedirect->setPath('*/*/');
                }
            }

            $data = $this->filterPaymentIconData($data);

            $model->setData($data);

            try {
                $this->paymentIconRepository->save($model);
                $this->messageManager->addSuccessMessage(__('You saved the payment icon.'));
                $this->dataPersistor->clear('fluid_payment_icon');

                return $this->processPaymentIconReturn($model, $data, $resultRedirect);
            } catch (LocalizedException $e) {
                $this->messageManager->addErrorMessage($e->getMessage());
            } catch (\Exception $e) {
                $this->messageManager->addExceptionMessage($e,
                    __('Something went wrong while saving the payment icon.')
                );
            }

            $this->dataPersistor->set('fluid_payment_icon', $data);

            return $resultRedirect->setPath('*/*/edit', ['id' => $id]);
        }

        return $resultRedirect->setPath('*/*/');
    }

    /**
     * Process and set the payment icon return
     *
     * @param PaymentIconInterface $model
     * @param array $data
     * @param ResultInterface $resultRedirect
     *
     * @return ResultInterface
     */
    private function processPaymentIconReturn(PaymentIconInterface $model, array $data, ResultInterface $resultRedirect)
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
    protected function filterPaymentIconData(array $data): array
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
