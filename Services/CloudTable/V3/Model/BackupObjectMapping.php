<?php

namespace HuaweiCloud\SDK\CloudTable\V3\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class BackupObjectMapping implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'BackupObjectMapping';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * objectType  **参数解释**：对象类型。 **约束限制**：必选。当前恢复只支持表级映射，取值固定为 TABLE。 **取值范围**：TABLE。 **默认取值**：不涉及。
    * objectName  **参数解释**：源表名，即备份中的原始名称。 **约束限制**：必选。必须存在于来源数据库的备份对象集合中，否则返回参数错误。 **取值范围**：长度 1-1024 个字符，不得包含空字符与反引号。 **默认取值**：不涉及。
    * targetName  **参数解释**：恢复后的目标表名。 **约束限制**：可选。为空时沿用源表名；非空时在目标数据库中建同名新表。 **取值范围**：长度 1-1024 个字符，不得包含空字符与反引号。 **默认取值**：不涉及，缺省使用源表名。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'objectType' => 'string',
            'objectName' => 'string',
            'targetName' => 'string'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * objectType  **参数解释**：对象类型。 **约束限制**：必选。当前恢复只支持表级映射，取值固定为 TABLE。 **取值范围**：TABLE。 **默认取值**：不涉及。
    * objectName  **参数解释**：源表名，即备份中的原始名称。 **约束限制**：必选。必须存在于来源数据库的备份对象集合中，否则返回参数错误。 **取值范围**：长度 1-1024 个字符，不得包含空字符与反引号。 **默认取值**：不涉及。
    * targetName  **参数解释**：恢复后的目标表名。 **约束限制**：可选。为空时沿用源表名；非空时在目标数据库中建同名新表。 **取值范围**：长度 1-1024 个字符，不得包含空字符与反引号。 **默认取值**：不涉及，缺省使用源表名。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'objectType' => null,
        'objectName' => null,
        'targetName' => null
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
    * objectType  **参数解释**：对象类型。 **约束限制**：必选。当前恢复只支持表级映射，取值固定为 TABLE。 **取值范围**：TABLE。 **默认取值**：不涉及。
    * objectName  **参数解释**：源表名，即备份中的原始名称。 **约束限制**：必选。必须存在于来源数据库的备份对象集合中，否则返回参数错误。 **取值范围**：长度 1-1024 个字符，不得包含空字符与反引号。 **默认取值**：不涉及。
    * targetName  **参数解释**：恢复后的目标表名。 **约束限制**：可选。为空时沿用源表名；非空时在目标数据库中建同名新表。 **取值范围**：长度 1-1024 个字符，不得包含空字符与反引号。 **默认取值**：不涉及，缺省使用源表名。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'objectType' => 'object_type',
            'objectName' => 'object_name',
            'targetName' => 'target_name'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * objectType  **参数解释**：对象类型。 **约束限制**：必选。当前恢复只支持表级映射，取值固定为 TABLE。 **取值范围**：TABLE。 **默认取值**：不涉及。
    * objectName  **参数解释**：源表名，即备份中的原始名称。 **约束限制**：必选。必须存在于来源数据库的备份对象集合中，否则返回参数错误。 **取值范围**：长度 1-1024 个字符，不得包含空字符与反引号。 **默认取值**：不涉及。
    * targetName  **参数解释**：恢复后的目标表名。 **约束限制**：可选。为空时沿用源表名；非空时在目标数据库中建同名新表。 **取值范围**：长度 1-1024 个字符，不得包含空字符与反引号。 **默认取值**：不涉及，缺省使用源表名。
    *
    * @var string[]
    */
    protected static $setters = [
            'objectType' => 'setObjectType',
            'objectName' => 'setObjectName',
            'targetName' => 'setTargetName'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * objectType  **参数解释**：对象类型。 **约束限制**：必选。当前恢复只支持表级映射，取值固定为 TABLE。 **取值范围**：TABLE。 **默认取值**：不涉及。
    * objectName  **参数解释**：源表名，即备份中的原始名称。 **约束限制**：必选。必须存在于来源数据库的备份对象集合中，否则返回参数错误。 **取值范围**：长度 1-1024 个字符，不得包含空字符与反引号。 **默认取值**：不涉及。
    * targetName  **参数解释**：恢复后的目标表名。 **约束限制**：可选。为空时沿用源表名；非空时在目标数据库中建同名新表。 **取值范围**：长度 1-1024 个字符，不得包含空字符与反引号。 **默认取值**：不涉及，缺省使用源表名。
    *
    * @var string[]
    */
    protected static $getters = [
            'objectType' => 'getObjectType',
            'objectName' => 'getObjectName',
            'targetName' => 'getTargetName'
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
    const OBJECT_TYPE_TABLE = 'TABLE';
    

    /**
    * Gets allowable values of the enum
    *
    * @return string[]
    */
    public function getObjectTypeAllowableValues()
    {
        return [
            self::OBJECT_TYPE_TABLE,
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
        $this->container['objectType'] = isset($data['objectType']) ? $data['objectType'] : null;
        $this->container['objectName'] = isset($data['objectName']) ? $data['objectName'] : null;
        $this->container['targetName'] = isset($data['targetName']) ? $data['targetName'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['objectType'] === null) {
            $invalidProperties[] = "'objectType' can't be null";
        }
            $allowedValues = $this->getObjectTypeAllowableValues();
                if (!is_null($this->container['objectType']) && !in_array($this->container['objectType'], $allowedValues, true)) {
                $invalidProperties[] = sprintf(
                "invalid value for 'objectType', must be one of '%s'",
                implode("', '", $allowedValues)
                );
            }

        if ($this->container['objectName'] === null) {
            $invalidProperties[] = "'objectName' can't be null";
        }
            if ((mb_strlen($this->container['objectName']) > 1024)) {
                $invalidProperties[] = "invalid value for 'objectName', the character length must be smaller than or equal to 1024.";
            }
            if ((mb_strlen($this->container['objectName']) < 1)) {
                $invalidProperties[] = "invalid value for 'objectName', the character length must be bigger than or equal to 1.";
            }
            if (!preg_match("/^[^\\x00`]{1,1024}$/", $this->container['objectName'])) {
                $invalidProperties[] = "invalid value for 'objectName', must be conform to the pattern /^[^\\x00`]{1,1024}$/.";
            }
            if (!is_null($this->container['targetName']) && (mb_strlen($this->container['targetName']) > 1024)) {
                $invalidProperties[] = "invalid value for 'targetName', the character length must be smaller than or equal to 1024.";
            }
            if (!is_null($this->container['targetName']) && (mb_strlen($this->container['targetName']) < 1)) {
                $invalidProperties[] = "invalid value for 'targetName', the character length must be bigger than or equal to 1.";
            }
            if (!is_null($this->container['targetName']) && !preg_match("/^[^\\x00`]{1,1024}$/", $this->container['targetName'])) {
                $invalidProperties[] = "invalid value for 'targetName', must be conform to the pattern /^[^\\x00`]{1,1024}$/.";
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
    * Gets objectType
    *  **参数解释**：对象类型。 **约束限制**：必选。当前恢复只支持表级映射，取值固定为 TABLE。 **取值范围**：TABLE。 **默认取值**：不涉及。
    *
    * @return string
    */
    public function getObjectType()
    {
        return $this->container['objectType'];
    }

    /**
    * Sets objectType
    *
    * @param string $objectType **参数解释**：对象类型。 **约束限制**：必选。当前恢复只支持表级映射，取值固定为 TABLE。 **取值范围**：TABLE。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setObjectType($objectType)
    {
        $this->container['objectType'] = $objectType;
        return $this;
    }

    /**
    * Gets objectName
    *  **参数解释**：源表名，即备份中的原始名称。 **约束限制**：必选。必须存在于来源数据库的备份对象集合中，否则返回参数错误。 **取值范围**：长度 1-1024 个字符，不得包含空字符与反引号。 **默认取值**：不涉及。
    *
    * @return string
    */
    public function getObjectName()
    {
        return $this->container['objectName'];
    }

    /**
    * Sets objectName
    *
    * @param string $objectName **参数解释**：源表名，即备份中的原始名称。 **约束限制**：必选。必须存在于来源数据库的备份对象集合中，否则返回参数错误。 **取值范围**：长度 1-1024 个字符，不得包含空字符与反引号。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setObjectName($objectName)
    {
        $this->container['objectName'] = $objectName;
        return $this;
    }

    /**
    * Gets targetName
    *  **参数解释**：恢复后的目标表名。 **约束限制**：可选。为空时沿用源表名；非空时在目标数据库中建同名新表。 **取值范围**：长度 1-1024 个字符，不得包含空字符与反引号。 **默认取值**：不涉及，缺省使用源表名。
    *
    * @return string|null
    */
    public function getTargetName()
    {
        return $this->container['targetName'];
    }

    /**
    * Sets targetName
    *
    * @param string|null $targetName **参数解释**：恢复后的目标表名。 **约束限制**：可选。为空时沿用源表名；非空时在目标数据库中建同名新表。 **取值范围**：长度 1-1024 个字符，不得包含空字符与反引号。 **默认取值**：不涉及，缺省使用源表名。
    *
    * @return $this
    */
    public function setTargetName($targetName)
    {
        $this->container['targetName'] = $targetName;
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

