<?php
declare(strict_types=1);

namespace Fluid\ProductIcon\Api\Data;

interface ProductIconInterface
{
    /**
     * Fields
     */
    const ENTITY_ID = 'id';
    const NAME = 'name';
    const IMAGE = 'image';
    const TEXT = 'text';
    const POSITION = 'position';

    /**
     * Get entity id
     *
     * @return int
     */
    public function getEntityId(): int;

    /**
     * Get product icon name
     *
     * @return string
     */
    public function getName(): string;

    /**
     * Set product icon name
     *
     * @param string $productIconName
     *
     * @return ProductIconInterface
     */
    public function setName(string $productIconName): ProductIconInterface;

    /**
     * Get product icon image
     *
     * @return string|null
     */
    public function getImage(): ?string;

    /**
     * Set product icon image
     *
     * @param string $productIconImage
     *
     * @return ProductIconInterface
     */
    public function setImage(string $productIconImage): ProductIconInterface;

    /**
     * Get catalog icon text
     *
     * @return string|null
     */
    public function getText(): ?string;

    /**
     * Set catalog icon text
     *
     * @param string $productIconText
     *
     * @return ProductIconInterface
     */
    public function setText(string $productIconText): ProductIconInterface;

    /**
     * Get position
     *
     * @return string|null
     */
    public function getPosition(): ?string;

    /**
     * Set product icon name
     *
     * @param string $position
     *
     * @return ProductIconInterface
     */
    public function setPosition(string $position): ProductIconInterface;
}
