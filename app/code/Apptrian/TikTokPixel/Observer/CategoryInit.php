<?php
/**
 * @category  Apptrian
 * @package   Apptrian_TikTokPixel
 * @author    Apptrian
 * @copyright Copyright (c) Apptrian (http://www.apptrian.com)
 * @license   http://www.apptrian.com/license Proprietary Software License EULA
 */
 
namespace Apptrian\TikTokPixel\Observer;

class CategoryInit implements \Magento\Framework\Event\ObserverInterface
{
    /**
     * @var \Apptrian\TikTokPixel\Service\CurrentCategory
     */
    public $currentCategory;
    
    /**
     * Constructor.
     *
     * @param \Apptrian\TikTokPixel\Service\CurrentCategory $currentCategory
     */
    public function __construct(
        \Apptrian\TikTokPixel\Service\CurrentCategory $currentCategory
    ) {
        $this->currentCategory = $currentCategory;
    }
    
    /**
     * Execute method.
     *
     * @param \Magento\Framework\Event\Observer $observer
     * @return \Apptrian\TikTokPixel\Observer\CustomerInit
     */
    public function execute(\Magento\Framework\Event\Observer $observer)
    {
        $category   = $observer->getEvent()->getCategory();
        $categoryId = 0;
        
        if ($category) {
            $categoryId = $category->getId();
            
            $this->currentCategory->setCategoryId($categoryId);
            $this->currentCategory->setCategory($category);
        }
        
        return $this;
    }
}
