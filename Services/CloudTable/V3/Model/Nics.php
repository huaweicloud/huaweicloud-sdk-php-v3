<?php

namespace HuaweiCloud\SDK\CloudTable\V3\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class Nics implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'Nics';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * netId  **参数解释**：子网ID。 **约束限制**：必选，不允许空白；须为 UUID，且子网 CIDR 需落在所选 VPC 内。 **取值范围**：UUID 字符串。 **默认取值**：不涉及。
    * securityGroupId  **参数解释**：安全组ID。 **约束限制**：必选，不允许空白；须为 UUID。 **取值范围**：UUID 字符串。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'netId' => 'string',
            'securityGroupId' => 'string'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * netId  **参数解释**：子网ID。 **约束限制**：必选，不允许空白；须为 UUID，且子网 CIDR 需落在所选 VPC 内。 **取值范围**：UUID 字符串。 **默认取值**：不涉及。
    * securityGroupId  **参数解释**：安全组ID。 **约束限制**：必选，不允许空白；须为 UUID。 **取值范围**：UUID 字符串。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'netId' => null,
        'securityGroupId' => null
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
    * netId  **参数解释**：子网ID。 **约束限制**：必选，不允许空白；须为 UUID，且子网 CIDR 需落在所选 VPC 内。 **取值范围**：UUID 字符串。 **默认取值**：不涉及。
    * securityGroupId  **参数解释**：安全组ID。 **约束限制**：必选，不允许空白；须为 UUID。 **取值范围**：UUID 字符串。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'netId' => 'net_id',
            'securityGroupId' => 'security_group_id'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * netId  **参数解释**：子网ID。 **约束限制**：必选，不允许空白；须为 UUID，且子网 CIDR 需落在所选 VPC 内。 **取值范围**：UUID 字符串。 **默认取值**：不涉及。
    * securityGroupId  **参数解释**：安全组ID。 **约束限制**：必选，不允许空白；须为 UUID。 **取值范围**：UUID 字符串。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $setters = [
            'netId' => 'setNetId',
            'securityGroupId' => 'setSecurityGroupId'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * netId  **参数解释**：子网ID。 **约束限制**：必选，不允许空白；须为 UUID，且子网 CIDR 需落在所选 VPC 内。 **取值范围**：UUID 字符串。 **默认取值**：不涉及。
    * securityGroupId  **参数解释**：安全组ID。 **约束限制**：必选，不允许空白；须为 UUID。 **取值范围**：UUID 字符串。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $getters = [
            'netId' => 'getNetId',
            'securityGroupId' => 'getSecurityGroupId'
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
        $this->container['netId'] = isset($data['netId']) ? $data['netId'] : null;
        $this->container['securityGroupId'] = isset($data['securityGroupId']) ? $data['securityGroupId'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['netId'] === null) {
            $invalidProperties[] = "'netId' can't be null";
        }
            if ((mb_strlen($this->container['netId']) > 64)) {
                $invalidProperties[] = "invalid value for 'netId', the character length must be smaller than or equal to 64.";
            }
            if ((mb_strlen($this->container['netId']) < 1)) {
                $invalidProperties[] = "invalid value for 'netId', the character length must be bigger than or equal to 1.";
            }
            if (!preg_match("/^[a-zA-Z0-9_-]{0,255}$/", $this->container['netId'])) {
                $invalidProperties[] = "invalid value for 'netId', must be conform to the pattern /^[a-zA-Z0-9_-]{0,255}$/.";
            }
        if ($this->container['securityGroupId'] === null) {
            $invalidProperties[] = "'securityGroupId' can't be null";
        }
            if ((mb_strlen($this->container['securityGroupId']) > 64)) {
                $invalidProperties[] = "invalid value for 'securityGroupId', the character length must be smaller than or equal to 64.";
            }
            if ((mb_strlen($this->container['securityGroupId']) < 1)) {
                $invalidProperties[] = "invalid value for 'securityGroupId', the character length must be bigger than or equal to 1.";
            }
            if (!preg_match("/^[a-zA-Z0-9_-]{0,255}$/", $this->container['securityGroupId'])) {
                $invalidProperties[] = "invalid value for 'securityGroupId', must be conform to the pattern /^[a-zA-Z0-9_-]{0,255}$/.";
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
    * Gets netId
    *  **参数解释**：子网ID。 **约束限制**：必选，不允许空白；须为 UUID，且子网 CIDR 需落在所选 VPC 内。 **取值范围**：UUID 字符串。 **默认取值**：不涉及。
    *
    * @return string
    */
    public function getNetId()
    {
        return $this->container['netId'];
    }

    /**
    * Sets netId
    *
    * @param string $netId **参数解释**：子网ID。 **约束限制**：必选，不允许空白；须为 UUID，且子网 CIDR 需落在所选 VPC 内。 **取值范围**：UUID 字符串。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setNetId($netId)
    {
        $this->container['netId'] = $netId;
        return $this;
    }

    /**
    * Gets securityGroupId
    *  **参数解释**：安全组ID。 **约束限制**：必选，不允许空白；须为 UUID。 **取值范围**：UUID 字符串。 **默认取值**：不涉及。
    *
    * @return string
    */
    public function getSecurityGroupId()
    {
        return $this->container['securityGroupId'];
    }

    /**
    * Sets securityGroupId
    *
    * @param string $securityGroupId **参数解释**：安全组ID。 **约束限制**：必选，不允许空白；须为 UUID。 **取值范围**：UUID 字符串。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setSecurityGroupId($securityGroupId)
    {
        $this->container['securityGroupId'] = $securityGroupId;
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

