<?php
declare(strict_types=1);

namespace Fluid\PaymentIcon\Model;

use Magento\Framework\Model\AbstractModel;
use Fluid\PaymentIcon\Api\Data\PaymentIconInterface;
use Fluid\PaymentIcon\Model\ResourceModel\PaymentIcon as PaymentIconResource;

class PaymentIcon extends AbstractModel implements PaymentIconInterface
{
    /**
     * Initialization.
     *
     * @return void
     * @SuppressWarnings(PHPMD.CamelCaseMethodName)
     */
    public function _construct()
    {
        $this->_init(PaymentIconResource::class);
    }

    /**
     * @inheritdoc
     */
    public function getEntityId(): int
    {
        return (int)$this->getData(self::ENTITY_ID);
    }

    /**
     * @inheritdoc
     */
    public function getPaymentMethod(): string
    {
        return $this->getData(self::PAYMENT_METHOD);
    }

    /**
     * @inheritdoc
     */
    public function setPaymentMethod(string $paymentMethod): PaymentIconInterface
    {
        return $this->setData(self::PAYMENT_METHOD, $paymentMethod);
    }

    /**
     * @inheritdoc
     */
    public function getImage(): ?string
    {
        return $this->getData(self::IMAGE);
    }

    /**
     * @inheritdoc
     */
    public function setImage(string $paymentIconImage): PaymentIconInterface
    {
        return $this->setData(self::IMAGE, $paymentIconImage);
    }
}
