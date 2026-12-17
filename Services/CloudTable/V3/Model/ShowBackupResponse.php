<?php

namespace HuaweiCloud\SDK\CloudTable\V3\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class ShowBackupResponse implements ModelInterface, ArrayAccess
{
    use SdkResponse;
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'ShowBackupResponse';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * backupId  **参数解释**：备份ID，取自查询备份列表接口返回的 backup_list[].backup_id。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    * backupName  **参数解释**：备份名称。 **约束限制**：不涉及。 **取值范围**：长度 1-128 个字符。 **默认取值**：不涉及。
    * description  **参数解释**：备份描述。 **约束限制**：不涉及。 **取值范围**：长度 0-255 个字符。 **默认取值**：不涉及。
    * backupStatus  **参数解释**：备份状态。 **约束限制**：不涉及。 **取值范围**：BACKUPING（备份中）、AVAILABLE（已就绪）、UNAVAILABLE（不可用）。 **默认取值**：创建备份时写入 BACKUPING。
    * backupSize  **参数解释**：备份占用大小，单位字节。 **约束限制**：不涉及。 **取值范围**：大于等于 0 的整数，由各备份对象大小累加得出。 **默认取值**：不涉及，非 AVAILABLE 状态不返回。
    * createTime  **参数解释**：备份创建时间。 **约束限制**：不涉及。 **取值范围**：符合 date-time 格式的 UTC 时间。 **默认取值**：不涉及。
    * endTime  **参数解释**：备份完成时间。 **约束限制**：不涉及。 **取值范围**：符合 date-time 格式的 UTC 时间。 **默认取值**：不涉及，备份未完成时不返回该字段。
    * backupSource  **参数解释**：备份来源。 **约束限制**：不涉及。 **取值范围**：AUTO、MANUAL。 **默认取值**：不涉及。
    * taskId  **参数解释**：关联的备份任务ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    * databaseObjects  **参数解释**：备份包含的数据库对象列表。 **约束限制**：不涉及。 **取值范围**：数组元素个数 0-2000。 **默认取值**：不涉及。
    * xRequestId  xRequestId
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'backupId' => 'string',
            'backupName' => 'string',
            'description' => 'string',
            'backupStatus' => 'string',
            'backupSize' => 'int',
            'createTime' => 'string',
            'endTime' => 'string',
            'backupSource' => 'string',
            'taskId' => 'string',
            'databaseObjects' => '\HuaweiCloud\SDK\CloudTable\V3\Model\BackupDatabaseObject[]',
            'xRequestId' => 'string'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * backupId  **参数解释**：备份ID，取自查询备份列表接口返回的 backup_list[].backup_id。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    * backupName  **参数解释**：备份名称。 **约束限制**：不涉及。 **取值范围**：长度 1-128 个字符。 **默认取值**：不涉及。
    * description  **参数解释**：备份描述。 **约束限制**：不涉及。 **取值范围**：长度 0-255 个字符。 **默认取值**：不涉及。
    * backupStatus  **参数解释**：备份状态。 **约束限制**：不涉及。 **取值范围**：BACKUPING（备份中）、AVAILABLE（已就绪）、UNAVAILABLE（不可用）。 **默认取值**：创建备份时写入 BACKUPING。
    * backupSize  **参数解释**：备份占用大小，单位字节。 **约束限制**：不涉及。 **取值范围**：大于等于 0 的整数，由各备份对象大小累加得出。 **默认取值**：不涉及，非 AVAILABLE 状态不返回。
    * createTime  **参数解释**：备份创建时间。 **约束限制**：不涉及。 **取值范围**：符合 date-time 格式的 UTC 时间。 **默认取值**：不涉及。
    * endTime  **参数解释**：备份完成时间。 **约束限制**：不涉及。 **取值范围**：符合 date-time 格式的 UTC 时间。 **默认取值**：不涉及，备份未完成时不返回该字段。
    * backupSource  **参数解释**：备份来源。 **约束限制**：不涉及。 **取值范围**：AUTO、MANUAL。 **默认取值**：不涉及。
    * taskId  **参数解释**：关联的备份任务ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    * databaseObjects  **参数解释**：备份包含的数据库对象列表。 **约束限制**：不涉及。 **取值范围**：数组元素个数 0-2000。 **默认取值**：不涉及。
    * xRequestId  xRequestId
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'backupId' => null,
        'backupName' => null,
        'description' => null,
        'backupStatus' => null,
        'backupSize' => 'int64',
        'createTime' => null,
        'endTime' => null,
        'backupSource' => null,
        'taskId' => null,
        'databaseObjects' => null,
        'xRequestId' => null
    ];

    /**
    * Array of property to type mappings. Used for (de)serialization
    *
    * @return array
    */
    public static function openAPITypes()
    {
        return self::$openAPITypes;
    }

    /**
    * Array of property to format mappings. Used for (de)serialization
    *
    * @return array
    */
    public static function openAPIFormats()
    {
        return self::$openAPIFormats;
    }

    /**
    * Array of attributes where the key is the local name,
    * and the value is the original name
    * backupId  **参数解释**：备份ID，取自查询备份列表接口返回的 backup_list[].backup_id。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    * backupName  **参数解释**：备份名称。 **约束限制**：不涉及。 **取值范围**：长度 1-128 个字符。 **默认取值**：不涉及。
    * description  **参数解释**：备份描述。 **约束限制**：不涉及。 **取值范围**：长度 0-255 个字符。 **默认取值**：不涉及。
    * backupStatus  **参数解释**：备份状态。 **约束限制**：不涉及。 **取值范围**：BACKUPING（备份中）、AVAILABLE（已就绪）、UNAVAILABLE（不可用）。 **默认取值**：创建备份时写入 BACKUPING。
    * backupSize  **参数解释**：备份占用大小，单位字节。 **约束限制**：不涉及。 **取值范围**：大于等于 0 的整数，由各备份对象大小累加得出。 **默认取值**：不涉及，非 AVAILABLE 状态不返回。
    * createTime  **参数解释**：备份创建时间。 **约束限制**：不涉及。 **取值范围**：符合 date-time 格式的 UTC 时间。 **默认取值**：不涉及。
    * endTime  **参数解释**：备份完成时间。 **约束限制**：不涉及。 **取值范围**：符合 date-time 格式的 UTC 时间。 **默认取值**：不涉及，备份未完成时不返回该字段。
    * backupSource  **参数解释**：备份来源。 **约束限制**：不涉及。 **取值范围**：AUTO、MANUAL。 **默认取值**：不涉及。
    * taskId  **参数解释**：关联的备份任务ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    * databaseObjects  **参数解释**：备份包含的数据库对象列表。 **约束限制**：不涉及。 **取值范围**：数组元素个数 0-2000。 **默认取值**：不涉及。
    * xRequestId  xRequestId
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'backupId' => 'backup_id',
            'backupName' => 'backup_name',
            'description' => 'description',
            'backupStatus' => 'backup_status',
            'backupSize' => 'backup_size',
            'createTime' => 'create_time',
            'endTime' => 'end_time',
            'backupSource' => 'backup_source',
            'taskId' => 'task_id',
            'databaseObjects' => 'database_objects',
            'xRequestId' => 'X-Request-Id'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * backupId  **参数解释**：备份ID，取自查询备份列表接口返回的 backup_list[].backup_id。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    * backupName  **参数解释**：备份名称。 **约束限制**：不涉及。 **取值范围**：长度 1-128 个字符。 **默认取值**：不涉及。
    * description  **参数解释**：备份描述。 **约束限制**：不涉及。 **取值范围**：长度 0-255 个字符。 **默认取值**：不涉及。
    * backupStatus  **参数解释**：备份状态。 **约束限制**：不涉及。 **取值范围**：BACKUPING（备份中）、AVAILABLE（已就绪）、UNAVAILABLE（不可用）。 **默认取值**：创建备份时写入 BACKUPING。
    * backupSize  **参数解释**：备份占用大小，单位字节。 **约束限制**：不涉及。 **取值范围**：大于等于 0 的整数，由各备份对象大小累加得出。 **默认取值**：不涉及，非 AVAILABLE 状态不返回。
    * createTime  **参数解释**：备份创建时间。 **约束限制**：不涉及。 **取值范围**：符合 date-time 格式的 UTC 时间。 **默认取值**：不涉及。
    * endTime  **参数解释**：备份完成时间。 **约束限制**：不涉及。 **取值范围**：符合 date-time 格式的 UTC 时间。 **默认取值**：不涉及，备份未完成时不返回该字段。
    * backupSource  **参数解释**：备份来源。 **约束限制**：不涉及。 **取值范围**：AUTO、MANUAL。 **默认取值**：不涉及。
    * taskId  **参数解释**：关联的备份任务ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    * databaseObjects  **参数解释**：备份包含的数据库对象列表。 **约束限制**：不涉及。 **取值范围**：数组元素个数 0-2000。 **默认取值**：不涉及。
    * xRequestId  xRequestId
    *
    * @var string[]
    */
    protected static $setters = [
            'backupId' => 'setBackupId',
            'backupName' => 'setBackupName',
            'description' => 'setDescription',
            'backupStatus' => 'setBackupStatus',
            'backupSize' => 'setBackupSize',
            'createTime' => 'setCreateTime',
            'endTime' => 'setEndTime',
            'backupSource' => 'setBackupSource',
            'taskId' => 'setTaskId',
            'databaseObjects' => 'setDatabaseObjects',
            'xRequestId' => 'setXRequestId'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * backupId  **参数解释**：备份ID，取自查询备份列表接口返回的 backup_list[].backup_id。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    * backupName  **参数解释**：备份名称。 **约束限制**：不涉及。 **取值范围**：长度 1-128 个字符。 **默认取值**：不涉及。
    * description  **参数解释**：备份描述。 **约束限制**：不涉及。 **取值范围**：长度 0-255 个字符。 **默认取值**：不涉及。
    * backupStatus  **参数解释**：备份状态。 **约束限制**：不涉及。 **取值范围**：BACKUPING（备份中）、AVAILABLE（已就绪）、UNAVAILABLE（不可用）。 **默认取值**：创建备份时写入 BACKUPING。
    * backupSize  **参数解释**：备份占用大小，单位字节。 **约束限制**：不涉及。 **取值范围**：大于等于 0 的整数，由各备份对象大小累加得出。 **默认取值**：不涉及，非 AVAILABLE 状态不返回。
    * createTime  **参数解释**：备份创建时间。 **约束限制**：不涉及。 **取值范围**：符合 date-time 格式的 UTC 时间。 **默认取值**：不涉及。
    * endTime  **参数解释**：备份完成时间。 **约束限制**：不涉及。 **取值范围**：符合 date-time 格式的 UTC 时间。 **默认取值**：不涉及，备份未完成时不返回该字段。
    * backupSource  **参数解释**：备份来源。 **约束限制**：不涉及。 **取值范围**：AUTO、MANUAL。 **默认取值**：不涉及。
    * taskId  **参数解释**：关联的备份任务ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    * databaseObjects  **参数解释**：备份包含的数据库对象列表。 **约束限制**：不涉及。 **取值范围**：数组元素个数 0-2000。 **默认取值**：不涉及。
    * xRequestId  xRequestId
    *
    * @var string[]
    */
    protected static $getters = [
            'backupId' => 'getBackupId',
            'backupName' => 'getBackupName',
            'description' => 'getDescription',
            'backupStatus' => 'getBackupStatus',
            'backupSize' => 'getBackupSize',
            'createTime' => 'getCreateTime',
            'endTime' => 'getEndTime',
            'backupSource' => 'getBackupSource',
            'taskId' => 'getTaskId',
            'databaseObjects' => 'getDatabaseObjects',
            'xRequestId' => 'getXRequestId'
    ];

    /**
    * Array of attributes where the key is the local name,
    * and the value is the original name
    *
    * @return array
    */
    public static function attributeMap()
    {
        return self::$attributeMap;
    }

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    *
    * @return array
    */
    public static function setters()
    {
        return self::$setters;
    }

    /**
    * Array of attributes to getter functions (for serialization of requests)
    *
    * @return array
    */
    public static function getters()
    {
        return self::$getters;
    }

    /**
    * The original name of the model.
    *
    * @return string
    */
    public function getModelName()
    {
        return self::$openAPIModelName;
    }
    const BACKUP_STATUS_AVAILABLE = 'AVAILABLE';
    const BACKUP_STATUS_UNAVAILABLE = 'UNAVAILABLE';
    const BACKUP_STATUS_BACKUPING = 'BACKUPING';
    const BACKUP_SOURCE_AUTO = 'AUTO';
    const BACKUP_SOURCE_MANUAL = 'MANUAL';
    

    /**
    * Gets allowable values of the enum
    *
    * @return string[]
    */
    public function getBackupStatusAllowableValues()
    {
        return [
            self::BACKUP_STATUS_AVAILABLE,
            self::BACKUP_STATUS_UNAVAILABLE,
            self::BACKUP_STATUS_BACKUPING,
        ];
    }

    /**
    * Gets allowable values of the enum
    *
    * @return string[]
    */
    public function getBackupSourceAllowableValues()
    {
        return [
            self::BACKUP_SOURCE_AUTO,
            self::BACKUP_SOURCE_MANUAL,
        ];
    }


    /**
    * Associative array for storing property values
    *
    * @var mixed[]
    */
    protected $container = [];

    /**
    * Constructor
    *
    * @param mixed[] $data Associated array of property values
    *                      initializing the model
    */
    public function __construct(array $data = null)
    {
        $this->container['backupId'] = isset($data['backupId']) ? $data['backupId'] : null;
        $this->container['backupName'] = isset($data['backupName']) ? $data['backupName'] : null;
        $this->container['description'] = isset($data['description']) ? $data['description'] : null;
        $this->container['backupStatus'] = isset($data['backupStatus']) ? $data['backupStatus'] : null;
        $this->container['backupSize'] = isset($data['backupSize']) ? $data['backupSize'] : null;
        $this->container['createTime'] = isset($data['createTime']) ? $data['createTime'] : null;
        $this->container['endTime'] = isset($data['endTime']) ? $data['endTime'] : null;
        $this->container['backupSource'] = isset($data['backupSource']) ? $data['backupSource'] : null;
        $this->container['taskId'] = isset($data['taskId']) ? $data['taskId'] : null;
        $this->container['databaseObjects'] = isset($data['databaseObjects']) ? $data['databaseObjects'] : null;
        $this->container['xRequestId'] = isset($data['xRequestId']) ? $data['xRequestId'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['backupId'] === null) {
            $invalidProperties[] = "'backupId' can't be null";
        }
            if ((mb_strlen($this->container['backupId']) > 64)) {
                $invalidProperties[] = "invalid value for 'backupId', the character length must be smaller than or equal to 64.";
            }
            if ((mb_strlen($this->container['backupId']) < 1)) {
                $invalidProperties[] = "invalid value for 'backupId', the character length must be bigger than or equal to 1.";
            }
            if (!preg_match("/^[a-zA-Z0-9_-]{0,255}$/", $this->container['backupId'])) {
                $invalidProperties[] = "invalid value for 'backupId', must be conform to the pattern /^[a-zA-Z0-9_-]{0,255}$/.";
            }
        if ($this->container['backupName'] === null) {
            $invalidProperties[] = "'backupName' can't be null";
        }
            if ((mb_strlen($this->container['backupName']) > 128)) {
                $invalidProperties[] = "invalid value for 'backupName', the character length must be smaller than or equal to 128.";
            }
            if ((mb_strlen($this->container['backupName']) < 1)) {
                $invalidProperties[] = "invalid value for 'backupName', the character length must be bigger than or equal to 1.";
            }
            if (!preg_match("/^[a-zA-Z0-9\\u4e00-\\u9fa5_.+= :@!#-]{0,255}$/", $this->container['backupName'])) {
                $invalidProperties[] = "invalid value for 'backupName', must be conform to the pattern /^[a-zA-Z0-9\\u4e00-\\u9fa5_.+= :@!#-]{0,255}$/.";
            }
            if (!is_null($this->container['description']) && (mb_strlen($this->container['description']) > 255)) {
                $invalidProperties[] = "invalid value for 'description', the character length must be smaller than or equal to 255.";
            }
            if (!is_null($this->container['description']) && (mb_strlen($this->container['description']) < 0)) {
                $invalidProperties[] = "invalid value for 'description', the character length must be bigger than or equal to 0.";
            }
        if ($this->container['backupStatus'] === null) {
            $invalidProperties[] = "'backupStatus' can't be null";
        }
            $allowedValues = $this->getBackupStatusAllowableValues();
                if (!is_null($this->container['backupStatus']) && !in_array($this->container['backupStatus'], $allowedValues, true)) {
                $invalidProperties[] = sprintf(
                "invalid value for 'backupStatus', must be one of '%s'",
                implode("', '", $allowedValues)
                );
            }

            if (!is_null($this->container['backupSize']) && ($this->container['backupSize'] > -9223372036854775616)) {
                $invalidProperties[] = "invalid value for 'backupSize', must be smaller than or equal to -9223372036854775616.";
            }
            if (!is_null($this->container['backupSize']) && ($this->container['backupSize'] < 0)) {
                $invalidProperties[] = "invalid value for 'backupSize', must be bigger than or equal to 0.";
            }
        if ($this->container['createTime'] === null) {
            $invalidProperties[] = "'createTime' can't be null";
        }
            if ((mb_strlen($this->container['createTime']) > 255)) {
                $invalidProperties[] = "invalid value for 'createTime', the character length must be smaller than or equal to 255.";
            }
            if ((mb_strlen($this->container['createTime']) < 1)) {
                $invalidProperties[] = "invalid value for 'createTime', the character length must be bigger than or equal to 1.";
            }
            if (!preg_match("/^\\d{4}-\\d{2}-\\d{2}T\\d{2}:\\d{2}:\\d{2}$/", $this->container['createTime'])) {
                $invalidProperties[] = "invalid value for 'createTime', must be conform to the pattern /^\\d{4}-\\d{2}-\\d{2}T\\d{2}:\\d{2}:\\d{2}$/.";
            }
            if (!is_null($this->container['endTime']) && (mb_strlen($this->container['endTime']) > 255)) {
                $invalidProperties[] = "invalid value for 'endTime', the character length must be smaller than or equal to 255.";
            }
            if (!is_null($this->container['endTime']) && (mb_strlen($this->container['endTime']) < 1)) {
                $invalidProperties[] = "invalid value for 'endTime', the character length must be bigger than or equal to 1.";
            }
            if (!is_null($this->container['endTime']) && !preg_match("/^\\d{4}-\\d{2}-\\d{2}T\\d{2}:\\d{2}:\\d{2}$/", $this->container['endTime'])) {
                $invalidProperties[] = "invalid value for 'endTime', must be conform to the pattern /^\\d{4}-\\d{2}-\\d{2}T\\d{2}:\\d{2}:\\d{2}$/.";
            }
            $allowedValues = $this->getBackupSourceAllowableValues();
                if (!is_null($this->container['backupSource']) && !in_array($this->container['backupSource'], $allowedValues, true)) {
                $invalidProperties[] = sprintf(
                "invalid value for 'backupSource', must be one of '%s'",
                implode("', '", $allowedValues)
                );
            }

            if (!is_null($this->container['taskId']) && (mb_strlen($this->container['taskId']) > 64)) {
                $invalidProperties[] = "invalid value for 'taskId', the character length must be smaller than or equal to 64.";
            }
            if (!is_null($this->container['taskId']) && (mb_strlen($this->container['taskId']) < 1)) {
                $invalidProperties[] = "invalid value for 'taskId', the character length must be bigger than or equal to 1.";
            }
            if (!is_null($this->container['taskId']) && !preg_match("/^[a-zA-Z0-9_-]{0,255}$/", $this->container['taskId'])) {
                $invalidProperties[] = "invalid value for 'taskId', must be conform to the pattern /^[a-zA-Z0-9_-]{0,255}$/.";
            }
        if ($this->container['databaseObjects'] === null) {
            $invalidProperties[] = "'databaseObjects' can't be null";
        }
            if (!is_null($this->container['xRequestId']) && (mb_strlen($this->container['xRequestId']) > 255)) {
                $invalidProperties[] = "invalid value for 'xRequestId', the character length must be smaller than or equal to 255.";
            }
            if (!is_null($this->container['xRequestId']) && (mb_strlen($this->container['xRequestId']) < 1)) {
                $invalidProperties[] = "invalid value for 'xRequestId', the character length must be bigger than or equal to 1.";
            }
        return $invalidProperties;
    }

    /**
    * Validate all the properties in the model
    * return true if all passed
    *
    * @return bool True if all properties are valid
    */
    public function valid()
    {
        return count($this->listInvalidProperties()) === 0;
    }

    /**
    * Gets backupId
    *  **参数解释**：备份ID，取自查询备份列表接口返回的 backup_list[].backup_id。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    *
    * @return string
    */
    public function getBackupId()
    {
        return $this->container['backupId'];
    }

    /**
    * Sets backupId
    *
    * @param string $backupId **参数解释**：备份ID，取自查询备份列表接口返回的 backup_list[].backup_id。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setBackupId($backupId)
    {
        $this->container['backupId'] = $backupId;
        return $this;
    }

    /**
    * Gets backupName
    *  **参数解释**：备份名称。 **约束限制**：不涉及。 **取值范围**：长度 1-128 个字符。 **默认取值**：不涉及。
    *
    * @return string
    */
    public function getBackupName()
    {
        return $this->container['backupName'];
    }

    /**
    * Sets backupName
    *
    * @param string $backupName **参数解释**：备份名称。 **约束限制**：不涉及。 **取值范围**：长度 1-128 个字符。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setBackupName($backupName)
    {
        $this->container['backupName'] = $backupName;
        return $this;
    }

    /**
    * Gets description
    *  **参数解释**：备份描述。 **约束限制**：不涉及。 **取值范围**：长度 0-255 个字符。 **默认取值**：不涉及。
    *
    * @return string|null
    */
    public function getDescription()
    {
        return $this->container['description'];
    }

    /**
    * Sets description
    *
    * @param string|null $description **参数解释**：备份描述。 **约束限制**：不涉及。 **取值范围**：长度 0-255 个字符。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setDescription($description)
    {
        $this->container['description'] = $description;
        return $this;
    }

    /**
    * Gets backupStatus
    *  **参数解释**：备份状态。 **约束限制**：不涉及。 **取值范围**：BACKUPING（备份中）、AVAILABLE（已就绪）、UNAVAILABLE（不可用）。 **默认取值**：创建备份时写入 BACKUPING。
    *
    * @return string
    */
    public function getBackupStatus()
    {
        return $this->container['backupStatus'];
    }

    /**
    * Sets backupStatus
    *
    * @param string $backupStatus **参数解释**：备份状态。 **约束限制**：不涉及。 **取值范围**：BACKUPING（备份中）、AVAILABLE（已就绪）、UNAVAILABLE（不可用）。 **默认取值**：创建备份时写入 BACKUPING。
    *
    * @return $this
    */
    public function setBackupStatus($backupStatus)
    {
        $this->container['backupStatus'] = $backupStatus;
        return $this;
    }

    /**
    * Gets backupSize
    *  **参数解释**：备份占用大小，单位字节。 **约束限制**：不涉及。 **取值范围**：大于等于 0 的整数，由各备份对象大小累加得出。 **默认取值**：不涉及，非 AVAILABLE 状态不返回。
    *
    * @return int|null
    */
    public function getBackupSize()
    {
        return $this->container['backupSize'];
    }

    /**
    * Sets backupSize
    *
    * @param int|null $backupSize **参数解释**：备份占用大小，单位字节。 **约束限制**：不涉及。 **取值范围**：大于等于 0 的整数，由各备份对象大小累加得出。 **默认取值**：不涉及，非 AVAILABLE 状态不返回。
    *
    * @return $this
    */
    public function setBackupSize($backupSize)
    {
        $this->container['backupSize'] = $backupSize;
        return $this;
    }

    /**
    * Gets createTime
    *  **参数解释**：备份创建时间。 **约束限制**：不涉及。 **取值范围**：符合 date-time 格式的 UTC 时间。 **默认取值**：不涉及。
    *
    * @return string
    */
    public function getCreateTime()
    {
        return $this->container['createTime'];
    }

    /**
    * Sets createTime
    *
    * @param string $createTime **参数解释**：备份创建时间。 **约束限制**：不涉及。 **取值范围**：符合 date-time 格式的 UTC 时间。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setCreateTime($createTime)
    {
        $this->container['createTime'] = $createTime;
        return $this;
    }

    /**
    * Gets endTime
    *  **参数解释**：备份完成时间。 **约束限制**：不涉及。 **取值范围**：符合 date-time 格式的 UTC 时间。 **默认取值**：不涉及，备份未完成时不返回该字段。
    *
    * @return string|null
    */
    public function getEndTime()
    {
        return $this->container['endTime'];
    }

    /**
    * Sets endTime
    *
    * @param string|null $endTime **参数解释**：备份完成时间。 **约束限制**：不涉及。 **取值范围**：符合 date-time 格式的 UTC 时间。 **默认取值**：不涉及，备份未完成时不返回该字段。
    *
    * @return $this
    */
    public function setEndTime($endTime)
    {
        $this->container['endTime'] = $endTime;
        return $this;
    }

    /**
    * Gets backupSource
    *  **参数解释**：备份来源。 **约束限制**：不涉及。 **取值范围**：AUTO、MANUAL。 **默认取值**：不涉及。
    *
    * @return string|null
    */
    public function getBackupSource()
    {
        return $this->container['backupSource'];
    }

    /**
    * Sets backupSource
    *
    * @param string|null $backupSource **参数解释**：备份来源。 **约束限制**：不涉及。 **取值范围**：AUTO、MANUAL。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setBackupSource($backupSource)
    {
        $this->container['backupSource'] = $backupSource;
        return $this;
    }

    /**
    * Gets taskId
    *  **参数解释**：关联的备份任务ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    *
    * @return string|null
    */
    public function getTaskId()
    {
        return $this->container['taskId'];
    }

    /**
    * Sets taskId
    *
    * @param string|null $taskId **参数解释**：关联的备份任务ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setTaskId($taskId)
    {
        $this->container['taskId'] = $taskId;
        return $this;
    }

    /**
    * Gets databaseObjects
    *  **参数解释**：备份包含的数据库对象列表。 **约束限制**：不涉及。 **取值范围**：数组元素个数 0-2000。 **默认取值**：不涉及。
    *
    * @return \HuaweiCloud\SDK\CloudTable\V3\Model\BackupDatabaseObject[]
    */
    public function getDatabaseObjects()
    {
        return $this->container['databaseObjects'];
    }

    /**
    * Sets databaseObjects
    *
    * @param \HuaweiCloud\SDK\CloudTable\V3\Model\BackupDatabaseObject[] $databaseObjects **参数解释**：备份包含的数据库对象列表。 **约束限制**：不涉及。 **取值范围**：数组元素个数 0-2000。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setDatabaseObjects($databaseObjects)
    {
        $this->container['databaseObjects'] = $databaseObjects;
        return $this;
    }

    /**
    * Gets xRequestId
    *  xRequestId
    *
    * @return string|null
    */
    public function getXRequestId()
    {
        return $this->container['xRequestId'];
    }

    /**
    * Sets xRequestId
    *
    * @param string|null $xRequestId xRequestId
    *
    * @return $this
    */
    public function setXRequestId($xRequestId)
    {
        $this->container['xRequestId'] = $xRequestId;
        return $this;
    }

    /**
    * Returns true if offset exists. False otherwise.
    *
    * @param integer $offset Offset
    *
    * @return boolean
    */
    public function offsetExists($offset)
    {
        return isset($this->container[$offset]);
    }

    /**
    * Gets offset.
    *
    * @param integer $offset Offset
    *
    * @return mixed
    */
    public function offsetGet($offset)
    {
        return isset($this->container[$offset]) ? $this->container[$offset] : null;
    }

    /**
    * Sets value based on offset.
    *
    * @param integer $offset Offset
    * @param mixed   $value  Value to be set
    *
    * @return void
    */
    public function offsetSet($offset, $value)
    {
        if (is_null($offset)) {
                $this->container[] = $value;
            } else {
                $this->container[$offset] = $value;
        }
    }

    /**
    * Unsets offset.
    *
    * @param integer $offset Offset
    *
    * @return void
    */
    public function offsetUnset($offset)
    {
        unset($this->container[$offset]);
    }

    /**
    * Gets the string presentation of the object
    *
    * @return string
    */
    public function __toString()
    {
        return json_encode(
            ObjectSerializer::sanitizeForSerialization($this),
            JSON_PRETTY_PRINT
        );
    }
}

