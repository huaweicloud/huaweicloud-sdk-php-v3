<?php

namespace HuaweiCloud\SDK\CloudTable\V3\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class UpdateClusterInfoRequestBody implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'UpdateClusterInfoRequestBody';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * sgIdList  **参数解释**：安全组ID列表。 **约束限制**：可选，修改集群信息时用于替换集群绑定的安全组。 **取值范围**：数组元素个数 0-5，每个元素为安全组ID字符串。 **默认取值**：不涉及，未传则不修改安全组。
    * clusterAlias  **参数解释**：集群别名。 **约束限制**：可选，用于替换集群展示名。 **取值范围**：长度 4-32 个字符，以字母开头，只允许字母、数字与连字符。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'sgIdList' => 'string[]',
            'clusterAlias' => 'string'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * sgIdList  **参数解释**：安全组ID列表。 **约束限制**：可选，修改集群信息时用于替换集群绑定的安全组。 **取值范围**：数组元素个数 0-5，每个元素为安全组ID字符串。 **默认取值**：不涉及，未传则不修改安全组。
    * clusterAlias  **参数解释**：集群别名。 **约束限制**：可选，用于替换集群展示名。 **取值范围**：长度 4-32 个字符，以字母开头，只允许字母、数字与连字符。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'sgIdList' => null,
        'clusterAlias' => null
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
    * sgIdList  **参数解释**：安全组ID列表。 **约束限制**：可选，修改集群信息时用于替换集群绑定的安全组。 **取值范围**：数组元素个数 0-5，每个元素为安全组ID字符串。 **默认取值**：不涉及，未传则不修改安全组。
    * clusterAlias  **参数解释**：集群别名。 **约束限制**：可选，用于替换集群展示名。 **取值范围**：长度 4-32 个字符，以字母开头，只允许字母、数字与连字符。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'sgIdList' => 'sg_id_list',
            'clusterAlias' => 'cluster_alias'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * sgIdList  **参数解释**：安全组ID列表。 **约束限制**：可选，修改集群信息时用于替换集群绑定的安全组。 **取值范围**：数组元素个数 0-5，每个元素为安全组ID字符串。 **默认取值**：不涉及，未传则不修改安全组。
    * clusterAlias  **参数解释**：集群别名。 **约束限制**：可选，用于替换集群展示名。 **取值范围**：长度 4-32 个字符，以字母开头，只允许字母、数字与连字符。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $setters = [
            'sgIdList' => 'setSgIdList',
            'clusterAlias' => 'setClusterAlias'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * sgIdList  **参数解释**：安全组ID列表。 **约束限制**：可选，修改集群信息时用于替换集群绑定的安全组。 **取值范围**：数组元素个数 0-5，每个元素为安全组ID字符串。 **默认取值**：不涉及，未传则不修改安全组。
    * clusterAlias  **参数解释**：集群别名。 **约束限制**：可选，用于替换集群展示名。 **取值范围**：长度 4-32 个字符，以字母开头，只允许字母、数字与连字符。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $getters = [
            'sgIdList' => 'getSgIdList',
            'clusterAlias' => 'getClusterAlias'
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
        $this->container['sgIdList'] = isset($data['sgIdList']) ? $data['sgIdList'] : null;
        $this->container['clusterAlias'] = isset($data['clusterAlias']) ? $data['clusterAlias'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
            if (!is_null($this->container['clusterAlias']) && (mb_strlen($this->container['clusterAlias']) > 32)) {
                $invalidProperties[] = "invalid value for 'clusterAlias', the character length must be smaller than or equal to 32.";
            }
            if (!is_null($this->container['clusterAlias']) && (mb_strlen($this->container['clusterAlias']) < 4)) {
                $invalidProperties[] = "invalid value for 'clusterAlias', the character length must be bigger than or equal to 4.";
            }
            if (!is_null($this->container['clusterAlias']) && !preg_match("/^[a-zA-Z][a-zA-Z0-9-]{3,31}$/", $this->container['clusterAlias'])) {
                $invalidProperties[] = "invalid value for 'clusterAlias', must be conform to the pattern /^[a-zA-Z][a-zA-Z0-9-]{3,31}$/.";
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
    * Gets sgIdList
    *  **参数解释**：安全组ID列表。 **约束限制**：可选，修改集群信息时用于替换集群绑定的安全组。 **取值范围**：数组元素个数 0-5，每个元素为安全组ID字符串。 **默认取值**：不涉及，未传则不修改安全组。
    *
    * @return string[]|null
    */
    public function getSgIdList()
    {
        return $this->container['sgIdList'];
    }

    /**
    * Sets sgIdList
    *
    * @param string[]|null $sgIdList **参数解释**：安全组ID列表。 **约束限制**：可选，修改集群信息时用于替换集群绑定的安全组。 **取值范围**：数组元素个数 0-5，每个元素为安全组ID字符串。 **默认取值**：不涉及，未传则不修改安全组。
    *
    * @return $this
    */
    public function setSgIdList($sgIdList)
    {
        $this->container['sgIdList'] = $sgIdList;
        return $this;
    }

    /**
    * Gets clusterAlias
    *  **参数解释**：集群别名。 **约束限制**：可选，用于替换集群展示名。 **取值范围**：长度 4-32 个字符，以字母开头，只允许字母、数字与连字符。 **默认取值**：不涉及。
    *
    * @return string|null
    */
    public function getClusterAlias()
    {
        return $this->container['clusterAlias'];
    }

    /**
    * Sets clusterAlias
    *
    * @param string|null $clusterAlias **参数解释**：集群别名。 **约束限制**：可选，用于替换集群展示名。 **取值范围**：长度 4-32 个字符，以字母开头，只允许字母、数字与连字符。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setClusterAlias($clusterAlias)
    {
        $this->container['clusterAlias'] = $clusterAlias;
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

