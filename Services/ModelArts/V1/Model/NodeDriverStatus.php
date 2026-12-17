<?php

namespace HuaweiCloud\SDK\ModelArts\V1\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class NodeDriverStatus implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'NodeDriverStatus';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * version  **参数解释**：节点上驱动的版本号。 **取值范围**：不涉及。
    * phase  **参数解释**：节点驱动的状态。 **取值范围**：可选值如下： - Pending：等待中，节点驱动等待安装。 - Running：运行中，节点驱动运行中。 - Updating：更新中，节点驱动正在安装或者升级中。 - Abnormal：异常，节点驱动异常。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'version' => 'string',
            'phase' => 'string'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * version  **参数解释**：节点上驱动的版本号。 **取值范围**：不涉及。
    * phase  **参数解释**：节点驱动的状态。 **取值范围**：可选值如下： - Pending：等待中，节点驱动等待安装。 - Running：运行中，节点驱动运行中。 - Updating：更新中，节点驱动正在安装或者升级中。 - Abnormal：异常，节点驱动异常。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'version' => null,
        'phase' => null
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
    * version  **参数解释**：节点上驱动的版本号。 **取值范围**：不涉及。
    * phase  **参数解释**：节点驱动的状态。 **取值范围**：可选值如下： - Pending：等待中，节点驱动等待安装。 - Running：运行中，节点驱动运行中。 - Updating：更新中，节点驱动正在安装或者升级中。 - Abnormal：异常，节点驱动异常。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'version' => 'version',
            'phase' => 'phase'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * version  **参数解释**：节点上驱动的版本号。 **取值范围**：不涉及。
    * phase  **参数解释**：节点驱动的状态。 **取值范围**：可选值如下： - Pending：等待中，节点驱动等待安装。 - Running：运行中，节点驱动运行中。 - Updating：更新中，节点驱动正在安装或者升级中。 - Abnormal：异常，节点驱动异常。
    *
    * @var string[]
    */
    protected static $setters = [
            'version' => 'setVersion',
            'phase' => 'setPhase'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * version  **参数解释**：节点上驱动的版本号。 **取值范围**：不涉及。
    * phase  **参数解释**：节点驱动的状态。 **取值范围**：可选值如下： - Pending：等待中，节点驱动等待安装。 - Running：运行中，节点驱动运行中。 - Updating：更新中，节点驱动正在安装或者升级中。 - Abnormal：异常，节点驱动异常。
    *
    * @var string[]
    */
    protected static $getters = [
            'version' => 'getVersion',
            'phase' => 'getPhase'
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
        $this->container['version'] = isset($data['version']) ? $data['version'] : null;
        $this->container['phase'] = isset($data['phase']) ? $data['phase'] : null;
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
        if ($this->container['phase'] === null) {
            $invalidProperties[] = "'phase' can't be null";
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
    *  **参数解释**：节点上驱动的版本号。 **取值范围**：不涉及。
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
    * @param string $version **参数解释**：节点上驱动的版本号。 **取值范围**：不涉及。
    *
    * @return $this
    */
    public function setVersion($version)
    {
        $this->container['version'] = $version;
        return $this;
    }

    /**
    * Gets phase
    *  **参数解释**：节点驱动的状态。 **取值范围**：可选值如下： - Pending：等待中，节点驱动等待安装。 - Running：运行中，节点驱动运行中。 - Updating：更新中，节点驱动正在安装或者升级中。 - Abnormal：异常，节点驱动异常。
    *
    * @return string
    */
    public function getPhase()
    {
        return $this->container['phase'];
    }

    /**
    * Sets phase
    *
    * @param string $phase **参数解释**：节点驱动的状态。 **取值范围**：可选值如下： - Pending：等待中，节点驱动等待安装。 - Running：运行中，节点驱动运行中。 - Updating：更新中，节点驱动正在安装或者升级中。 - Abnormal：异常，节点驱动异常。
    *
    * @return $this
    */
    public function setPhase($phase)
    {
        $this->container['phase'] = $phase;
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

