<?php

namespace HuaweiCloud\SDK\CloudTable\V3\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class RestoreBackupRequestBody implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'RestoreBackupRequestBody';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * clusterId  **参数解释**：恢复的目标集群ID。 **约束限制**：可选。不传时恢复到路径参数指定的集群；传入其他集群时，目标集群须处于 ACTIVE 状态、引擎与版本同备份一致，且调用方须具备该集群的操作权限。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及，缺省为路径参数中的集群。
    * databaseMappings  **参数解释**：库表恢复映射列表。 **约束限制**：可选。不传时按备份内的库表全量恢复；传入时每个源库必须在备份中存在，每个源表必须在该库的备份对象中存在； 一次恢复的库数、单库表数分别受集群配置 backupMaxDatabasesSize（默认 2000）与 backupMaxTablesSize（默认 5000）约束。 **取值范围**：数组元素个数 0-2000。 **默认取值**：不涉及，缺省恢复备份内的全部库表。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'clusterId' => 'string',
            'databaseMappings' => '\HuaweiCloud\SDK\CloudTable\V3\Model\BackupDatabaseMapping[]'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * clusterId  **参数解释**：恢复的目标集群ID。 **约束限制**：可选。不传时恢复到路径参数指定的集群；传入其他集群时，目标集群须处于 ACTIVE 状态、引擎与版本同备份一致，且调用方须具备该集群的操作权限。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及，缺省为路径参数中的集群。
    * databaseMappings  **参数解释**：库表恢复映射列表。 **约束限制**：可选。不传时按备份内的库表全量恢复；传入时每个源库必须在备份中存在，每个源表必须在该库的备份对象中存在； 一次恢复的库数、单库表数分别受集群配置 backupMaxDatabasesSize（默认 2000）与 backupMaxTablesSize（默认 5000）约束。 **取值范围**：数组元素个数 0-2000。 **默认取值**：不涉及，缺省恢复备份内的全部库表。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'clusterId' => null,
        'databaseMappings' => null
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
    * clusterId  **参数解释**：恢复的目标集群ID。 **约束限制**：可选。不传时恢复到路径参数指定的集群；传入其他集群时，目标集群须处于 ACTIVE 状态、引擎与版本同备份一致，且调用方须具备该集群的操作权限。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及，缺省为路径参数中的集群。
    * databaseMappings  **参数解释**：库表恢复映射列表。 **约束限制**：可选。不传时按备份内的库表全量恢复；传入时每个源库必须在备份中存在，每个源表必须在该库的备份对象中存在； 一次恢复的库数、单库表数分别受集群配置 backupMaxDatabasesSize（默认 2000）与 backupMaxTablesSize（默认 5000）约束。 **取值范围**：数组元素个数 0-2000。 **默认取值**：不涉及，缺省恢复备份内的全部库表。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'clusterId' => 'cluster_id',
            'databaseMappings' => 'database_mappings'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * clusterId  **参数解释**：恢复的目标集群ID。 **约束限制**：可选。不传时恢复到路径参数指定的集群；传入其他集群时，目标集群须处于 ACTIVE 状态、引擎与版本同备份一致，且调用方须具备该集群的操作权限。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及，缺省为路径参数中的集群。
    * databaseMappings  **参数解释**：库表恢复映射列表。 **约束限制**：可选。不传时按备份内的库表全量恢复；传入时每个源库必须在备份中存在，每个源表必须在该库的备份对象中存在； 一次恢复的库数、单库表数分别受集群配置 backupMaxDatabasesSize（默认 2000）与 backupMaxTablesSize（默认 5000）约束。 **取值范围**：数组元素个数 0-2000。 **默认取值**：不涉及，缺省恢复备份内的全部库表。
    *
    * @var string[]
    */
    protected static $setters = [
            'clusterId' => 'setClusterId',
            'databaseMappings' => 'setDatabaseMappings'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * clusterId  **参数解释**：恢复的目标集群ID。 **约束限制**：可选。不传时恢复到路径参数指定的集群；传入其他集群时，目标集群须处于 ACTIVE 状态、引擎与版本同备份一致，且调用方须具备该集群的操作权限。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及，缺省为路径参数中的集群。
    * databaseMappings  **参数解释**：库表恢复映射列表。 **约束限制**：可选。不传时按备份内的库表全量恢复；传入时每个源库必须在备份中存在，每个源表必须在该库的备份对象中存在； 一次恢复的库数、单库表数分别受集群配置 backupMaxDatabasesSize（默认 2000）与 backupMaxTablesSize（默认 5000）约束。 **取值范围**：数组元素个数 0-2000。 **默认取值**：不涉及，缺省恢复备份内的全部库表。
    *
    * @var string[]
    */
    protected static $getters = [
            'clusterId' => 'getClusterId',
            'databaseMappings' => 'getDatabaseMappings'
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
        $this->container['clusterId'] = isset($data['clusterId']) ? $data['clusterId'] : null;
        $this->container['databaseMappings'] = isset($data['databaseMappings']) ? $data['databaseMappings'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
            if (!is_null($this->container['clusterId']) && (mb_strlen($this->container['clusterId']) > 64)) {
                $invalidProperties[] = "invalid value for 'clusterId', the character length must be smaller than or equal to 64.";
            }
            if (!is_null($this->container['clusterId']) && (mb_strlen($this->container['clusterId']) < 1)) {
                $invalidProperties[] = "invalid value for 'clusterId', the character length must be bigger than or equal to 1.";
            }
            if (!is_null($this->container['clusterId']) && !preg_match("/^[a-zA-Z0-9_-]{0,255}$/", $this->container['clusterId'])) {
                $invalidProperties[] = "invalid value for 'clusterId', must be conform to the pattern /^[a-zA-Z0-9_-]{0,255}$/.";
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
    * Gets clusterId
    *  **参数解释**：恢复的目标集群ID。 **约束限制**：可选。不传时恢复到路径参数指定的集群；传入其他集群时，目标集群须处于 ACTIVE 状态、引擎与版本同备份一致，且调用方须具备该集群的操作权限。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及，缺省为路径参数中的集群。
    *
    * @return string|null
    */
    public function getClusterId()
    {
        return $this->container['clusterId'];
    }

    /**
    * Sets clusterId
    *
    * @param string|null $clusterId **参数解释**：恢复的目标集群ID。 **约束限制**：可选。不传时恢复到路径参数指定的集群；传入其他集群时，目标集群须处于 ACTIVE 状态、引擎与版本同备份一致，且调用方须具备该集群的操作权限。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及，缺省为路径参数中的集群。
    *
    * @return $this
    */
    public function setClusterId($clusterId)
    {
        $this->container['clusterId'] = $clusterId;
        return $this;
    }

    /**
    * Gets databaseMappings
    *  **参数解释**：库表恢复映射列表。 **约束限制**：可选。不传时按备份内的库表全量恢复；传入时每个源库必须在备份中存在，每个源表必须在该库的备份对象中存在； 一次恢复的库数、单库表数分别受集群配置 backupMaxDatabasesSize（默认 2000）与 backupMaxTablesSize（默认 5000）约束。 **取值范围**：数组元素个数 0-2000。 **默认取值**：不涉及，缺省恢复备份内的全部库表。
    *
    * @return \HuaweiCloud\SDK\CloudTable\V3\Model\BackupDatabaseMapping[]|null
    */
    public function getDatabaseMappings()
    {
        return $this->container['databaseMappings'];
    }

    /**
    * Sets databaseMappings
    *
    * @param \HuaweiCloud\SDK\CloudTable\V3\Model\BackupDatabaseMapping[]|null $databaseMappings **参数解释**：库表恢复映射列表。 **约束限制**：可选。不传时按备份内的库表全量恢复；传入时每个源库必须在备份中存在，每个源表必须在该库的备份对象中存在； 一次恢复的库数、单库表数分别受集群配置 backupMaxDatabasesSize（默认 2000）与 backupMaxTablesSize（默认 5000）约束。 **取值范围**：数组元素个数 0-2000。 **默认取值**：不涉及，缺省恢复备份内的全部库表。
    *
    * @return $this
    */
    public function setDatabaseMappings($databaseMappings)
    {
        $this->container['databaseMappings'] = $databaseMappings;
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

