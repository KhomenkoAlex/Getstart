<?php declare(strict_types=1);
/**
 * Copyright © 2022 Amazon. All rights reserved.
 */
namespace Amazonfulfillment\AmazonMCF\Logger;

use Monolog\Logger;

class Handler extends \Magento\Framework\Logger\Handler\Base
{
   /**
    * Logging level
    * @var int
    */
    protected $loggerType = Logger::NOTICE;

   /**
    * File name for Queue log
    * @var string
    */
    protected $fileName = '/var/log/amazonfulfillment_queue.log';
}
