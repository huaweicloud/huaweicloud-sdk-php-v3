<?php

namespace HuaweiCloud\SDK\Cc\V3\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class CloudConnectionUsedSceneValue implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'CloudConnectionUsedSceneValue';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * usedScene  - 参数解释：云连接实例的使用场景，用于标识云连接实例主要服务的业务类型。 - 约束限制：不涉及。 - 取值范围：   - vpc: 虚拟私有云，用于连接VPC网络，实现跨区域VPC互联   - er: 企业路由器 - 默认取值：vpc。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'usedScene' => 'string'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * usedScene  - 参数解释：云连接实例的使用场景，用于标识云连接实例主要服务的业务类型。 - 约束限制：不涉及。 - 取值范围：   - vpc: 虚拟私有云，用于连接VPC网络，实现跨区域VPC互联   - er: 企业路由器 - 默认取值：vpc。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'usedScene' => null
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
    * usedScene  - 参数解释：云连接实例的使用场景，用于标识云连接实例主要服务的业务类型。 - 约束限制：不涉及。 - 取值范围：   - vpc: 虚拟私有云，用于连接VPC网络，实现跨区域VPC互联   - er: 企业路由器 - 默认取值：vpc。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'usedScene' => 'used_scene'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * usedScene  - 参数解释：云连接实例的使用场景，用于标识云连接实例主要服务的业务类型。 - 约束限制：不涉及。 - 取值范围：   - vpc: 虚拟私有云，用于连接VPC网络，实现跨区域VPC互联   - er: 企业路由器 - 默认取值：vpc。
    *
    * @var string[]
    */
    protected static $setters = [
            'usedScene' => 'setUsedScene'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * usedScene  - 参数解释：云连接实例的使用场景，用于标识云连接实例主要服务的业务类型。 - 约束限制：不涉及。 - 取值范围：   - vpc: 虚拟私有云，用于连接VPC网络，实现跨区域VPC互联   - er: 企业路由器 - 默认取值：vpc。
    *
    * @var string[]
    */
    protected static $getters = [
            'usedScene' => 'getUsedScene'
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
    const USED_SCENE_VPC = 'vpc';
    const USED_SCENE_ER = 'er';
    

    /**
    * Gets allowable values of the enum
    *
    * @return string[]
    */
    public function getUsedSceneAllowableValues()
    {
        return [
            self::USED_SCENE_VPC,
            self::USED_SCENE_ER,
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
        $this->container['usedScene'] = isset($data['usedScene']) ? $data['usedScene'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
            $allowedValues = $this->getUsedSceneAllowableValues();
                if (!is_null($this->container['usedScene']) && !in_array($this->container['usedScene'], $allowedValues, true)) {
                $invalidProperties[] = sprintf(
                "invalid value for 'usedScene', must be one of '%s'",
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
    * Gets usedScene
    *  - 参数解释：云连接实例的使用场景，用于标识云连接实例主要服务的业务类型。 - 约束限制：不涉及。 - 取值范围：   - vpc: 虚拟私有云，用于连接VPC网络，实现跨区域VPC互联   - er: 企业路由器 - 默认取值：vpc。
    *
    * @return string|null
    */
    public function getUsedScene()
    {
        return $this->container['usedScene'];
    }

    /**
    * Sets usedScene
    *
    * @param string|null $usedScene - 参数解释：云连接实例的使用场景，用于标识云连接实例主要服务的业务类型。 - 约束限制：不涉及。 - 取值范围：   - vpc: 虚拟私有云，用于连接VPC网络，实现跨区域VPC互联   - er: 企业路由器 - 默认取值：vpc。
    *
    * @return $this
    */
    public function setUsedScene($usedScene)
    {
        $this->container['usedScene'] = $usedScene;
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

