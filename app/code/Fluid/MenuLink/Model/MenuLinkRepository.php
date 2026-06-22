<?php
namespace Fluid\MenuLink\Model;

use Fluid\MenuLink\Api\Data\MenuLinkInterface;
use Fluid\MenuLink\Api\Data\MenuLinkInterfaceFactory;
use Fluid\MenuLink\Api\MenuLinkRepositoryInterface;
use Fluid\MenuLink\Model\ResourceModel\MenuLink as MenuLinkResource;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Serialize\Serializer\Json;

class MenuLinkRepository implements MenuLinkRepositoryInterface
{
    /**
     * @param MenuLinkInterfaceFactory $menuLinkFactory
     * @param MenuLinkResource         $menuLinkResource
     * @param Json                     $jsonSerializer
     */
    public function __construct(
        protected MenuLinkInterfaceFactory $menuLinkFactory,
        protected MenuLinkResource         $menuLinkResource,
        protected Json                     $jsonSerializer
    ) {
    }

    /**
     * @inheritDoc
     */
    public function getById(int $menuLinkId): MenuLinkInterface
    {
        $menuLink = $this->menuLinkFactory->create();
        $this->menuLinkResource->load($menuLink, $menuLinkId);

        if (!$menuLink->getId()) {
            throw new NoSuchEntityException(__("Menu link with ID %1 does not exist.", $menuLinkId));
        }

        return $menuLink;
    }

    /**
     * @inheritDoc
     */
    public function save(MenuLinkInterface $menuLink): MenuLinkInterface
    {
        foreach ($menuLink->getData() as $key => $value) {
            if (is_array($value)) {
                $menuLink->setData($key, $this->jsonSerializer->serialize($value));
            }
        }

        $this->menuLinkResource->save($menuLink);

        return $menuLink;
    }

    /**
     * @inheritDoc
     */
    public function delete(MenuLinkInterface $menuLink): void
    {
        $this->menuLinkResource->delete($menuLink);
    }
}
