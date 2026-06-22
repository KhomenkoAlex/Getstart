<?php

namespace Fluid\LinkedCoverProduct\Console\Command;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Magento\Catalog\Model\Product\Attribute\Repository as ProductAttributeRepository;
use Magento\Framework\App\ResourceConnection;

class FillAttributeByValues extends Command
{
    const COMMAND_NAME = 'fluid:attr:fill';
    const COMMAND_LABEL = 'Fill attribute linked Product by values of Linked Cover';

    const CATALOG_PRODUCT_ENTITY_INT = 'catalog_product_entity_int';

    const CATALOG_PRODUCT_ENTITY_TEXT = 'catalog_product_entity_text';

    const EAV_ATTRIBUTE_OPTION_VALUE = 'eav_attribute_option_value';

    const LINKED_COVER_CODE = 'linked_cover';

    const LINKED_PRODUCT = 'linked_product_1';

    public function __construct(
        ProductAttributeRepository $productAttributeRepository,
        ResourceConnection $resourceConnection,
        ?string $name = null
    ) {
        $this->productAttributeRepository = $productAttributeRepository;
        $this->resourceConnection = $resourceConnection;
        parent::__construct($name);
    }

    /**
     * Configure the parameters.
     */
    protected function configure()
    {
        $this->setName(self::COMMAND_NAME);
        $this->setDescription(self::COMMAND_LABEL);
    }

    /**
     * @param InputInterface $input
     * @param OutputInterface $output
     * @return int|void
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    protected function execute(InputInterface $input, OutputInterface $output)
    {
        $output->writeln('<info>START</info>');

        $connection = $this->resourceConnection->getConnection();
        $catalogProductEntityInt = $connection->getTableName(self::CATALOG_PRODUCT_ENTITY_INT);
        $catalogProductEntityText = $this->resourceConnection->getTableName(self::CATALOG_PRODUCT_ENTITY_TEXT);
        $attribute = $this->productAttributeRepository->get(self::LINKED_COVER_CODE);
        $attributeId = $attribute->getAttributeId();
        $attributeValues = $connection->fetchAll("SELECT * FROM $catalogProductEntityInt where `attribute_id` = $attributeId");

        if (!empty($attributeValues)) {

            $attributeLinkedProductSku = $this->productAttributeRepository->get(self::LINKED_PRODUCT);
            $attributeLinkedProductSkuId = $attributeLinkedProductSku->getAttributeId();

            foreach ($attributeValues as $row) {
                $eavAttributeOptionValue = $connection->getTableName(self::EAV_ATTRIBUTE_OPTION_VALUE);

                $sqlSku = "SELECT `value` FROM $eavAttributeOptionValue where `option_id` = ? and store_id = ?";
                $skuValue = $connection->fetchOne($sqlSku, [$row['value'], $row['store_id']]);

                if ($skuValue) {
                    $sql = 'INSERT INTO ' . $catalogProductEntityText . ' (`value_id`, `attribute_id`, `store_id`, `value`, `row_id`) VALUES (?,?,?,?,?)';
                    try {
                        $connection->query($sql,
                            [null, $attributeLinkedProductSkuId, $row['store_id'], $skuValue, $row['row_id']]);
                        $this->entityIdsInserted[] = $row['row_id'];
                    } catch (\Exception $e) {
                        echo '<pre>';
                        print_r($e->getMessage());
                    }
                }
            }
            print_r($this->entityIdsInserted);
        }

        $output->writeln('<info>END</info>');
    }
}
