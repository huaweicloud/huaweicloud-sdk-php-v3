<?php

namespace HuaweiCloud\SDK\CloudTable\V3\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class CreateBackupJobRequestBody implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'CreateBackupJobRequestBody';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * type  **参数解释**：任务类型。 **约束限制**：必选。 - SCHEDULED 时 start_time、interval_days、retention_count 必填； - ONE_TIME 提交后立即执行一次备份。 **取值范围**：SCHEDULED、ONE_TIME。 **默认取值**：不涉及。
    * jobName  **参数解释**：任务名称。 **约束限制**：必填，不允许空白；单次备份会用它作为备份名称。 **取值范围**：长度 1-128 个字符，只允许字母、数字、中文与 _ - .。 **默认取值**：不涉及。
    * databaseObjects  **参数解释**：要备份的数据库与对象列表。 **约束限制**：可选。不传表示集群级备份；只列库不带对象表示库级备份；带对象表示表级备份。 库数、单库表数分别受集群配置 backupMaxDatabasesSize（默认 2000）与 backupMaxTablesSize（默认 5000）约束。 **取值范围**：数组元素个数 0-2000。 **默认取值**：不涉及，缺省按集群级备份。
    * startTime  **参数解释**：备份任务的首次执行时间，精确到秒。 **约束限制**：任务类型为 SCHEDULED 时必填，ONE_TIME 时可省略。 **取值范围**：yyyy-MM-ddTHH:mm:ss， - 可带时区后缀 Z 或 ±HH:mm， - 建议带时区， - 例如 2026-11-19T10:00:00+08:00（北京时间 10 点）。 不带时区时按 UTC 解释，例如 2026-11-19T02:00:00 等于北京时间 2026-11-19T10:00:00。 **默认取值**：不涉及。
    * intervalDays  **参数解释**：执行间隔天数。 **约束限制**：SCHEDULED 必填且必须大于 0。 **取值范围**：1-999。 **默认取值**：不涉及。
    * retentionCount  **参数解释**：备份保留数量。 **约束限制**：SCHEDULED 必填；仅对该任务生成的备份生效。 **取值范围**：1-100。 **默认取值**：不涉及。
    * isEnabled  **参数解释**：任务是否启用。 **约束限制**：可选。true 按计划执行，false 暂停执行；更新时不传则保留原值。 **取值范围**：true、false。 **默认取值**：不涉及。
    * description  **参数解释**：任务描述。 **约束限制**：可选。 **取值范围**：长度 0-255 个字符。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'type' => 'string',
            'jobName' => 'string',
            'databaseObjects' => '\HuaweiCloud\SDK\CloudTable\V3\Model\BackupDatabaseObject[]',
            'startTime' => 'string',
            'intervalDays' => 'int',
            'retentionCount' => 'int',
            'isEnabled' => 'bool',
            'description' => 'string'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * type  **参数解释**：任务类型。 **约束限制**：必选。 - SCHEDULED 时 start_time、interval_days、retention_count 必填； - ONE_TIME 提交后立即执行一次备份。 **取值范围**：SCHEDULED、ONE_TIME。 **默认取值**：不涉及。
    * jobName  **参数解释**：任务名称。 **约束限制**：必填，不允许空白；单次备份会用它作为备份名称。 **取值范围**：长度 1-128 个字符，只允许字母、数字、中文与 _ - .。 **默认取值**：不涉及。
    * databaseObjects  **参数解释**：要备份的数据库与对象列表。 **约束限制**：可选。不传表示集群级备份；只列库不带对象表示库级备份；带对象表示表级备份。 库数、单库表数分别受集群配置 backupMaxDatabasesSize（默认 2000）与 backupMaxTablesSize（默认 5000）约束。 **取值范围**：数组元素个数 0-2000。 **默认取值**：不涉及，缺省按集群级备份。
    * startTime  **参数解释**：备份任务的首次执行时间，精确到秒。 **约束限制**：任务类型为 SCHEDULED 时必填，ONE_TIME 时可省略。 **取值范围**：yyyy-MM-ddTHH:mm:ss， - 可带时区后缀 Z 或 ±HH:mm， - 建议带时区， - 例如 2026-11-19T10:00:00+08:00（北京时间 10 点）。 不带时区时按 UTC 解释，例如 2026-11-19T02:00:00 等于北京时间 2026-11-19T10:00:00。 **默认取值**：不涉及。
    * intervalDays  **参数解释**：执行间隔天数。 **约束限制**：SCHEDULED 必填且必须大于 0。 **取值范围**：1-999。 **默认取值**：不涉及。
    * retentionCount  **参数解释**：备份保留数量。 **约束限制**：SCHEDULED 必填；仅对该任务生成的备份生效。 **取值范围**：1-100。 **默认取值**：不涉及。
    * isEnabled  **参数解释**：任务是否启用。 **约束限制**：可选。true 按计划执行，false 暂停执行；更新时不传则保留原值。 **取值范围**：true、false。 **默认取值**：不涉及。
    * description  **参数解释**：任务描述。 **约束限制**：可选。 **取值范围**：长度 0-255 个字符。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'type' => null,
        'jobName' => null,
        'databaseObjects' => null,
        'startTime' => null,
        'intervalDays' => 'int32',
        'retentionCount' => 'int32',
        'isEnabled' => null,
        'description' => null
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
    * type  **参数解释**：任务类型。 **约束限制**：必选。 - SCHEDULED 时 start_time、interval_days、retention_count 必填； - ONE_TIME 提交后立即执行一次备份。 **取值范围**：SCHEDULED、ONE_TIME。 **默认取值**：不涉及。
    * jobName  **参数解释**：任务名称。 **约束限制**：必填，不允许空白；单次备份会用它作为备份名称。 **取值范围**：长度 1-128 个字符，只允许字母、数字、中文与 _ - .。 **默认取值**：不涉及。
    * databaseObjects  **参数解释**：要备份的数据库与对象列表。 **约束限制**：可选。不传表示集群级备份；只列库不带对象表示库级备份；带对象表示表级备份。 库数、单库表数分别受集群配置 backupMaxDatabasesSize（默认 2000）与 backupMaxTablesSize（默认 5000）约束。 **取值范围**：数组元素个数 0-2000。 **默认取值**：不涉及，缺省按集群级备份。
    * startTime  **参数解释**：备份任务的首次执行时间，精确到秒。 **约束限制**：任务类型为 SCHEDULED 时必填，ONE_TIME 时可省略。 **取值范围**：yyyy-MM-ddTHH:mm:ss， - 可带时区后缀 Z 或 ±HH:mm， - 建议带时区， - 例如 2026-11-19T10:00:00+08:00（北京时间 10 点）。 不带时区时按 UTC 解释，例如 2026-11-19T02:00:00 等于北京时间 2026-11-19T10:00:00。 **默认取值**：不涉及。
    * intervalDays  **参数解释**：执行间隔天数。 **约束限制**：SCHEDULED 必填且必须大于 0。 **取值范围**：1-999。 **默认取值**：不涉及。
    * retentionCount  **参数解释**：备份保留数量。 **约束限制**：SCHEDULED 必填；仅对该任务生成的备份生效。 **取值范围**：1-100。 **默认取值**：不涉及。
    * isEnabled  **参数解释**：任务是否启用。 **约束限制**：可选。true 按计划执行，false 暂停执行；更新时不传则保留原值。 **取值范围**：true、false。 **默认取值**：不涉及。
    * description  **参数解释**：任务描述。 **约束限制**：可选。 **取值范围**：长度 0-255 个字符。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'type' => 'type',
            'jobName' => 'job_name',
            'databaseObjects' => 'database_objects',
            'startTime' => 'start_time',
            'intervalDays' => 'interval_days',
            'retentionCount' => 'retention_count',
            'isEnabled' => 'is_enabled',
            'description' => 'description'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * type  **参数解释**：任务类型。 **约束限制**：必选。 - SCHEDULED 时 start_time、interval_days、retention_count 必填； - ONE_TIME 提交后立即执行一次备份。 **取值范围**：SCHEDULED、ONE_TIME。 **默认取值**：不涉及。
    * jobName  **参数解释**：任务名称。 **约束限制**：必填，不允许空白；单次备份会用它作为备份名称。 **取值范围**：长度 1-128 个字符，只允许字母、数字、中文与 _ - .。 **默认取值**：不涉及。
    * databaseObjects  **参数解释**：要备份的数据库与对象列表。 **约束限制**：可选。不传表示集群级备份；只列库不带对象表示库级备份；带对象表示表级备份。 库数、单库表数分别受集群配置 backupMaxDatabasesSize（默认 2000）与 backupMaxTablesSize（默认 5000）约束。 **取值范围**：数组元素个数 0-2000。 **默认取值**：不涉及，缺省按集群级备份。
    * startTime  **参数解释**：备份任务的首次执行时间，精确到秒。 **约束限制**：任务类型为 SCHEDULED 时必填，ONE_TIME 时可省略。 **取值范围**：yyyy-MM-ddTHH:mm:ss， - 可带时区后缀 Z 或 ±HH:mm， - 建议带时区， - 例如 2026-11-19T10:00:00+08:00（北京时间 10 点）。 不带时区时按 UTC 解释，例如 2026-11-19T02:00:00 等于北京时间 2026-11-19T10:00:00。 **默认取值**：不涉及。
    * intervalDays  **参数解释**：执行间隔天数。 **约束限制**：SCHEDULED 必填且必须大于 0。 **取值范围**：1-999。 **默认取值**：不涉及。
    * retentionCount  **参数解释**：备份保留数量。 **约束限制**：SCHEDULED 必填；仅对该任务生成的备份生效。 **取值范围**：1-100。 **默认取值**：不涉及。
    * isEnabled  **参数解释**：任务是否启用。 **约束限制**：可选。true 按计划执行，false 暂停执行；更新时不传则保留原值。 **取值范围**：true、false。 **默认取值**：不涉及。
    * description  **参数解释**：任务描述。 **约束限制**：可选。 **取值范围**：长度 0-255 个字符。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $setters = [
            'type' => 'setType',
            'jobName' => 'setJobName',
            'databaseObjects' => 'setDatabaseObjects',
            'startTime' => 'setStartTime',
            'intervalDays' => 'setIntervalDays',
            'retentionCount' => 'setRetentionCount',
            'isEnabled' => 'setIsEnabled',
            'description' => 'setDescription'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * type  **参数解释**：任务类型。 **约束限制**：必选。 - SCHEDULED 时 start_time、interval_days、retention_count 必填； - ONE_TIME 提交后立即执行一次备份。 **取值范围**：SCHEDULED、ONE_TIME。 **默认取值**：不涉及。
    * jobName  **参数解释**：任务名称。 **约束限制**：必填，不允许空白；单次备份会用它作为备份名称。 **取值范围**：长度 1-128 个字符，只允许字母、数字、中文与 _ - .。 **默认取值**：不涉及。
    * databaseObjects  **参数解释**：要备份的数据库与对象列表。 **约束限制**：可选。不传表示集群级备份；只列库不带对象表示库级备份；带对象表示表级备份。 库数、单库表数分别受集群配置 backupMaxDatabasesSize（默认 2000）与 backupMaxTablesSize（默认 5000）约束。 **取值范围**：数组元素个数 0-2000。 **默认取值**：不涉及，缺省按集群级备份。
    * startTime  **参数解释**：备份任务的首次执行时间，精确到秒。 **约束限制**：任务类型为 SCHEDULED 时必填，ONE_TIME 时可省略。 **取值范围**：yyyy-MM-ddTHH:mm:ss， - 可带时区后缀 Z 或 ±HH:mm， - 建议带时区， - 例如 2026-11-19T10:00:00+08:00（北京时间 10 点）。 不带时区时按 UTC 解释，例如 2026-11-19T02:00:00 等于北京时间 2026-11-19T10:00:00。 **默认取值**：不涉及。
    * intervalDays  **参数解释**：执行间隔天数。 **约束限制**：SCHEDULED 必填且必须大于 0。 **取值范围**：1-999。 **默认取值**：不涉及。
    * retentionCount  **参数解释**：备份保留数量。 **约束限制**：SCHEDULED 必填；仅对该任务生成的备份生效。 **取值范围**：1-100。 **默认取值**：不涉及。
    * isEnabled  **参数解释**：任务是否启用。 **约束限制**：可选。true 按计划执行，false 暂停执行；更新时不传则保留原值。 **取值范围**：true、false。 **默认取值**：不涉及。
    * description  **参数解释**：任务描述。 **约束限制**：可选。 **取值范围**：长度 0-255 个字符。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $getters = [
            'type' => 'getType',
            'jobName' => 'getJobName',
            'databaseObjects' => 'getDatabaseObjects',
            'startTime' => 'getStartTime',
            'intervalDays' => 'getIntervalDays',
            'retentionCount' => 'getRetentionCount',
            'isEnabled' => 'getIsEnabled',
            'description' => 'getDescription'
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
    const TYPE_SCHEDULED = 'SCHEDULED';
    const TYPE_ONE_TIME = 'ONE_TIME';
    

    /**
    * Gets allowable values of the enum
    *
    * @return string[]
    */
    public function getTypeAllowableValues()
    {
        return [
            self::TYPE_SCHEDULED,
            self::TYPE_ONE_TIME,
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
        $this->container['type'] = isset($data['type']) ? $data['type'] : null;
        $this->container['jobName'] = isset($data['jobName']) ? $data['jobName'] : null;
        $this->container['databaseObjects'] = isset($data['databaseObjects']) ? $data['databaseObjects'] : null;
        $this->container['startTime'] = isset($data['startTime']) ? $data['startTime'] : null;
        $this->container['intervalDays'] = isset($data['intervalDays']) ? $data['intervalDays'] : null;
        $this->container['retentionCount'] = isset($data['retentionCount']) ? $data['retentionCount'] : null;
        $this->container['isEnabled'] = isset($data['isEnabled']) ? $data['isEnabled'] : null;
        $this->container['description'] = isset($data['description']) ? $data['description'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['type'] === null) {
            $invalidProperties[] = "'type' can't be null";
        }
            $allowedValues = $this->getTypeAllowableValues();
                if (!is_null($this->container['type']) && !in_array($this->container['type'], $allowedValues, true)) {
                $invalidProperties[] = sprintf(
                "invalid value for 'type', must be one of '%s'",
                implode("', '", $allowedValues)
                );
            }

        if ($this->container['jobName'] === null) {
            $invalidProperties[] = "'jobName' can't be null";
        }
            if ((mb_strlen($this->container['jobName']) > 128)) {
                $invalidProperties[] = "invalid value for 'jobName', the character length must be smaller than or equal to 128.";
            }
            if ((mb_strlen($this->container['jobName']) < 1)) {
                $invalidProperties[] = "invalid value for 'jobName', the character length must be bigger than or equal to 1.";
            }
            if (!preg_match("/^[a-zA-Z0-9\\u4e00-\\u9fa5_.-]{1,128}$/", $this->container['jobName'])) {
                $invalidProperties[] = "invalid value for 'jobName', must be conform to the pattern /^[a-zA-Z0-9\\u4e00-\\u9fa5_.-]{1,128}$/.";
            }
            if (!is_null($this->container['startTime']) && (mb_strlen($this->container['startTime']) > 25)) {
                $invalidProperties[] = "invalid value for 'startTime', the character length must be smaller than or equal to 25.";
            }
            if (!is_null($this->container['startTime']) && (mb_strlen($this->container['startTime']) < 19)) {
                $invalidProperties[] = "invalid value for 'startTime', the character length must be bigger than or equal to 19.";
            }
            if (!is_null($this->container['startTime']) && !preg_match("/^\\d{4}-\\d{2}-\\d{2}T\\d{2}:\\d{2}:\\d{2}(Z|[+-]\\d{2}:\\d{2})?$/", $this->container['startTime'])) {
                $invalidProperties[] = "invalid value for 'startTime', must be conform to the pattern /^\\d{4}-\\d{2}-\\d{2}T\\d{2}:\\d{2}:\\d{2}(Z|[+-]\\d{2}:\\d{2})?$/.";
            }
            if (!is_null($this->container['intervalDays']) && ($this->container['intervalDays'] > 999)) {
                $invalidProperties[] = "invalid value for 'intervalDays', must be smaller than or equal to 999.";
            }
            if (!is_null($this->container['intervalDays']) && ($this->container['intervalDays'] < 1)) {
                $invalidProperties[] = "invalid value for 'intervalDays', must be bigger than or equal to 1.";
            }
            if (!is_null($this->container['retentionCount']) && ($this->container['retentionCount'] > 100)) {
                $invalidProperties[] = "invalid value for 'retentionCount', must be smaller than or equal to 100.";
            }
            if (!is_null($this->container['retentionCount']) && ($this->container['retentionCount'] < 1)) {
                $invalidProperties[] = "invalid value for 'retentionCount', must be bigger than or equal to 1.";
            }
            if (!is_null($this->container['description']) && (mb_strlen($this->container['description']) > 255)) {
                $invalidProperties[] = "invalid value for 'description', the character length must be smaller than or equal to 255.";
            }
            if (!is_null($this->container['description']) && (mb_strlen($this->container['description']) < 0)) {
                $invalidProperties[] = "invalid value for 'description', the character length must be bigger than or equal to 0.";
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
    * Gets type
    *  **参数解释**：任务类型。 **约束限制**：必选。 - SCHEDULED 时 start_time、interval_days、retention_count 必填； - ONE_TIME 提交后立即执行一次备份。 **取值范围**：SCHEDULED、ONE_TIME。 **默认取值**：不涉及。
    *
    * @return string
    */
    public function getType()
    {
        return $this->container['type'];
    }

    /**
    * Sets type
    *
    * @param string $type **参数解释**：任务类型。 **约束限制**：必选。 - SCHEDULED 时 start_time、interval_days、retention_count 必填； - ONE_TIME 提交后立即执行一次备份。 **取值范围**：SCHEDULED、ONE_TIME。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setType($type)
    {
        $this->container['type'] = $type;
        return $this;
    }

    /**
    * Gets jobName
    *  **参数解释**：任务名称。 **约束限制**：必填，不允许空白；单次备份会用它作为备份名称。 **取值范围**：长度 1-128 个字符，只允许字母、数字、中文与 _ - .。 **默认取值**：不涉及。
    *
    * @return string
    */
    public function getJobName()
    {
        return $this->container['jobName'];
    }

    /**
    * Sets jobName
    *
    * @param string $jobName **参数解释**：任务名称。 **约束限制**：必填，不允许空白；单次备份会用它作为备份名称。 **取值范围**：长度 1-128 个字符，只允许字母、数字、中文与 _ - .。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setJobName($jobName)
    {
        $this->container['jobName'] = $jobName;
        return $this;
    }

    /**
    * Gets databaseObjects
    *  **参数解释**：要备份的数据库与对象列表。 **约束限制**：可选。不传表示集群级备份；只列库不带对象表示库级备份；带对象表示表级备份。 库数、单库表数分别受集群配置 backupMaxDatabasesSize（默认 2000）与 backupMaxTablesSize（默认 5000）约束。 **取值范围**：数组元素个数 0-2000。 **默认取值**：不涉及，缺省按集群级备份。
    *
    * @return \HuaweiCloud\SDK\CloudTable\V3\Model\BackupDatabaseObject[]|null
    */
    public function getDatabaseObjects()
    {
        return $this->container['databaseObjects'];
    }

    /**
    * Sets databaseObjects
    *
    * @param \HuaweiCloud\SDK\CloudTable\V3\Model\BackupDatabaseObject[]|null $databaseObjects **参数解释**：要备份的数据库与对象列表。 **约束限制**：可选。不传表示集群级备份；只列库不带对象表示库级备份；带对象表示表级备份。 库数、单库表数分别受集群配置 backupMaxDatabasesSize（默认 2000）与 backupMaxTablesSize（默认 5000）约束。 **取值范围**：数组元素个数 0-2000。 **默认取值**：不涉及，缺省按集群级备份。
    *
    * @return $this
    */
    public function setDatabaseObjects($databaseObjects)
    {
        $this->container['databaseObjects'] = $databaseObjects;
        return $this;
    }

    /**
    * Gets startTime
    *  **参数解释**：备份任务的首次执行时间，精确到秒。 **约束限制**：任务类型为 SCHEDULED 时必填，ONE_TIME 时可省略。 **取值范围**：yyyy-MM-ddTHH:mm:ss， - 可带时区后缀 Z 或 ±HH:mm， - 建议带时区， - 例如 2026-11-19T10:00:00+08:00（北京时间 10 点）。 不带时区时按 UTC 解释，例如 2026-11-19T02:00:00 等于北京时间 2026-11-19T10:00:00。 **默认取值**：不涉及。
    *
    * @return string|null
    */
    public function getStartTime()
    {
        return $this->container['startTime'];
    }

    /**
    * Sets startTime
    *
    * @param string|null $startTime **参数解释**：备份任务的首次执行时间，精确到秒。 **约束限制**：任务类型为 SCHEDULED 时必填，ONE_TIME 时可省略。 **取值范围**：yyyy-MM-ddTHH:mm:ss， - 可带时区后缀 Z 或 ±HH:mm， - 建议带时区， - 例如 2026-11-19T10:00:00+08:00（北京时间 10 点）。 不带时区时按 UTC 解释，例如 2026-11-19T02:00:00 等于北京时间 2026-11-19T10:00:00。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setStartTime($startTime)
    {
        $this->container['startTime'] = $startTime;
        return $this;
    }

    /**
    * Gets intervalDays
    *  **参数解释**：执行间隔天数。 **约束限制**：SCHEDULED 必填且必须大于 0。 **取值范围**：1-999。 **默认取值**：不涉及。
    *
    * @return int|null
    */
    public function getIntervalDays()
    {
        return $this->container['intervalDays'];
    }

    /**
    * Sets intervalDays
    *
    * @param int|null $intervalDays **参数解释**：执行间隔天数。 **约束限制**：SCHEDULED 必填且必须大于 0。 **取值范围**：1-999。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setIntervalDays($intervalDays)
    {
        $this->container['intervalDays'] = $intervalDays;
        return $this;
    }

    /**
    * Gets retentionCount
    *  **参数解释**：备份保留数量。 **约束限制**：SCHEDULED 必填；仅对该任务生成的备份生效。 **取值范围**：1-100。 **默认取值**：不涉及。
    *
    * @return int|null
    */
    public function getRetentionCount()
    {
        return $this->container['retentionCount'];
    }

    /**
    * Sets retentionCount
    *
    * @param int|null $retentionCount **参数解释**：备份保留数量。 **约束限制**：SCHEDULED 必填；仅对该任务生成的备份生效。 **取值范围**：1-100。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setRetentionCount($retentionCount)
    {
        $this->container['retentionCount'] = $retentionCount;
        return $this;
    }

    /**
    * Gets isEnabled
    *  **参数解释**：任务是否启用。 **约束限制**：可选。true 按计划执行，false 暂停执行；更新时不传则保留原值。 **取值范围**：true、false。 **默认取值**：不涉及。
    *
    * @return bool|null
    */
    public function getIsEnabled()
    {
        return $this->container['isEnabled'];
    }

    /**
    * Sets isEnabled
    *
    * @param bool|null $isEnabled **参数解释**：任务是否启用。 **约束限制**：可选。true 按计划执行，false 暂停执行；更新时不传则保留原值。 **取值范围**：true、false。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setIsEnabled($isEnabled)
    {
        $this->container['isEnabled'] = $isEnabled;
        return $this;
    }

    /**
    * Gets description
    *  **参数解释**：任务描述。 **约束限制**：可选。 **取值范围**：长度 0-255 个字符。 **默认取值**：不涉及。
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
    * @param string|null $description **参数解释**：任务描述。 **约束限制**：可选。 **取值范围**：长度 0-255 个字符。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setDescription($description)
    {
        $this->container['description'] = $description;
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

