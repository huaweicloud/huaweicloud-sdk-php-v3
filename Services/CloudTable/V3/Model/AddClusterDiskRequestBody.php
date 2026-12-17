<?php

namespace HuaweiCloud\SDK\CloudTable\V3\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class AddClusterDiskRequestBody implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'AddClusterDiskRequestBody';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * instanceType  **参数解释**：增加磁盘的节点类型。 **约束限制**：必填；当前仅 StarRocks 集群支持增加磁盘，只能指定 backend。 **取值范围**：backend。 **默认取值**：不涉及。
    * diskNum  **参数解释**：增加后的磁盘总数。 **约束限制**：必填，必须大于当前磁盘数；单节点磁盘总数不超过 10 块，且新增磁盘数量不能超过账号云硬盘配额的可用量。 **取值范围**：1-10，实际取值受当前磁盘数与云硬盘配额约束。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'instanceType' => 'string',
            'diskNum' => 'int'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * instanceType  **参数解释**：增加磁盘的节点类型。 **约束限制**：必填；当前仅 StarRocks 集群支持增加磁盘，只能指定 backend。 **取值范围**：backend。 **默认取值**：不涉及。
    * diskNum  **参数解释**：增加后的磁盘总数。 **约束限制**：必填，必须大于当前磁盘数；单节点磁盘总数不超过 10 块，且新增磁盘数量不能超过账号云硬盘配额的可用量。 **取值范围**：1-10，实际取值受当前磁盘数与云硬盘配额约束。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'instanceType' => null,
        'diskNum' => 'int32'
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
    * instanceType  **参数解释**：增加磁盘的节点类型。 **约束限制**：必填；当前仅 StarRocks 集群支持增加磁盘，只能指定 backend。 **取值范围**：backend。 **默认取值**：不涉及。
    * diskNum  **参数解释**：增加后的磁盘总数。 **约束限制**：必填，必须大于当前磁盘数；单节点磁盘总数不超过 10 块，且新增磁盘数量不能超过账号云硬盘配额的可用量。 **取值范围**：1-10，实际取值受当前磁盘数与云硬盘配额约束。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'instanceType' => 'instance_type',
            'diskNum' => 'disk_num'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * instanceType  **参数解释**：增加磁盘的节点类型。 **约束限制**：必填；当前仅 StarRocks 集群支持增加磁盘，只能指定 backend。 **取值范围**：backend。 **默认取值**：不涉及。
    * diskNum  **参数解释**：增加后的磁盘总数。 **约束限制**：必填，必须大于当前磁盘数；单节点磁盘总数不超过 10 块，且新增磁盘数量不能超过账号云硬盘配额的可用量。 **取值范围**：1-10，实际取值受当前磁盘数与云硬盘配额约束。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $setters = [
            'instanceType' => 'setInstanceType',
            'diskNum' => 'setDiskNum'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * instanceType  **参数解释**：增加磁盘的节点类型。 **约束限制**：必填；当前仅 StarRocks 集群支持增加磁盘，只能指定 backend。 **取值范围**：backend。 **默认取值**：不涉及。
    * diskNum  **参数解释**：增加后的磁盘总数。 **约束限制**：必填，必须大于当前磁盘数；单节点磁盘总数不超过 10 块，且新增磁盘数量不能超过账号云硬盘配额的可用量。 **取值范围**：1-10，实际取值受当前磁盘数与云硬盘配额约束。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $getters = [
            'instanceType' => 'getInstanceType',
            'diskNum' => 'getDiskNum'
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
    const INSTANCE_TYPE_BACKEND = 'backend';
    

    /**
    * Gets allowable values of the enum
    *
    * @return string[]
    */
    public function getInstanceTypeAllowableValues()
    {
        return [
            self::INSTANCE_TYPE_BACKEND,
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
        $this->container['instanceType'] = isset($data['instanceType']) ? $data['instanceType'] : null;
        $this->container['diskNum'] = isset($data['diskNum']) ? $data['diskNum'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['instanceType'] === null) {
            $invalidProperties[] = "'instanceType' can't be null";
        }
            $allowedValues = $this->getInstanceTypeAllowableValues();
                if (!is_null($this->container['instanceType']) && !in_array($this->container['instanceType'], $allowedValues, true)) {
                $invalidProperties[] = sprintf(
                "invalid value for 'instanceType', must be one of '%s'",
                implode("', '", $allowedValues)
                );
            }

        if ($this->container['diskNum'] === null) {
            $invalidProperties[] = "'diskNum' can't be null";
        }
            if (($this->container['diskNum'] > 10)) {
                $invalidProperties[] = "invalid value for 'diskNum', must be smaller than or equal to 10.";
            }
            if (($this->container['diskNum'] < 1)) {
                $invalidProperties[] = "invalid value for 'diskNum', must be bigger than or equal to 1.";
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
    * Gets instanceType
    *  **参数解释**：增加磁盘的节点类型。 **约束限制**：必填；当前仅 StarRocks 集群支持增加磁盘，只能指定 backend。 **取值范围**：backend。 **默认取值**：不涉及。
    *
    * @return string
    */
    public function getInstanceType()
    {
        return $this->container['instanceType'];
    }

    /**
    * Sets instanceType
    *
    * @param string $instanceType **参数解释**：增加磁盘的节点类型。 **约束限制**：必填；当前仅 StarRocks 集群支持增加磁盘，只能指定 backend。 **取值范围**：backend。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setInstanceType($instanceType)
    {
        $this->container['instanceType'] = $instanceType;
        return $this;
    }

    /**
    * Gets diskNum
    *  **参数解释**：增加后的磁盘总数。 **约束限制**：必填，必须大于当前磁盘数；单节点磁盘总数不超过 10 块，且新增磁盘数量不能超过账号云硬盘配额的可用量。 **取值范围**：1-10，实际取值受当前磁盘数与云硬盘配额约束。 **默认取值**：不涉及。
    *
    * @return int
    */
    public function getDiskNum()
    {
        return $this->container['diskNum'];
    }

    /**
    * Sets diskNum
    *
    * @param int $diskNum **参数解释**：增加后的磁盘总数。 **约束限制**：必填，必须大于当前磁盘数；单节点磁盘总数不超过 10 块，且新增磁盘数量不能超过账号云硬盘配额的可用量。 **取值范围**：1-10，实际取值受当前磁盘数与云硬盘配额约束。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setDiskNum($diskNum)
    {
        $this->container['diskNum'] = $diskNum;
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

