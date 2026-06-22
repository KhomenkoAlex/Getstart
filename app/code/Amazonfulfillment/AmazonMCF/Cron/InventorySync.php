<?php declare(strict_types=1);
/**
 * Copyright © 2022 Amazon. All rights reserved.
 */
namespace Amazonfulfillment\AmazonMCF\Cron;

use Amazonfulfillment\AmazonMCF\Model\ConfigManager;

class InventorySync
{
    /**
     * @var ConfigManager
     */
    private $configManager;

    /**
     * @param ConfigManager $configManager
     */
    public function __construct(
        ConfigManager $configManager
    ) {
        $this->configManager = $configManager;
    }

    /**
     * AutoInventorySync
     */
    public function execute()
    {
        $this->configManager->autoInventorySync();
    }
}
