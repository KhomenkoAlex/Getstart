<?php
declare(strict_types=1);

namespace Fluid\Catalog\Setup\Patch\Data;

use Fluid\Catalog\Model\Attribute\Frontend\ProductContentBlock;
use Fluid\Catalog\Model\Attribute\Source\CmsBlock;
use Magento\Catalog\Setup\CategorySetup;
use Magento\Catalog\Setup\CategorySetupFactory;
use Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;

class CreateProductSocialImageBlockAttribute implements DataPatchInterface
{
    /**
     * @var ModuleDataSetupInterface
     */
    protected ModuleDataSetupInterface $moduleDataSetup;

    /**
     * @var CategorySetupFactory
     */
    protected CategorySetupFactory $categorySetupFactory;

    /**
     * @param ModuleDataSetupInterface $moduleDataSetup
     * @param CategorySetupFactory $categorySetupFactory
     */
    public function __construct(
        ModuleDataSetupInterface $moduleDataSetup,
        CategorySetupFactory $categorySetupFactory
    ) {
        $this->moduleDataSetup = $moduleDataSetup;
        $this->categorySetupFactory = $categorySetupFactory;
    }

    /**
     * @inheritdoc
     */
    public function apply()
    {
        /** @var CategorySetup $categorySetup */
        $categorySetup = $this->categorySetupFactory->create(['setup' => $this->moduleDataSetup]);
        $entityTypeId = $categorySetup->getEntityTypeId(\Magento\Catalog\Model\Product::ENTITY);

        $categorySetup->addAttribute(
            $entityTypeId,
            'social_image_section',
            [
                'group' => 'General',
                'type' => 'int',
                'label' => 'Social Image Section',
                'input' => 'select',
                'global' => ScopedAttributeInterface::SCOPE_WEBSITE,
                'source' => CmsBlock::class,
                'frontend' => ProductContentBlock::class,
                'required' => false,
                'visible_on_front' => false,
                'unique' => false,
                'used_in_product_listing' => false,
                'user_defined' => true,
                'is_html_allowed_on_front' => true
            ]
        );

        return $this;
    }

    /**
     * @inheritdoc
     */
    public static function getDependencies()
    {
        return [];
    }

    /**
     * @inheritdoc
     */
    public function getAliases()
    {
        return [];
    }
}
