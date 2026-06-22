<?php

declare(strict_types=1);

namespace Fluid\LinkedCoverProduct\Setup\Patch\Data;

use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\ResourceModel\Eav\Attribute;
use Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface;
use Magento\Eav\Setup\EavSetupFactory;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;
use Magento\Framework\Setup\Patch\PatchRevertableInterface;

class AddProductAttributes implements DataPatchInterface, PatchRevertableInterface
{
    /**
     * @var ModuleDataSetupInterface
     */
    protected $setup;

    /**
     * @var EavSetupFactory
     */
    protected $eavSetupFactory;

    /**
     * AddPostAttributes constructor.
     *
     * @param ModuleDataSetupInterface $setup
     * @param EavSetupFactory $eavSetupFactory
     */
    public function __construct(
        ModuleDataSetupInterface $setup,
        EavSetupFactory $eavSetupFactory,
    ) {
        $this->setup = $setup;
        $this->eavSetupFactory = $eavSetupFactory;
    }

    /**
     * @return DataPatchInterface|void
     * @throws \Magento\Framework\Exception\LocalizedException
     * @throws \Zend_Validate_Exception
     */
    public function apply()
    {
        /** @var \Magento\Eav\Setup\EavSetup $eavSetup */
        $eavSetup = $this->eavSetupFactory->create();
        $this->setup->getConnection()->startSetup();

        $eavSetup->addAttribute(
            Product::ENTITY,
            'linked_product_1',
            [
                'type' => 'text',
                'label' => 'linked Product 1',
                'backend' => '',
                'input' => 'text',
                'required' => false,
                'sort_order' => 6,
                'global' => Attribute::SCOPE_STORE,
                'group' => 'General',
                'searchable' => false,
                'filterable' => false,
                'apply_to' => '',
            ]
        );

        $eavSetup->addAttribute(
            Product::ENTITY,
            'linked_product_2',
            [
                'type' => 'text',
                'label' => 'linked Product 2',
                'backend' => '',
                'input' => 'text',
                'required' => false,
                'sort_order' => 6,
                'global' => Attribute::SCOPE_STORE,
                'group' => 'General',
                'searchable' => false,
                'filterable' => false,
                'apply_to' => '',
            ]
        );

        $eavSetup->addAttribute(
            Product::ENTITY,
            'linked_product_1_special_price',
            [
                'type' => 'decimal',
                'label' => 'linked Product 1 Special Price',
                'input' => 'price',
                'required' => false,
                'sort_order' => 6,
                'global' => ScopedAttributeInterface::SCOPE_WEBSITE,
                'used_in_product_listing' => false,
                'apply_to' => '',
                'group' => 'General',
                'is_used_in_grid' => false,
                'is_visible_in_grid' => false,
                'is_filterable_in_grid' => false,
            ]
        );

        $eavSetup->addAttribute(
            Product::ENTITY,
            'linked_product_2_special_price',
            [
                'type' => 'decimal',
                'label' => 'linked Product 2 Special Price',
                'input' => 'price',
                'required' => false,
                'sort_order' => 6,
                'global' => ScopedAttributeInterface::SCOPE_WEBSITE,
                'used_in_product_listing' => false,
                'apply_to' => '',
                'group' => 'General',
                'is_used_in_grid' => false,
                'is_visible_in_grid' => false,
                'is_filterable_in_grid' => false,
            ]
        );

        $this->setup->getConnection()->endSetup();
    }

    /**
     * @inheritdoc
     */
    public function revert()
    {
        $this->setup->getConnection()->startSetup();

        $this->setup->getConnection()->endSetup();
    }

    /**
     * @return array|string[]
     */
    public static function getDependencies()
    {
        return [];
    }

    /**
     * Get aliases (previous names) for the patch.
     *
     * @return string[]
     */
    public function getAliases()
    {
        return [];
    }
}
