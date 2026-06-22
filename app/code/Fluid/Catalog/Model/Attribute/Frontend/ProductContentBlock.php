<?php
namespace Fluid\Catalog\Model\Attribute\Frontend;

use Magento\Cms\Model\BlockRepository;
use Magento\Cms\Model\Template\FilterProvider;
use Magento\Eav\Model\Entity\Attribute\Frontend\AbstractFrontend;
use Magento\Eav\Model\Entity\Attribute\Source\BooleanFactory;
use Magento\Framework\App\CacheInterface;
use Magento\Framework\DataObject;
use Magento\Framework\Serialize\Serializer\Json as Serializer;
use Magento\Store\Model\StoreManagerInterface;
use Psr\Log\LoggerInterface;

class ProductContentBlock extends AbstractFrontend
{
    /**
     * @param BooleanFactory $attrBooleanFactory
     * @param BlockRepository $cmsBlockRepository
     * @param StoreManagerInterface $storeManager
     * @param FilterProvider $filterProvider
     * @param LoggerInterface $logger
     * @param CacheInterface|null $cache
     * @param $storeResolver
     * @param array|null $cacheTags
     * @param Serializer|null $serializer
     */
    public function __construct(
        BooleanFactory $attrBooleanFactory,
        protected BlockRepository $cmsBlockRepository,
        protected StoreManagerInterface $storeManager,
        protected FilterProvider $filterProvider,
        protected LoggerInterface $logger,
        CacheInterface $cache = null,
        $storeResolver = null,
        array $cacheTags = null,
        Serializer $serializer = null
    ) {
        parent::__construct($attrBooleanFactory, $cache, $storeResolver, $cacheTags, $storeManager, $serializer);
    }

    /**
     * @param DataObject $object
     *
     * @return string
     */
    public function getValue(DataObject $object): string
    {
        $attributeCode = $this->getAttribute()->getAttributeCode();
        $blockId = $object->getData($attributeCode);
        $html = '';

        if ($blockId) {
            try {
                $storeId = $this->storeManager->getStore()->getId();
                $block = $this->cmsBlockRepository->getById($blockId);

                if ($block->isActive()) {
                    $html = $this->filterProvider->getBlockFilter()->setStoreId($storeId)->filter($block->getContent());
                }
            } catch (\Exception $exception) {
                $this->logger->error($exception->getMessage());
            }
        }

        return $html;
    }
}
