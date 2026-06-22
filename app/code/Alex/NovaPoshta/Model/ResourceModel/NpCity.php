<?php

namespace Alex\NovaPoshta\Model\ResourceModel;

class NpCity extends \Magento\Framework\Model\ResourceModel\Db\AbstractDb
{
    public const TABLE_NAME = 'np_city';
    public const COLUMN_ENTITY_ID = 'entity_id';
    public const COLUMN_CITY_ID = 'city_id';
    public const COLUMN_REF = 'ref';
    public const COLUMN_AREA = 'area';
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
        int $cityId,
        string $ref,
        string $region,
        string $description,
        string $descriptionRu
    ): void
    {
        $this->getConnection()->insertOnDuplicate(
            $this->getMainTable(),
            [
                static::COLUMN_CITY_ID => $cityId,
                static::COLUMN_REF => $ref,
                static::COLUMN_AREA => $region,
                static::COLUMN_DESCRIPTION => $description,
                static::COLUMN_DESCRIPTION_RU => $descriptionRu,
                static::COLUMN_UPDATE_AT => $this->dateTime->formatDate(true),
            ]
        );
    }

    public function isTableEmpty(): bool
    {
        $select = $this->getConnection()->select()->from(
            $this->getMainTable(),
            'COUNT(*)'
        );

        return empty($this->getConnection()->fetchOne($select)) ? true : false;
    }

    public function getCitiesByRegionRef($regionRef, $lang = 'ru')
    {
        $columns = [
            'Ref' => self::COLUMN_REF,
            'Description' => ($lang === 'ru') ? self::COLUMN_DESCRIPTION_RU : self::COLUMN_DESCRIPTION
        ];

        $select = $this->getConnection()->select()->from(
            $this->getMainTable(),
            $columns
        )->where(self::COLUMN_AREA . '= ?', $regionRef);

        return $this->getConnection()->fetchPairs($select);
    }

    public function clear()
    {
        $this->getConnection()->truncateTable($this->getMainTable());
    }
}
