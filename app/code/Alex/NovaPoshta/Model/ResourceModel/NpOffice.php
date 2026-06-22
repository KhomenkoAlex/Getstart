<?php

namespace Alex\NovaPoshta\Model\ResourceModel;

class NpOffice extends \Magento\Framework\Model\ResourceModel\Db\AbstractDb
{

    public const TABLE_NAME = 'np_office';
    public const COLUMN_ENTITY_ID = 'entity_id';
    public const COLUMN_REF = 'ref';
    public const COLUMN_CITY_REF = 'city_ref';
    public const COLUMN_DESCRIPTION = 'description';
    public const COLUMN_DESCRIPTION_RU = 'description_ru';
    public const COLUMN_UPDATE_AT = 'updated_at';

    public function __construct(
        \Magento\Framework\Model\ResourceModel\Db\Context $context,
        \Magento\Framework\Stdlib\DateTime $dateTime,
                                                          $connectionName = null

    ) {
        $this->dateTime = $dateTime;
        parent::__construct($context, $connectionName);
    }

    protected function _construct()
    {
        $this->_init(static::TABLE_NAME, static::COLUMN_ENTITY_ID);
    }

    public function set(
        string $ref,
        int $cityRef,
        string $region,
        string $description,
        string $descriptionRu
    ): void
    {
        $this->getConnection()->insertOnDuplicate(
            $this->getMainTable(),
            [
                static::COLUMN_REF => $ref,
                static::COLUMN_CITY_REF => $cityRef,
                static::COLUMN_DESCRIPTION => $description,
                static::COLUMN_DESCRIPTION_RU => $descriptionRu,
                static::COLUMN_UPDATE_AT => $this->dateTime->formatDate(true),
            ]
        );
    }

    public function setByCity(array $offices)
    {
        $this->getConnection()->insertMultiple($this->getMainTable(), $offices);
    }

    public function isTableEmpty(): bool
    {
        $select = $this->getConnection()->select()->from(
            $this->getMainTable(),
            'COUNT(*)'
        );

        return empty($this->getConnection()->fetchOne($select)) ? true : false;
    }

    public function clear()
    {
        $this->getConnection()->truncateTable($this->getMainTable());
    }

    public function clearByCityRef(string $cityRef)
    {
        $this->getConnection()->delete(
            $this->getMainTable(),
            [self::COLUMN_CITY_REF . ' = ?' => $cityRef]
        );
    }

    public function getOfficesByCityRef($cityRef, $lang = 'ru')
    {
        $columns = [
            'Ref' => self::COLUMN_REF,
            'Description' => self::COLUMN_DESCRIPTION,
            'DescriptionRu' => self::COLUMN_DESCRIPTION_RU
        ];

        $select = $this->getConnection()->select()->from(
            $this->getMainTable(),
            $columns
        )->where(self::COLUMN_CITY_REF . '= ?', $cityRef);

        $result = $this->getConnection()->fetchAssoc($select);

        return $result;
    }
}
