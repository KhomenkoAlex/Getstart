<?php
namespace Fluid\MenuLink\Api;

use Fluid\MenuLink\Api\Data\MenuLinkInterface;
use Magento\Framework\Exception\AlreadyExistsException;
use Magento\Framework\Exception\NoSuchEntityException;

interface MenuLinkRepositoryInterface
{
    /**
     * @param int $menuLinkId
     *
     * @return MenuLinkInterface
     * @throws NoSuchEntityException
     */
    public function getById(int $menuLinkId): MenuLinkInterface;

    /**
     * @param MenuLinkInterface $menuLink
     *
     * @return MenuLinkInterface
     * @throws AlreadyExistsException
     */
    public function save(MenuLinkInterface $menuLink): MenuLinkInterface;

    /**
     * @param MenuLinkInterface $menuLink
     *
     * @return void
     * @throws \Exception
     */
    public function delete(MenuLinkInterface $menuLink): void;
}
