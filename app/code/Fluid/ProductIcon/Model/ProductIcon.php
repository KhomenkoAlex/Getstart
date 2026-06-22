<?php
declare(strict_types=1);

namespace Fluid\ProductIcon\Model;

use Magento\Framework\Model\AbstractModel;
use Fluid\ProductIcon\Api\Data\ProductIconInterface;
use Fluid\ProductIcon\Model\ResourceModel\ProductIcon as ProductIconResource;

class ProductIcon extends AbstractModel implements ProductIconInterface
{
    /**
     * Initialization.
     *
     * @return void
     * @SuppressWarnings(PHPMD.CamelCaseMethodName)
     */
    public function _construct()
    {
        $this->_init(ProductIconResource::class);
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
    public function getName(): string
    {
        return $this->getData(self::NAME);
    }

    /**
     * @inheritdoc
     */
    public function setName(string $productIconName): ProductIconInterface
    {
        return $this->setData(self::NAME, $productIconName);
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
    public function setImage(string $productIconImage): ProductIconInterface
    {
        return $this->setData(self::IMAGE, $productIconImage);
    }

    /**
     * @inheritdoc
     */
    public function getText(): ?string
    {
        return $this->getData(self::TEXT);
    }

    /**
     * @inheritdoc
     */
    public function setText(string $productIconText): ProductIconInterface
    {
        return $this->setData(self::TEXT, $productIconText);
    }

    /**
     * @inheritdoc
     */
    public function getPosition(): ?string
    {
        return $this->getData(self::POSITION);
    }

    /**
     * @inheritdoc
     */
    public function setPosition(string $position): ProductIconInterface
    {
        return $this->setData(self::POSITION, $position);
    }
}
