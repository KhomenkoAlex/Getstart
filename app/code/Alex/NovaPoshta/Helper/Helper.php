<?php

namespace Alex\NovaPoshta\Helper;

use Magento\Framework\App\Helper\Context;

class Helper extends \Magento\Framework\App\Helper\AbstractHelper
{
    public function __construct(
        Context $context,
        \Magento\Framework\Locale\Resolver $locale
    ) {
        $this->locale = $locale;
        parent::__construct($context);
    }

    public function getCurrentLangCode(): string
    {
        $haystack = $this->locale->getLocale();
        $lang = strstr($haystack, '_', true);

        return $lang;
    }

    public function getDescriptionKey(): string
    {
        $lang = $this->getCurrentLangCode();
        $descriptionKey = ($lang == 'ru') ? 'DescriptionRu' : 'Description';

        return $descriptionKey;
    }
}
