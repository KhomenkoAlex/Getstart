<?php
namespace Fluid\MenuLink\Model;

use Fluid\MenuLink\Api\Data\MenuLinkInterface;
use Fluid\MenuLink\Model\ResourceModel\MenuLink as MenuLinkResource;
use Magento\Framework\DataObject\IdentityInterface;
use Magento\Framework\Model\AbstractModel;
use Magento\Framework\Serialize\Serializer\Json;
use Magento\Framework\Model\Context;
use Magento\Framework\Registry;
use Magento\Framework\Model\ResourceModel\AbstractResource;
use Magento\Framework\Data\Collection\AbstractDb;
class MenuLink extends AbstractModel implements MenuLinkInterface, IdentityInterface
{
    const CACHE_TAG = 'fluid_menu_link';

    /**
     * @var string
     */
    protected $_cacheTag = 'fluid_menu_link';

    /**
     * @var string
     */
    protected $_eventPrefix = 'fluid_menu_link';

    /**
     * @return void
     */
    protected function _construct(): void
    {
        $this->_init(MenuLinkResource::class);
    }

    /**
     * @param Context               $context
     * @param Registry              $registry
     * @param Json                  $jsonSerializer
     * @param AbstractResource|null $resource
     * @param AbstractDb|null       $resourceCollection
     * @param array                 $data
     */
    public function __construct(
        Context           $context,
        Registry          $registry,
        protected Json    $jsonSerializer,
        AbstractResource  $resource = null,
        AbstractDb        $resourceCollection = null,
        array             $data = []
    ) {
        parent::__construct($context, $registry, $resource, $resourceCollection, $data);
    }

    /**
     * @return string[]
     */
    public function getIdentities(): array
    {
        return [self::CACHE_TAG . '_' . $this->getId()];
    }

    /**
     * @inheritDoc
     */
    public function setLinkId(?int $linkId): MenuLinkInterface
    {
        $this->setData(self::LINK_ID_FIELD_NAME, $linkId);

        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getLinkId(): ?int
    {
        return $this->getData(self::LINK_ID_FIELD_NAME);
    }

    /**
     * @inheritDoc
     */
    public function setIsActive(bool $isActive): MenuLinkInterface
    {
        $this->setData(self::IS_ACTIVE_FIELD_NAME, $isActive);

        return $this;
    }

    /**
     * @inheritDoc
     */
    public function isActive(): bool
    {
        return $this->getData(self::IS_ACTIVE_FIELD_NAME) ?? false;
    }

    /**
     * @inheritDoc
     */
    public function setTitle(string $linkTitle): MenuLinkInterface
    {
        $this->setData(self::LINK_TITLE_FIELD_NAME, $linkTitle);

        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getTitle(): string
    {
        return $this->getData(self::LINK_TITLE_FIELD_NAME) ?? '';
    }

    /**
     * @inheritDoc
     */
    public function setUrl(string $linkUrl): MenuLinkInterface
    {
        $this->setData(self::LINK_URL_FIELD_NAME, $linkUrl);

        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getUrl(): string
    {
        return $this->getData(self::LINK_URL_FIELD_NAME) ?? '';
    }

    /**
     * @inheritDoc
     */
    public function setSortOrder(int $sortOrder): MenuLinkInterface
    {
        $this->setData(self::LINK_SORT_ORDER_FIELD_NAME, $sortOrder);

        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getSortOrder(): int
    {
        return $this->getData(self::LINK_SORT_ORDER_FIELD_NAME) ?? 0;
    }

    /**
     * @inheritDoc
     */
    public function setUrlInfo(array $urlInfo): MenuLinkInterface
    {
        $this->setData(self::URL_INFO_FIELD_NAME, $urlInfo);

        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getUrlInfo(): array
    {
        return $this->jsonSerializer->unserialize($this->getData(self::URL_INFO_FIELD_NAME) ?? '');
    }
}
