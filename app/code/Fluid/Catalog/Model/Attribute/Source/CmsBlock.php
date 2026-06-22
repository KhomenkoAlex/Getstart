<?php
namespace Fluid\Catalog\Model\Attribute\Source;

use Magento\Cms\Model\Block;
use Magento\Eav\Model\Entity\Attribute\Source\AbstractSource;
use Magento\Cms\Model\ResourceModel\Block\CollectionFactory;

class CmsBlock extends AbstractSource
{
    /**
     * @var CollectionFactory
     */
    protected CollectionFactory $cmsBlockCollectionFactory;

    /**
     * @param CollectionFactory $cmsBlockCollectionFactory
     */
    public function __construct(CollectionFactory $cmsBlockCollectionFactory)
    {
        $this->cmsBlockCollectionFactory = $cmsBlockCollectionFactory;
    }

    /**
     * @return array
     */
    public function getAllOptions(): array
    {
        if (empty($this->_options)) {
            /** @var Block $cmsBlock */
            foreach ($this->getCmsBlocks() as $cmsBlock) {
                $this->_options[] = ['label' => $cmsBlock->getTitle(), 'value' => $cmsBlock->getBlockId()];
            }
        }

        return $this->_options;
    }

    /**
     * @return array
     */
    protected function getCmsBlocks(): array
    {
        return $this->cmsBlockCollectionFactory->create()->addFieldToSelect(['title', 'block_id'])->getItems();
    }
}
