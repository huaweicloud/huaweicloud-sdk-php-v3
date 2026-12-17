<?php

namespace HuaweiCloud\SDK\CloudTable\V3\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class Datastore implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'Datastore';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * version  **参数解释**：内核引擎版本号。 **约束限制**：必选，不允许空白；须为所选引擎在版本清单中可用的版本。 **取值范围**：长度 1-255 个字符，只允许字母、数字、点、下划线和连字符。 **默认取值**：不涉及。
    * type  **参数解释**：集群数据库类型。 **约束限制**：必选，不允许空白；决定 feature_map 与 cluster_instance_info 中可用的属性与角色。 **取值范围**：hbase、doris、clickhouse、starrocks。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'version' => 'string',
            'type' => 'string'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * version  **参数解释**：内核引擎版本号。 **约束限制**：必选，不允许空白；须为所选引擎在版本清单中可用的版本。 **取值范围**：长度 1-255 个字符，只允许字母、数字、点、下划线和连字符。 **默认取值**：不涉及。
    * type  **参数解释**：集群数据库类型。 **约束限制**：必选，不允许空白；决定 feature_map 与 cluster_instance_info 中可用的属性与角色。 **取值范围**：hbase、doris、clickhouse、starrocks。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'version' => null,
        'type' => null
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
    * version  **参数解释**：内核引擎版本号。 **约束限制**：必选，不允许空白；须为所选引擎在版本清单中可用的版本。 **取值范围**：长度 1-255 个字符，只允许字母、数字、点、下划线和连字符。 **默认取值**：不涉及。
    * type  **参数解释**：集群数据库类型。 **约束限制**：必选，不允许空白；决定 feature_map 与 cluster_instance_info 中可用的属性与角色。 **取值范围**：hbase、doris、clickhouse、starrocks。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'version' => 'version',
            'type' => 'type'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * version  **参数解释**：内核引擎版本号。 **约束限制**：必选，不允许空白；须为所选引擎在版本清单中可用的版本。 **取值范围**：长度 1-255 个字符，只允许字母、数字、点、下划线和连字符。 **默认取值**：不涉及。
    * type  **参数解释**：集群数据库类型。 **约束限制**：必选，不允许空白；决定 feature_map 与 cluster_instance_info 中可用的属性与角色。 **取值范围**：hbase、doris、clickhouse、starrocks。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $setters = [
            'version' => 'setVersion',
            'type' => 'setType'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * version  **参数解释**：内核引擎版本号。 **约束限制**：必选，不允许空白；须为所选引擎在版本清单中可用的版本。 **取值范围**：长度 1-255 个字符，只允许字母、数字、点、下划线和连字符。 **默认取值**：不涉及。
    * type  **参数解释**：集群数据库类型。 **约束限制**：必选，不允许空白；决定 feature_map 与 cluster_instance_info 中可用的属性与角色。 **取值范围**：hbase、doris、clickhouse、starrocks。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $getters = [
            'version' => 'getVersion',
            'type' => 'getType'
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
    const TYPE_DORIS = 'doris';
    const TYPE_HBASE = 'hbase';
    const TYPE_CLICKHOUSE = 'clickhouse';
    const TYPE_STARROCKS = 'starrocks';
    

    /**
    * Gets allowable values of the enum
    *
    * @return string[]
    */
    public function getTypeAllowableValues()
    {
        return [
            self::TYPE_DORIS,
            self::TYPE_HBASE,
            self::TYPE_CLICKHOUSE,
            self::TYPE_STARROCKS,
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
        $this->container['version'] = isset($data['version']) ? $data['version'] : null;
        $this->container['type'] = isset($data['type']) ? $data['type'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['version'] === null) {
            $invalidProperties[] = "'version' can't be null";
        }
            if ((mb_strlen($this->container['version']) > 255)) {
                $invalidProperties[] = "invalid value for 'version', the character length must be smaller than or equal to 255.";
            }
            if ((mb_strlen($this->container['version']) < 1)) {
                $invalidProperties[] = "invalid value for 'version', the character length must be bigger than or equal to 1.";
            }
            if (!preg_match("/^[a-zA-Z0-9-._]{0,64}$/", $this->container['version'])) {
                $invalidProperties[] = "invalid value for 'version', must be conform to the pattern /^[a-zA-Z0-9-._]{0,64}$/.";
            }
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
    * Gets version
    *  **参数解释**：内核引擎版本号。 **约束限制**：必选，不允许空白；须为所选引擎在版本清单中可用的版本。 **取值范围**：长度 1-255 个字符，只允许字母、数字、点、下划线和连字符。 **默认取值**：不涉及。
    *
    * @return string
    */
    public function getVersion()
    {
        return $this->container['version'];
    }

    /**
    * Sets version
    *
    * @param string $version **参数解释**：内核引擎版本号。 **约束限制**：必选，不允许空白；须为所选引擎在版本清单中可用的版本。 **取值范围**：长度 1-255 个字符，只允许字母、数字、点、下划线和连字符。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setVersion($version)
    {
        $this->container['version'] = $version;
        return $this;
    }

    /**
    * Gets type
    *  **参数解释**：集群数据库类型。 **约束限制**：必选，不允许空白；决定 feature_map 与 cluster_instance_info 中可用的属性与角色。 **取值范围**：hbase、doris、clickhouse、starrocks。 **默认取值**：不涉及。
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
    * @param string $type **参数解释**：集群数据库类型。 **约束限制**：必选，不允许空白；决定 feature_map 与 cluster_instance_info 中可用的属性与角色。 **取值范围**：hbase、doris、clickhouse、starrocks。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setType($type)
    {
        $this->container['type'] = $type;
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

