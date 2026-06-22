<?php
namespace Fluid\MenuLink\Api\Data;

interface MenuLinkInterface
{
    /**
     * Fields name.
     */
    const LINK_ID_FIELD_NAME = 'link_id';
    const IS_ACTIVE_FIELD_NAME = 'is_active';
    const LINK_TITLE_FIELD_NAME = 'title';
    const LINK_URL_FIELD_NAME = 'url';
    const LINK_SORT_ORDER_FIELD_NAME = 'sort_order';
    const URL_INFO_FIELD_NAME = 'url_info';

    /**
     * @param int|null $linkId
     *
     * @return MenuLinkInterface
     */
    public function setLinkId(?int $linkId): MenuLinkInterface;

    /**
     * @return int|null
     */
    public function getLinkId(): ?int;

    /**
     * @param bool $isActive
     *
     * @return MenuLinkInterface
     */
    public function setIsActive(bool $isActive): MenuLinkInterface;

    /**
     * @return bool
     */
    public function isActive(): bool;

    /**
     * @param string $linkTitle
     *
     * @return MenuLinkInterface
     */
    public function setTitle(string $linkTitle): MenuLinkInterface;

    /**
     * @return string
     */
    public function getTitle(): string;

    /**
     * @param string $linkUrl
     *
     * @return MenuLinkInterface
     */
    public function setUrl(string $linkUrl): MenuLinkInterface;

    /**
     * @return string
     */
    public function getUrl(): string;

    /**
     * @param int $sortOrder
     *
     * @return MenuLinkInterface
     */
    public function setSortOrder(int $sortOrder): MenuLinkInterface;

    /**
     * @return int
     */
    public function getSortOrder(): int;

    /**
     * @param array $urlInfo
     *
     * @return MenuLinkInterface
     */
    public function setUrlInfo(array $urlInfo): MenuLinkInterface;

    /**
     * @return array
     */
    public function getUrlInfo(): array;
}
