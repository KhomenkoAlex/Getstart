<?php

declare(strict_types = 1);

namespace Fluid\ProductAlert\Model\Validator;

use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Phrase;
use Magento\Framework\Validation\ValidationResult;
use Magento\Framework\Validation\ValidationResultFactory;
use Magento\Framework\Validator\EmailAddress as EmailAddressValidator;
use Magento\ProductAlert\Model\Stock as StockModel;

/**
 * Stock Alert Validator
 */
class Stock
{
    /** @var ValidationResultFactory */
    protected $validationResultFactory;

    /** @var EmailAddressValidator */
    protected $emailAddressValidator;

    /** @var array */
    protected $errors = [];

    /** @var ProductRepositoryInterface */
    protected $productRepository;

    /**
     * Stock constructor.
     *
     * @param ValidationResultFactory $validationResultFactory
     * @param EmailAddressValidator $emailAddressValidator
     * @param ProductRepositoryInterface $productRepository
     */
    public function __construct(
        ValidationResultFactory $validationResultFactory,
        EmailAddressValidator $emailAddressValidator,
        ProductRepositoryInterface $productRepository
    ) {
        $this->validationResultFactory = $validationResultFactory;
        $this->emailAddressValidator = $emailAddressValidator;
        $this->productRepository = $productRepository;
    }

    /**
     * Validate
     *
     * @param StockModel $stock
     *
     * @return ValidationResult
     */
    public function validate(StockModel $stock): ValidationResult
    {
        $this->errors = [];
        $this->validateEmail($stock->getData('email'), (bool) !$stock->getData('customer_id'));
        $this->validateProductId($stock->getData('product_id'), 'Product Id');
        if (null !== $stock->getData('configurable_id')) {
            $this->validateProductId($stock->getData('configurable_id'), 'Configurable Product Id');
        }

        return $this->validationResultFactory->create(['errors' => $this->errors]);
    }

    /**
     * Validate Email
     *
     * @param string $email
     * @param bool $required
     */
    protected function validateEmail(?string $email, bool $required): void
    {
        if (empty($email)) {
            if ($required) {
                $this->addError(__('Email is required'));
            }

            return;
        }
        if (!$this->emailAddressValidator->isValid($email)) {
            $this->addError(__('Please enter a valid email address.'));
        }
    }

    /**
     * Add Error
     *
     * @param Phrase $message
     */
    protected function addError(Phrase $message): void
    {
        $this->errors[] = $message;
    }

    /**
     * Validate Product Exists
     *
     * @param int $productId
     * @param string $label
     */
    protected function validateProductId(int $productId, string $label): void
    {
        if (empty($productId)) {
            $this->addError(__('The %1 is undefined', __($label)));

            return;
        }

        try {
            $this->productRepository->getById($productId);
        } catch (NoSuchEntityException $e) {
            $this->addError(__('The %1=%2 not found', __($label), $productId));
        }
    }
}
