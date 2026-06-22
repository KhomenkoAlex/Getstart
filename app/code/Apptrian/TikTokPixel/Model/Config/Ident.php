<?php
/**
 * @category  Apptrian
 * @package   Apptrian_TikTokPixel
 * @author    Apptrian
 * @copyright Copyright (c) Apptrian (http://www.apptrian.com)
 * @license   http://www.apptrian.com/license Proprietary Software License EULA
 */
 
namespace Apptrian\TikTokPixel\Model\Config;

use Magento\Framework\Option\ArrayInterface;

class Ident implements ArrayInterface
{
    /**
     * Options getter
     *
     * @return array
     */
    public function toOptionArray()
    {
        return [
            ['value' => '1', 'label' => __('Product SKU as (id)')],
            ['value' => '3', 'label' => __('Product SKU as (id) and Parent SKU as (item_group_id)')]
        ];
    }
}
