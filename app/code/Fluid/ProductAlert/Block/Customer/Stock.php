<?php
declare(strict_types = 1);

namespace Fluid\ProductAlert\Block\Customer;

use Fluid\ProductAlert\Api\ProductAlertStockRepositoryInterface;
use Magento\Customer\Model\Session as CustomerSession;
use Magento\Framework\Api\FilterBuilder;
use Magento\Framework\Api\SearchCriteriaBuilder;
use Magento\Framework\Api\Search\FilterGroupBuilder;
use Magento\Framework\Api\SortOrder;
use Magento\Framework\Api\SortOrderBuilder;
use Magento\Framework\Serialize\Serializer\Json;
use Magento\Framework\View\Element\Template;

/**
 * Customer Product Alert Stock Block
 */
class Stock extends Template
{
    /** @var ProductAlertStockRepositoryInterface */
    protected $alertStockRepository;

    /** @var SearchCriteriaBuilder */
    protected $searchCriteriaBuilder;

    /** @var FilterBuilder */
    protected $filterBuilder;

    /** @var FilterGroupBuilder */
    protected $filterGroupBuilder;

    /** @var CustomerSession */
    protected $customerSession;

    /** @var SortOrderBuilder */
    protected $sortOrderBuilder;

    /** @var Json */
    protected $json;

    /**
     * Stock constructor.
     *
     * @param Template\Context $context
     * @param ProductAlertStockRepositoryInterface $alertStockRepository
     * @param SearchCriteriaBuilder $searchCriteriaBuilder
     * @param FilterBuilder $filterBuilder
     * @param FilterGroupBuilder $filterGroupBuilder
     * @param SortOrderBuilder $sortOrderBuilder
     * @param CustomerSession $customerSession
     * @param Json $json
     * @param array $data
     */
    public function __construct(
        Template\Context $context,
        ProductAlertStockRepositoryInterface $alertStockRepository,
        SearchCriteriaBuilder $searchCriteriaBuilder,
        FilterBuilder $filterBuilder,
        FilterGroupBuilder $filterGroupBuilder,
        SortOrderBuilder $sortOrderBuilder,
        CustomerSession $customerSession,
        Json $json,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->alertStockRepository = $alertStockRepository;
        $this->searchCriteriaBuilder = $searchCriteriaBuilder;
        $this->filterBuilder = $filterBuilder;
        $this->filterGroupBuilder = $filterGroupBuilder;
        $this->customerSession = $customerSession;
        $this->sortOrderBuilder = $sortOrderBuilder;
        $this->json = $json;
    }

    /**
     * Get Items
     *
     * @return array
     */
    public function getItems(): array
    {
        $searchCriteria = $this->searchCriteriaBuilder->create();
        $searchCriteria->setSortOrders([
            $this->sortOrderBuilder
                ->setField('add_date')
                ->setDirection(SortOrder::SORT_DESC)
                ->create(),
        ]);

        $customerFilter = $this->filterBuilder
            ->setField('customer_id')
            ->setValue($this->customerSession->getCustomerId())
            ->setConditionType('eq')
            ->create();

        $searchCriteria->setFilterGroups([$this->filterGroupBuilder->addFilter($customerFilter)->create()]);

        return $this->alertStockRepository->getList($searchCriteria)->getItems();
    }

    /**
     * Get Product Unsubscribe URL
     *
     * @param int $productId
     *
     * @return string
     */
    public function getProductUnsubscribeUrl(int $productId): string
    {
        return $this->getUrl('productalert/unsubscribe/stock', ['product' => $productId]);
    }

    /**
     * Get Unsubscribe Action JSON Options
     *
     * @param int $productId
     *
     * @return string
     */
    public function getUnsubscribeActionJsonOptions(int $productId): string
    {
        return $this->json->serialize([
            'action' => $this->getProductUnsubscribeUrl($productId),
            'data'   => [
                'confirmation'        => true,
                'confirmationMessage' => __('Do you really want to unsubscribe from this product?'),
            ],
        ]);
    }
}
