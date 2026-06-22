<?php

namespace Fluid\ConfigurableProduct\Plugin\Model;

class Product
{
    /**
     * @param \Magento\Catalog\Model\Product $subject
     * @return void
     */
    public function beforeGetMediaGalleryImages(\Magento\Catalog\Model\Product $subject)
    {
        if($subject->hasData('media_gallery_images')){
            $images = $subject->getData('media_gallery_images');
            if(!is_object($images)){
                $subject->unsetData('media_gallery_images');
            }
        }
    }
}
