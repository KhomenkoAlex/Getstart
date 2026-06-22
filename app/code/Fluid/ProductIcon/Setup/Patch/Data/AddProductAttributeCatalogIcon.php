<?php
declare(strict_types=1);

namespace Fluid\ProductIcon\Setup\Patch\Data;

use Fluid\ProductIcon\Model\Source\ProductIcon;
use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\ResourceModel\Eav\Attribute;
use Magento\Eav\Setup\EavSetupFactory;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;
use Magento\Eav\Model\Entity\Attribute\Backend\ArrayBackend;

class AddProductAttributeCatalogIcon implements DataPatchInterface
{
    /**
     * @var ModuleDataSetupInterface
     */
    protected ModuleDataSetupInterface $setup;

    /**
     * @var EavSetupFactory
     */
    protected EavSetupFactory $eavSetupFactory;

    /**
     * @param ModuleDataSetupInterface $setup
     * @param EavSetupFactory $eavSetupFactory
     */
    public function __construct(ModuleDataSetupInterface $setup, EavSetupFactory $eavSetupFactory)
    {
        $this->setup = $setup;
        $this->eavSetupFactory = $eavSetupFactory;
    }

    /**
     * @inheritDoc
     */
    public function apply()
    {
        /** @var \Magento\Eav\Setup\EavSetup $eavSetup */
        $eavSetup = $this->eavSetupFactory->create();
        $this->setup->getConnection()->startSetup();

        $eavSetup->removeAttribute(Product::ENTITY, 'product_icon');

        $eavSetup->addAttribute(
            Product::ENTITY,
            'product_icon',
            [
                'type' => 'text',
                'label' => 'Product icon',
                'input' => 'multiselect',
                'source' => ProductIcon::class,
                'backend' => ArrayBackend::class,
                'required' => false,
                'sort_order' => 89,
                'global' => Attribute::SCOPE_STORE,
                'apply_to' => '',
                'group' => 'General',
                'user_defined' => true,
                'searchable'  => false,
                'visible_on_front' => true,
                'used_in_product_listing' => true,
                'filterable' => false
            ]
        );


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
