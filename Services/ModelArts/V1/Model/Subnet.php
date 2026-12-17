<?php

namespace HuaweiCloud\SDK\ModelArts\V1\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class Subnet implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'Subnet';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * cidr  **参数解释**：子网的cidr。 **约束限制**：子网cidr必须包含在网络cidr或某个扩展网段内。 **取值范围**：不涉及。
    * name  **参数解释**：子网的名称。 **约束限制**：只能包含4-64个字符，以小写字母或数字开头，可包含中划线，不能以中划线结尾。 **取值范围**：不涉及。
    * type  **参数解释**：子网类型。 **取值范围**：可选值如下： - 空：普通子网 - baremetal-dedicated：裸金属专用子网 - clouddcn：CloudDCN子网
    * remark  **参数解释**：子网的备注信息，用于描述子网的使用场景。 **取值范围**：不涉及。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'cidr' => 'string',
            'name' => 'string',
            'type' => 'string',
            'remark' => 'string'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * cidr  **参数解释**：子网的cidr。 **约束限制**：子网cidr必须包含在网络cidr或某个扩展网段内。 **取值范围**：不涉及。
    * name  **参数解释**：子网的名称。 **约束限制**：只能包含4-64个字符，以小写字母或数字开头，可包含中划线，不能以中划线结尾。 **取值范围**：不涉及。
    * type  **参数解释**：子网类型。 **取值范围**：可选值如下： - 空：普通子网 - baremetal-dedicated：裸金属专用子网 - clouddcn：CloudDCN子网
    * remark  **参数解释**：子网的备注信息，用于描述子网的使用场景。 **取值范围**：不涉及。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'cidr' => null,
        'name' => null,
        'type' => null,
        'remark' => null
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
    * cidr  **参数解释**：子网的cidr。 **约束限制**：子网cidr必须包含在网络cidr或某个扩展网段内。 **取值范围**：不涉及。
    * name  **参数解释**：子网的名称。 **约束限制**：只能包含4-64个字符，以小写字母或数字开头，可包含中划线，不能以中划线结尾。 **取值范围**：不涉及。
    * type  **参数解释**：子网类型。 **取值范围**：可选值如下： - 空：普通子网 - baremetal-dedicated：裸金属专用子网 - clouddcn：CloudDCN子网
    * remark  **参数解释**：子网的备注信息，用于描述子网的使用场景。 **取值范围**：不涉及。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'cidr' => 'cidr',
            'name' => 'name',
            'type' => 'type',
            'remark' => 'remark'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * cidr  **参数解释**：子网的cidr。 **约束限制**：子网cidr必须包含在网络cidr或某个扩展网段内。 **取值范围**：不涉及。
    * name  **参数解释**：子网的名称。 **约束限制**：只能包含4-64个字符，以小写字母或数字开头，可包含中划线，不能以中划线结尾。 **取值范围**：不涉及。
    * type  **参数解释**：子网类型。 **取值范围**：可选值如下： - 空：普通子网 - baremetal-dedicated：裸金属专用子网 - clouddcn：CloudDCN子网
    * remark  **参数解释**：子网的备注信息，用于描述子网的使用场景。 **取值范围**：不涉及。
    *
    * @var string[]
    */
    protected static $setters = [
            'cidr' => 'setCidr',
            'name' => 'setName',
            'type' => 'setType',
            'remark' => 'setRemark'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * cidr  **参数解释**：子网的cidr。 **约束限制**：子网cidr必须包含在网络cidr或某个扩展网段内。 **取值范围**：不涉及。
    * name  **参数解释**：子网的名称。 **约束限制**：只能包含4-64个字符，以小写字母或数字开头，可包含中划线，不能以中划线结尾。 **取值范围**：不涉及。
    * type  **参数解释**：子网类型。 **取值范围**：可选值如下： - 空：普通子网 - baremetal-dedicated：裸金属专用子网 - clouddcn：CloudDCN子网
    * remark  **参数解释**：子网的备注信息，用于描述子网的使用场景。 **取值范围**：不涉及。
    *
    * @var string[]
    */
    protected static $getters = [
            'cidr' => 'getCidr',
            'name' => 'getName',
            'type' => 'getType',
            'remark' => 'getRemark'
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
        $this->container['cidr'] = isset($data['cidr']) ? $data['cidr'] : null;
        $this->container['name'] = isset($data['name']) ? $data['name'] : null;
        $this->container['type'] = isset($data['type']) ? $data['type'] : null;
        $this->container['remark'] = isset($data['remark']) ? $data['remark'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['cidr'] === null) {
            $invalidProperties[] = "'cidr' can't be null";
        }
        if ($this->container['name'] === null) {
            $invalidProperties[] = "'name' can't be null";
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
    * Gets cidr
    *  **参数解释**：子网的cidr。 **约束限制**：子网cidr必须包含在网络cidr或某个扩展网段内。 **取值范围**：不涉及。
    *
    * @return string
    */
    public function getCidr()
    {
        return $this->container['cidr'];
    }

    /**
    * Sets cidr
    *
    * @param string $cidr **参数解释**：子网的cidr。 **约束限制**：子网cidr必须包含在网络cidr或某个扩展网段内。 **取值范围**：不涉及。
    *
    * @return $this
    */
    public function setCidr($cidr)
    {
        $this->container['cidr'] = $cidr;
        return $this;
    }

    /**
    * Gets name
    *  **参数解释**：子网的名称。 **约束限制**：只能包含4-64个字符，以小写字母或数字开头，可包含中划线，不能以中划线结尾。 **取值范围**：不涉及。
    *
    * @return string
    */
    public function getName()
    {
        return $this->container['name'];
    }

    /**
    * Sets name
    *
    * @param string $name **参数解释**：子网的名称。 **约束限制**：只能包含4-64个字符，以小写字母或数字开头，可包含中划线，不能以中划线结尾。 **取值范围**：不涉及。
    *
    * @return $this
    */
    public function setName($name)
    {
        $this->container['name'] = $name;
        return $this;
    }

    /**
    * Gets type
    *  **参数解释**：子网类型。 **取值范围**：可选值如下： - 空：普通子网 - baremetal-dedicated：裸金属专用子网 - clouddcn：CloudDCN子网
    *
    * @return string|null
    */
    public function getType()
    {
        return $this->container['type'];
    }

    /**
    * Sets type
    *
    * @param string|null $type **参数解释**：子网类型。 **取值范围**：可选值如下： - 空：普通子网 - baremetal-dedicated：裸金属专用子网 - clouddcn：CloudDCN子网
    *
    * @return $this
    */
    public function setType($type)
    {
        $this->container['type'] = $type;
        return $this;
    }

    /**
    * Gets remark
    *  **参数解释**：子网的备注信息，用于描述子网的使用场景。 **取值范围**：不涉及。
    *
    * @return string|null
    */
    public function getRemark()
    {
        return $this->container['remark'];
    }

    /**
    * Sets remark
    *
    * @param string|null $remark **参数解释**：子网的备注信息，用于描述子网的使用场景。 **取值范围**：不涉及。
    *
    * @return $this
    */
    public function setRemark($remark)
    {
        $this->container['remark'] = $remark;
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

