<?php

namespace HuaweiCloud\SDK\CloudTable\V3\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class RestartInstanceRequestBody implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'RestartInstanceRequestBody';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * instanceName  **参数解释**：要重启的实例名称，取自[查询集群实例列表](x-wc://file=zh-cn_topic_0000002809760208.html)接口返回的instance_name。 **约束限制**：取值需与集群内实例名称后缀一致，匹配不到或集群存在其他操作时拒绝。 **取值范围**：只能由英文字母、数字及“-”组成，且长度为1-64个字符，例如regionserver-2-1。 **默认取值**：不涉及
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'instanceName' => 'string'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * instanceName  **参数解释**：要重启的实例名称，取自[查询集群实例列表](x-wc://file=zh-cn_topic_0000002809760208.html)接口返回的instance_name。 **约束限制**：取值需与集群内实例名称后缀一致，匹配不到或集群存在其他操作时拒绝。 **取值范围**：只能由英文字母、数字及“-”组成，且长度为1-64个字符，例如regionserver-2-1。 **默认取值**：不涉及
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'instanceName' => null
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
    * instanceName  **参数解释**：要重启的实例名称，取自[查询集群实例列表](x-wc://file=zh-cn_topic_0000002809760208.html)接口返回的instance_name。 **约束限制**：取值需与集群内实例名称后缀一致，匹配不到或集群存在其他操作时拒绝。 **取值范围**：只能由英文字母、数字及“-”组成，且长度为1-64个字符，例如regionserver-2-1。 **默认取值**：不涉及
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'instanceName' => 'instance_name'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * instanceName  **参数解释**：要重启的实例名称，取自[查询集群实例列表](x-wc://file=zh-cn_topic_0000002809760208.html)接口返回的instance_name。 **约束限制**：取值需与集群内实例名称后缀一致，匹配不到或集群存在其他操作时拒绝。 **取值范围**：只能由英文字母、数字及“-”组成，且长度为1-64个字符，例如regionserver-2-1。 **默认取值**：不涉及
    *
    * @var string[]
    */
    protected static $setters = [
            'instanceName' => 'setInstanceName'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * instanceName  **参数解释**：要重启的实例名称，取自[查询集群实例列表](x-wc://file=zh-cn_topic_0000002809760208.html)接口返回的instance_name。 **约束限制**：取值需与集群内实例名称后缀一致，匹配不到或集群存在其他操作时拒绝。 **取值范围**：只能由英文字母、数字及“-”组成，且长度为1-64个字符，例如regionserver-2-1。 **默认取值**：不涉及
    *
    * @var string[]
    */
    protected static $getters = [
            'instanceName' => 'getInstanceName'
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
        $this->container['instanceName'] = isset($data['instanceName']) ? $data['instanceName'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['instanceName'] === null) {
            $invalidProperties[] = "'instanceName' can't be null";
        }
            if ((mb_strlen($this->container['instanceName']) > 255)) {
                $invalidProperties[] = "invalid value for 'instanceName', the character length must be smaller than or equal to 255.";
            }
            if ((mb_strlen($this->container['instanceName']) < 1)) {
                $invalidProperties[] = "invalid value for 'instanceName', the character length must be bigger than or equal to 1.";
            }
            if (!preg_match("/^[a-zA-Z0-9\\u4e00-\\u9fa5_.+= :@!#-]{0,255}$/", $this->container['instanceName'])) {
                $invalidProperties[] = "invalid value for 'instanceName', must be conform to the pattern /^[a-zA-Z0-9\\u4e00-\\u9fa5_.+= :@!#-]{0,255}$/.";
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
    * Gets instanceName
    *  **参数解释**：要重启的实例名称，取自[查询集群实例列表](x-wc://file=zh-cn_topic_0000002809760208.html)接口返回的instance_name。 **约束限制**：取值需与集群内实例名称后缀一致，匹配不到或集群存在其他操作时拒绝。 **取值范围**：只能由英文字母、数字及“-”组成，且长度为1-64个字符，例如regionserver-2-1。 **默认取值**：不涉及
    *
    * @return string
    */
    public function getInstanceName()
    {
        return $this->container['instanceName'];
    }

    /**
    * Sets instanceName
    *
    * @param string $instanceName **参数解释**：要重启的实例名称，取自[查询集群实例列表](x-wc://file=zh-cn_topic_0000002809760208.html)接口返回的instance_name。 **约束限制**：取值需与集群内实例名称后缀一致，匹配不到或集群存在其他操作时拒绝。 **取值范围**：只能由英文字母、数字及“-”组成，且长度为1-64个字符，例如regionserver-2-1。 **默认取值**：不涉及
    *
    * @return $this
    */
    public function setInstanceName($instanceName)
    {
        $this->container['instanceName'] = $instanceName;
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

