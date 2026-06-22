<?php


namespace Fluid\Catalog\Ui\DataProvider\Product\Form\Modifier;

use Fluid\Catalog\Model\Product\ProductData;
use Magento\Catalog\Model\Locator\LocatorInterface;
use Magento\Catalog\Ui\DataProvider\Product\Form\Modifier\AbstractModifier;
use Magento\Framework\Serialize\SerializerInterface;
use Magento\Framework\Stdlib\ArrayManager;
use Magento\Ui\Component\Container;
use Magento\Ui\Component\DynamicRows;
use Magento\Ui\Component\Form\Element\ActionDelete;
use Magento\Ui\Component\Form\Element\DataType\Text;
use Magento\Ui\Component\Form\Element\Input;
use Magento\Ui\Component\Form\Field;

class LinkedProductsModifier extends AbstractModifier
{
    const FIELD_IS_DELETE = 'is_delete';
    const FIELD_SORT_ORDER_NAME = 'sort_order';
    const FIELD_NAME_SKU = 'sku';
    const FIELD_NAME_COLOR = 'product_colour';
    const FIELD_HEX_VALUE_COLOR = 'hex_value';
    const FIELD_NAME_URL = 'url';
    const ATTRIBUTE_CODE = 'linked_products';
    const CONTAINER_PREFIX = 'container_';

    /**
     * LinkedProductsModifier constructor.
     * @param LocatorInterface $locator
     * @param ArrayManager $arrayManager
     * @param SerializerInterface $serializer
     * @param ProductData $productData
     */
    public function __construct(
        protected LocatorInterface $locator,
        protected ArrayManager $arrayManager,
        protected SerializerInterface $serializer,
        protected ProductData $productData
    ) {}

    /**
     * @param array $data
     * @return array
     */
    public function modifyData(array $data)
    {
        $model = $this->locator->getProduct();
        $modelId = $model->getId();
        $skus = $model->load($modelId)->getLinkedProducts();

        if ($skus) {
            $linkedProductsData = $this->productData->getLinkedProducts($skus);
            $path = $modelId . '/' . self::DATA_SOURCE_DEFAULT . '/'. self::ATTRIBUTE_CODE;
            $data = $this->arrayManager->set($path, $data, $linkedProductsData);
        }

        return $data;
    }

    /**
     * @param array $meta
     * @return array
     */
    public function modifyMeta(array $meta)
    {
        $elementPath = $this->arrayManager->findPath(self::ATTRIBUTE_CODE, $meta, null, 'children');
        $containerPath = $this->arrayManager->findPath(
            self::CONTAINER_PREFIX . self::ATTRIBUTE_CODE,
            $meta,
            null,
            'children'
        );

        if (!$elementPath) {
            return $meta;
        }

        $meta = $this->arrayManager->merge(
            $containerPath,
            $meta,
            [
                'children' => [
                    "linked_products" => $this->getGridConfig(10)
                ],
            ]
        );

        return $meta;
    }

    /**
     * @param $sortOrder
     * @return array
     */
    protected function getGridConfig($sortOrder)
    {
        return [
            'arguments' => [
                'data' => [
                    'config' => [
                        'addButtonLabel' => __('Add linked product'),
                        'componentType' => DynamicRows::NAME,
                        'component' => 'Magento_Ui/js/dynamic-rows/dynamic-rows',
                        'additionalClasses' => 'admin__field-wide',
                        'deleteProperty' => static::FIELD_IS_DELETE,
                        'name' => '${$.dynamicData.name}',
                        'deleteValue' => '1',
                        'renderDefaultRecord' => false,
                        'sortOrder' => $sortOrder,
                    ],
                ],
            ],
            'children' => [
                'record' => [
                    'arguments' => [
                        'data' => [
                            'config' => [
                                'componentType' => Container::NAME,
                                'component' => 'Magento_Ui/js/dynamic-rows/record',
                                'positionProvider' => static::FIELD_SORT_ORDER_NAME,
                                'isTemplate' => true,
                                'is_collection' => true,
                            ],
                        ],
                    ],
                    'children' => [
                        static::FIELD_NAME_SKU => [
                            'arguments' => [
                                'data' => [
                                    'config' => [
                                        'label' => __('SKU'),
                                        'componentType' => Field::NAME,
                                        'component' => 'Magento_Catalog/js/components/custom-options-component',
                                        'formElement' => Input::NAME,
                                        'dataScope' => static::FIELD_NAME_SKU,
                                        'dataType' => Text::NAME,
                                        'sortOrder' => 1,
                                        'visible' => true,
                                        'disabled' => false
                                    ],
                                ],
                            ],
                        ],
                        static::FIELD_NAME_COLOR => [
                            'arguments' => [
                                'data' => [
                                    'config' => [
                                        'label' => __('Product Color'),
                                        'componentType' => Field::NAME,
                                        'component' => 'Magento_Catalog/js/components/custom-options-component',
                                        'formElement' => Input::NAME,
                                        'dataScope' => static::FIELD_NAME_COLOR,
                                        'dataType' => Text::NAME,
                                        'sortOrder' => 2,
                                        'visible' => true,
                                        'disabled' => true
                                    ],
                                ],
                            ],
                        ],
                        static::FIELD_HEX_VALUE_COLOR => [
                            'arguments' => [
                                'data' => [
                                    'config' => [
                                        'label' => __('Color hex value'),
                                        'componentType' => Field::NAME,
                                        'component' => 'Magento_Catalog/js/components/custom-options-component',
                                        'formElement' => Input::NAME,
                                        'dataScope' => static::FIELD_HEX_VALUE_COLOR,
                                        'dataType' => Text::NAME,
                                        'sortOrder' => 3,
                                        'visible' => true,
                                        'disabled' => true
                                    ],
                                ],
                            ],
                        ],
                        static::FIELD_NAME_URL => [
                            'arguments' => [
                                'data' => [
                                    'config' => [
                                        'label' => __('URL to product'),
                                        'componentType' => Field::NAME,
                                        'component' => 'Magento_Catalog/js/components/custom-options-component',
                                        'formElement' => Input::NAME,
                                        'dataScope' => static::FIELD_NAME_URL,
                                        'dataType' => Text::NAME,
                                        'sortOrder' => 4,
                                        'visible' => true,
                                        'disabled' => true
                                    ],
                                ],
                            ],
                        ],
                        self::FIELD_IS_DELETE => [
                            'arguments' => [
                                'data' => [
                                    'config' => [
                                        'componentType' => ActionDelete::NAME,
                                        'fit' => true,
                                        'sortOrder' => $sortOrder
                                    ],
                                ],
                            ],
                        ],
                    ]
                ]
            ]
        ];
    }
}
