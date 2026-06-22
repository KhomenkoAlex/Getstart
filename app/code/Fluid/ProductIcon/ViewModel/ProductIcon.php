<?php declare(strict_types=1);

namespace Fluid\ProductIcon\ViewModel;

use Fluid\ProductIcon\Api\Data\ProductIconInterface;
use Fluid\ProductIcon\Api\ProductIconRepositoryInterface;
use Fluid\ProductIcon\Helper\ProductIconHelper;
use Magento\Framework\Api\SearchCriteriaBuilder;
use Magento\Framework\View\Element\Block\ArgumentInterface;
use Fluid\ProductIcon\Model\ProductIconRepository;
use Magento\Catalog\Model\ResourceModel\Product as ProductResource;

class ProductIcon implements ArgumentInterface
{
    /**
     * @var ProductIconRepositoryInterface
     */
    protected ProductIconRepositoryInterface $productIconRepository;

    /**
     * @var SearchCriteriaBuilder
     */
    protected SearchCriteriaBuilder $searchCriteriaBuilder;

    /**
     * @var ProductResource
     */
    protected ProductResource $productResource;

    /**
     * @var ProductIconHelper
     */
    protected ProductIconHelper $productIconHelper;

    /**
     * @param ProductResource $productResource
     * @param ProductIconRepository $productIconRepository
     */
    public function __construct(
        ProductResource $productResource,
        SearchCriteriaBuilder $searchCriteriaBuilder,
        ProductIconHelper $productIconHelper,
        ProductIconRepository $productIconRepository
    ) {
        $this->productResource = $productResource;
        $this->searchCriteriaBuilder = $searchCriteriaBuilder;
        $this->productIconRepository = $productIconRepository;
        $this->productIconHelper = $productIconHelper;
    }

    public function getProductIcons($product, $attributeCode)
    {
        $attribute = $product->getData($attributeCode);
        $attributeValues = $attribute ? explode(',', $attribute) : [];
        $searchCriteria = $this->searchCriteriaBuilder->addFilter(
            'id',
            $attributeValues,
            'in'
        )->create();
        $productIcons = $this->productIconRepository->getList($searchCriteria)->getItems();
        $data = [];

        foreach ($productIcons as $productIcon) {
            $position = $productIcon->getPosition();
            $item = [
                ProductIconInterface::IMAGE => $productIcon->getImage() ?
                    $this->productIconHelper->getMediaUrl() . $productIcon->getImage() : '',
                ProductIconInterface::TEXT => $productIcon->getText(),
            ];

            if (!isset($data[$position])) {
                $data[$position] = [];
            }

            $data[$position][] = $item;
        }

        return $data;
    }

}
