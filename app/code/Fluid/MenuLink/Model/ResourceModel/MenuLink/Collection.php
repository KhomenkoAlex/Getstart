<?php
namespace Fluid\MenuLink\Model\ResourceModel\MenuLink;

use Fluid\MenuLink\Model\MenuLink;
use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{
    /**
     * @var string
     */
    protected $_idFieldName = 'link_id';

    /**
     * @var string
     */
    protected $_eventPrefix = 'fluid_menu_link_collection';

    /**
     * @var string
     */
    protected $_eventObject = 'menu_link_collection';

    /**
     * @return void
     */
    protected function _construct(): void
    {
        $this->_init('Fluid\MenuLink\Model\MenuLink', 'Fluid\MenuLink\Model\ResourceModel\MenuLink');
    }
}
