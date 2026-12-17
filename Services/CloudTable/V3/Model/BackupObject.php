<?php

namespace HuaweiCloud\SDK\CloudTable\V3\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class BackupObject implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'BackupObject';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * objectType  **参数解释**：备份对象类型。 **约束限制**：必选。当前只支持表级备份对象，固定取 TABLE。 **取值范围**：TABLE。 **默认取值**：不涉及。
    * objectName  **参数解释**：备份对象名称，即表名。 **约束限制**：必选，须为集群中实际存在的表名。 **取值范围**：长度 1-128 个字符。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'objectType' => 'string',
            'objectName' => 'string'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * objectType  **参数解释**：备份对象类型。 **约束限制**：必选。当前只支持表级备份对象，固定取 TABLE。 **取值范围**：TABLE。 **默认取值**：不涉及。
    * objectName  **参数解释**：备份对象名称，即表名。 **约束限制**：必选，须为集群中实际存在的表名。 **取值范围**：长度 1-128 个字符。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'objectType' => null,
        'objectName' => null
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
    * objectType  **参数解释**：备份对象类型。 **约束限制**：必选。当前只支持表级备份对象，固定取 TABLE。 **取值范围**：TABLE。 **默认取值**：不涉及。
    * objectName  **参数解释**：备份对象名称，即表名。 **约束限制**：必选，须为集群中实际存在的表名。 **取值范围**：长度 1-128 个字符。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'objectType' => 'object_type',
            'objectName' => 'object_name'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * objectType  **参数解释**：备份对象类型。 **约束限制**：必选。当前只支持表级备份对象，固定取 TABLE。 **取值范围**：TABLE。 **默认取值**：不涉及。
    * objectName  **参数解释**：备份对象名称，即表名。 **约束限制**：必选，须为集群中实际存在的表名。 **取值范围**：长度 1-128 个字符。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $setters = [
            'objectType' => 'setObjectType',
            'objectName' => 'setObjectName'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * objectType  **参数解释**：备份对象类型。 **约束限制**：必选。当前只支持表级备份对象，固定取 TABLE。 **取值范围**：TABLE。 **默认取值**：不涉及。
    * objectName  **参数解释**：备份对象名称，即表名。 **约束限制**：必选，须为集群中实际存在的表名。 **取值范围**：长度 1-128 个字符。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $getters = [
            'objectType' => 'getObjectType',
            'objectName' => 'getObjectName'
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
            if ((mb_strlen($this->container['objectName']) > 128)) {
                $invalidProperties[] = "invalid value for 'objectName', the character length must be smaller than or equal to 128.";
            }
            if ((mb_strlen($this->container['objectName']) < 1)) {
                $invalidProperties[] = "invalid value for 'objectName', the character length must be bigger than or equal to 1.";
            }
            if (!preg_match("/^[a-zA-Z0-9\\u4e00-\\u9fa5_.+= :@!#-]{0,255}$/", $this->container['objectName'])) {
                $invalidProperties[] = "invalid value for 'objectName', must be conform to the pattern /^[a-zA-Z0-9\\u4e00-\\u9fa5_.+= :@!#-]{0,255}$/.";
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
    *  **参数解释**：备份对象类型。 **约束限制**：必选。当前只支持表级备份对象，固定取 TABLE。 **取值范围**：TABLE。 **默认取值**：不涉及。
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
    * @param string $objectType **参数解释**：备份对象类型。 **约束限制**：必选。当前只支持表级备份对象，固定取 TABLE。 **取值范围**：TABLE。 **默认取值**：不涉及。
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
    *  **参数解释**：备份对象名称，即表名。 **约束限制**：必选，须为集群中实际存在的表名。 **取值范围**：长度 1-128 个字符。 **默认取值**：不涉及。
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
    * @param string $objectName **参数解释**：备份对象名称，即表名。 **约束限制**：必选，须为集群中实际存在的表名。 **取值范围**：长度 1-128 个字符。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setObjectName($objectName)
    {
        $this->container['objectName'] = $objectName;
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

