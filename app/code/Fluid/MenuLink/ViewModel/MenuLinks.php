<?php
namespace Fluid\MenuLink\ViewModel;

use Fluid\MenuLink\Api\Data\MenuLinkInterface;
use Fluid\MenuLink\Model\ResourceModel\MenuLink\CollectionFactory;
use Magento\Framework\View\Element\Block\ArgumentInterface;

class MenuLinks implements ArgumentInterface
{
    /**
     * @param CollectionFactory $collectionFactory
     */
    public function __construct(protected CollectionFactory $collectionFactory)
    {
    }

    /**
     * @return MenuLinkInterface[]
     */
    public function getMenuLinks(): array
    {
        $result = [];
        $menuLinksCollection = $this->collectionFactory->create();
        $menuLinksCollection->addFieldToFilter(
            'is_active',
            ['eq' => 1]
        )->setOrder('sort_order', 'ASC');

        if ($menuLinksCollection->count()) {
            $result = $menuLinksCollection->getItems();
        }

        return $result;
    }
}
