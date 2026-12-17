<?php

namespace HuaweiCloud\SDK\CloudTable\V3\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class BackupDatabaseMapping implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'BackupDatabaseMapping';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * databaseName  **参数解释**：源数据库名称，恢复时按名称在备份包含的数据库中匹配。 **约束限制**：必选；必须存在于该备份的数据库集合中，否则返回参数错误。 **取值范围**：长度 1-255 个字符，须与备份中的库名完全一致。 **默认取值**：不涉及。
    * targetDatabase  **参数解释**：恢复后的目标数据库名称，用于恢复时改名。 **约束限制**：可选；为空时沿用源数据库名。 **取值范围**：长度 1-256 个字符，匹配正则 ^[a-zA-Z_][a-zA-Z0-9_~!@#$%^&<>=+-]{0,255}$。 **默认取值**：不涉及，缺省使用源数据库名。
    * objects  **参数解释**：该库内需要恢复的对象映射列表。 **约束限制**：可选；为空表示恢复该库下全部对象，非空时每个对象名必须在备份中存在。 **取值范围**：数组元素个数 0-100000，实际上限受集群配置约束，默认上限为 5000。 **默认取值**：不涉及，未传时恢复整库。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'databaseName' => 'string',
            'targetDatabase' => 'string',
            'objects' => '\HuaweiCloud\SDK\CloudTable\V3\Model\BackupObjectMapping[]'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * databaseName  **参数解释**：源数据库名称，恢复时按名称在备份包含的数据库中匹配。 **约束限制**：必选；必须存在于该备份的数据库集合中，否则返回参数错误。 **取值范围**：长度 1-255 个字符，须与备份中的库名完全一致。 **默认取值**：不涉及。
    * targetDatabase  **参数解释**：恢复后的目标数据库名称，用于恢复时改名。 **约束限制**：可选；为空时沿用源数据库名。 **取值范围**：长度 1-256 个字符，匹配正则 ^[a-zA-Z_][a-zA-Z0-9_~!@#$%^&<>=+-]{0,255}$。 **默认取值**：不涉及，缺省使用源数据库名。
    * objects  **参数解释**：该库内需要恢复的对象映射列表。 **约束限制**：可选；为空表示恢复该库下全部对象，非空时每个对象名必须在备份中存在。 **取值范围**：数组元素个数 0-100000，实际上限受集群配置约束，默认上限为 5000。 **默认取值**：不涉及，未传时恢复整库。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'databaseName' => null,
        'targetDatabase' => null,
        'objects' => null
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
    * databaseName  **参数解释**：源数据库名称，恢复时按名称在备份包含的数据库中匹配。 **约束限制**：必选；必须存在于该备份的数据库集合中，否则返回参数错误。 **取值范围**：长度 1-255 个字符，须与备份中的库名完全一致。 **默认取值**：不涉及。
    * targetDatabase  **参数解释**：恢复后的目标数据库名称，用于恢复时改名。 **约束限制**：可选；为空时沿用源数据库名。 **取值范围**：长度 1-256 个字符，匹配正则 ^[a-zA-Z_][a-zA-Z0-9_~!@#$%^&<>=+-]{0,255}$。 **默认取值**：不涉及，缺省使用源数据库名。
    * objects  **参数解释**：该库内需要恢复的对象映射列表。 **约束限制**：可选；为空表示恢复该库下全部对象，非空时每个对象名必须在备份中存在。 **取值范围**：数组元素个数 0-100000，实际上限受集群配置约束，默认上限为 5000。 **默认取值**：不涉及，未传时恢复整库。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'databaseName' => 'database_name',
            'targetDatabase' => 'target_database',
            'objects' => 'objects'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * databaseName  **参数解释**：源数据库名称，恢复时按名称在备份包含的数据库中匹配。 **约束限制**：必选；必须存在于该备份的数据库集合中，否则返回参数错误。 **取值范围**：长度 1-255 个字符，须与备份中的库名完全一致。 **默认取值**：不涉及。
    * targetDatabase  **参数解释**：恢复后的目标数据库名称，用于恢复时改名。 **约束限制**：可选；为空时沿用源数据库名。 **取值范围**：长度 1-256 个字符，匹配正则 ^[a-zA-Z_][a-zA-Z0-9_~!@#$%^&<>=+-]{0,255}$。 **默认取值**：不涉及，缺省使用源数据库名。
    * objects  **参数解释**：该库内需要恢复的对象映射列表。 **约束限制**：可选；为空表示恢复该库下全部对象，非空时每个对象名必须在备份中存在。 **取值范围**：数组元素个数 0-100000，实际上限受集群配置约束，默认上限为 5000。 **默认取值**：不涉及，未传时恢复整库。
    *
    * @var string[]
    */
    protected static $setters = [
            'databaseName' => 'setDatabaseName',
            'targetDatabase' => 'setTargetDatabase',
            'objects' => 'setObjects'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * databaseName  **参数解释**：源数据库名称，恢复时按名称在备份包含的数据库中匹配。 **约束限制**：必选；必须存在于该备份的数据库集合中，否则返回参数错误。 **取值范围**：长度 1-255 个字符，须与备份中的库名完全一致。 **默认取值**：不涉及。
    * targetDatabase  **参数解释**：恢复后的目标数据库名称，用于恢复时改名。 **约束限制**：可选；为空时沿用源数据库名。 **取值范围**：长度 1-256 个字符，匹配正则 ^[a-zA-Z_][a-zA-Z0-9_~!@#$%^&<>=+-]{0,255}$。 **默认取值**：不涉及，缺省使用源数据库名。
    * objects  **参数解释**：该库内需要恢复的对象映射列表。 **约束限制**：可选；为空表示恢复该库下全部对象，非空时每个对象名必须在备份中存在。 **取值范围**：数组元素个数 0-100000，实际上限受集群配置约束，默认上限为 5000。 **默认取值**：不涉及，未传时恢复整库。
    *
    * @var string[]
    */
    protected static $getters = [
            'databaseName' => 'getDatabaseName',
            'targetDatabase' => 'getTargetDatabase',
            'objects' => 'getObjects'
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
        $this->container['databaseName'] = isset($data['databaseName']) ? $data['databaseName'] : null;
        $this->container['targetDatabase'] = isset($data['targetDatabase']) ? $data['targetDatabase'] : null;
        $this->container['objects'] = isset($data['objects']) ? $data['objects'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['databaseName'] === null) {
            $invalidProperties[] = "'databaseName' can't be null";
        }
            if ((mb_strlen($this->container['databaseName']) > 255)) {
                $invalidProperties[] = "invalid value for 'databaseName', the character length must be smaller than or equal to 255.";
            }
            if ((mb_strlen($this->container['databaseName']) < 1)) {
                $invalidProperties[] = "invalid value for 'databaseName', the character length must be bigger than or equal to 1.";
            }
            if (!preg_match("/^[a-zA-Z_][a-zA-Z0-9_~!@#$%^&<>=+-]{0,255}$/", $this->container['databaseName'])) {
                $invalidProperties[] = "invalid value for 'databaseName', must be conform to the pattern /^[a-zA-Z_][a-zA-Z0-9_~!@#$%^&<>=+-]{0,255}$/.";
            }
            if (!is_null($this->container['targetDatabase']) && (mb_strlen($this->container['targetDatabase']) > 256)) {
                $invalidProperties[] = "invalid value for 'targetDatabase', the character length must be smaller than or equal to 256.";
            }
            if (!is_null($this->container['targetDatabase']) && (mb_strlen($this->container['targetDatabase']) < 1)) {
                $invalidProperties[] = "invalid value for 'targetDatabase', the character length must be bigger than or equal to 1.";
            }
            if (!is_null($this->container['targetDatabase']) && !preg_match("/^[a-zA-Z_][a-zA-Z0-9_~!@#$%^&<>=+-]{0,255}$/", $this->container['targetDatabase'])) {
                $invalidProperties[] = "invalid value for 'targetDatabase', must be conform to the pattern /^[a-zA-Z_][a-zA-Z0-9_~!@#$%^&<>=+-]{0,255}$/.";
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
    * Gets databaseName
    *  **参数解释**：源数据库名称，恢复时按名称在备份包含的数据库中匹配。 **约束限制**：必选；必须存在于该备份的数据库集合中，否则返回参数错误。 **取值范围**：长度 1-255 个字符，须与备份中的库名完全一致。 **默认取值**：不涉及。
    *
    * @return string
    */
    public function getDatabaseName()
    {
        return $this->container['databaseName'];
    }

    /**
    * Sets databaseName
    *
    * @param string $databaseName **参数解释**：源数据库名称，恢复时按名称在备份包含的数据库中匹配。 **约束限制**：必选；必须存在于该备份的数据库集合中，否则返回参数错误。 **取值范围**：长度 1-255 个字符，须与备份中的库名完全一致。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setDatabaseName($databaseName)
    {
        $this->container['databaseName'] = $databaseName;
        return $this;
    }

    /**
    * Gets targetDatabase
    *  **参数解释**：恢复后的目标数据库名称，用于恢复时改名。 **约束限制**：可选；为空时沿用源数据库名。 **取值范围**：长度 1-256 个字符，匹配正则 ^[a-zA-Z_][a-zA-Z0-9_~!@#$%^&<>=+-]{0,255}$。 **默认取值**：不涉及，缺省使用源数据库名。
    *
    * @return string|null
    */
    public function getTargetDatabase()
    {
        return $this->container['targetDatabase'];
    }

    /**
    * Sets targetDatabase
    *
    * @param string|null $targetDatabase **参数解释**：恢复后的目标数据库名称，用于恢复时改名。 **约束限制**：可选；为空时沿用源数据库名。 **取值范围**：长度 1-256 个字符，匹配正则 ^[a-zA-Z_][a-zA-Z0-9_~!@#$%^&<>=+-]{0,255}$。 **默认取值**：不涉及，缺省使用源数据库名。
    *
    * @return $this
    */
    public function setTargetDatabase($targetDatabase)
    {
        $this->container['targetDatabase'] = $targetDatabase;
        return $this;
    }

    /**
    * Gets objects
    *  **参数解释**：该库内需要恢复的对象映射列表。 **约束限制**：可选；为空表示恢复该库下全部对象，非空时每个对象名必须在备份中存在。 **取值范围**：数组元素个数 0-100000，实际上限受集群配置约束，默认上限为 5000。 **默认取值**：不涉及，未传时恢复整库。
    *
    * @return \HuaweiCloud\SDK\CloudTable\V3\Model\BackupObjectMapping[]|null
    */
    public function getObjects()
    {
        return $this->container['objects'];
    }

    /**
    * Sets objects
    *
    * @param \HuaweiCloud\SDK\CloudTable\V3\Model\BackupObjectMapping[]|null $objects **参数解释**：该库内需要恢复的对象映射列表。 **约束限制**：可选；为空表示恢复该库下全部对象，非空时每个对象名必须在备份中存在。 **取值范围**：数组元素个数 0-100000，实际上限受集群配置约束，默认上限为 5000。 **默认取值**：不涉及，未传时恢复整库。
    *
    * @return $this
    */
    public function setObjects($objects)
    {
        $this->container['objects'] = $objects;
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

