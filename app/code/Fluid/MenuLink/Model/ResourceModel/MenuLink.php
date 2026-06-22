<?php
namespace Fluid\MenuLink\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;
class MenuLink extends AbstractDb
{
    const MAIN_TABLE_NAME = 'fluid_menu_link';

    /**
     * @return void
     */
    protected function _construct(): void
    {
        $this->_init(self::MAIN_TABLE_NAME, 'link_id');
    }
}
