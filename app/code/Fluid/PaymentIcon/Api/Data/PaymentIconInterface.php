<?php
declare(strict_types=1);

namespace Fluid\PaymentIcon\Api\Data;

interface PaymentIconInterface
{
    /**
     * Fields
     */
    const ENTITY_ID = 'id';
    const PAYMENT_METHOD = 'payment_method';
    const IMAGE = 'image';
    /**
     * Get entity id
     *
     * @return int
     */
    public function getEntityId(): int;

    /**
     * Get payment method
     *
     * @return string
     */
    public function getPaymentMethod(): string;

    /**
     * Set payment method
     *
     * @param string $paymentMethod
     *
     * @return PaymentIconInterface
     */
    public function setPaymentMethod(string $paymentMethod): PaymentIconInterface;

    /**
     * Get payment icon image
     *
     * @return string|null
     */
    public function getImage(): ?string;

    /**
     * Set payment icon image
     *
     * @param string $paymentIconImage
     *
     * @return PaymentIconInterface
     */
    public function setImage(string $paymentIconImage): PaymentIconInterface;
}
