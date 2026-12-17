<?php

namespace HuaweiCloud\SDK\Aad\V2\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class UpdateAdvancedAlarmConfigRequestBody implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'UpdateAdvancedAlarmConfigRequestBody';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * isEnabled  告警通知配置是否开启
    * name  告警通知配置名称
    * topicUrn  topic
    * isNotifyDdos  ddos攻击事件是否通知
    * isNotifyBlackhole  黑洞事件是否通知
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'isEnabled' => 'bool',
            'name' => 'string',
            'topicUrn' => 'string',
            'isNotifyDdos' => 'bool',
            'isNotifyBlackhole' => 'bool'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * isEnabled  告警通知配置是否开启
    * name  告警通知配置名称
    * topicUrn  topic
    * isNotifyDdos  ddos攻击事件是否通知
    * isNotifyBlackhole  黑洞事件是否通知
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'isEnabled' => null,
        'name' => null,
        'topicUrn' => null,
        'isNotifyDdos' => null,
        'isNotifyBlackhole' => null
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
    * isEnabled  告警通知配置是否开启
    * name  告警通知配置名称
    * topicUrn  topic
    * isNotifyDdos  ddos攻击事件是否通知
    * isNotifyBlackhole  黑洞事件是否通知
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'isEnabled' => 'is_enabled',
            'name' => 'name',
            'topicUrn' => 'topic_urn',
            'isNotifyDdos' => 'is_notify_ddos',
            'isNotifyBlackhole' => 'is_notify_blackhole'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * isEnabled  告警通知配置是否开启
    * name  告警通知配置名称
    * topicUrn  topic
    * isNotifyDdos  ddos攻击事件是否通知
    * isNotifyBlackhole  黑洞事件是否通知
    *
    * @var string[]
    */
    protected static $setters = [
            'isEnabled' => 'setIsEnabled',
            'name' => 'setName',
            'topicUrn' => 'setTopicUrn',
            'isNotifyDdos' => 'setIsNotifyDdos',
            'isNotifyBlackhole' => 'setIsNotifyBlackhole'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * isEnabled  告警通知配置是否开启
    * name  告警通知配置名称
    * topicUrn  topic
    * isNotifyDdos  ddos攻击事件是否通知
    * isNotifyBlackhole  黑洞事件是否通知
    *
    * @var string[]
    */
    protected static $getters = [
            'isEnabled' => 'getIsEnabled',
            'name' => 'getName',
            'topicUrn' => 'getTopicUrn',
            'isNotifyDdos' => 'getIsNotifyDdos',
            'isNotifyBlackhole' => 'getIsNotifyBlackhole'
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
        $this->container['isEnabled'] = isset($data['isEnabled']) ? $data['isEnabled'] : null;
        $this->container['name'] = isset($data['name']) ? $data['name'] : null;
        $this->container['topicUrn'] = isset($data['topicUrn']) ? $data['topicUrn'] : null;
        $this->container['isNotifyDdos'] = isset($data['isNotifyDdos']) ? $data['isNotifyDdos'] : null;
        $this->container['isNotifyBlackhole'] = isset($data['isNotifyBlackhole']) ? $data['isNotifyBlackhole'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
            if (!is_null($this->container['name']) && (mb_strlen($this->container['name']) > 64)) {
                $invalidProperties[] = "invalid value for 'name', the character length must be smaller than or equal to 64.";
            }
            if (!is_null($this->container['name']) && (mb_strlen($this->container['name']) < 1)) {
                $invalidProperties[] = "invalid value for 'name', the character length must be bigger than or equal to 1.";
            }
            if (!is_null($this->container['topicUrn']) && (mb_strlen($this->container['topicUrn']) > 100)) {
                $invalidProperties[] = "invalid value for 'topicUrn', the character length must be smaller than or equal to 100.";
            }
            if (!is_null($this->container['topicUrn']) && (mb_strlen($this->container['topicUrn']) < 1)) {
                $invalidProperties[] = "invalid value for 'topicUrn', the character length must be bigger than or equal to 1.";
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
    * Gets isEnabled
    *  告警通知配置是否开启
    *
    * @return bool|null
    */
    public function getIsEnabled()
    {
        return $this->container['isEnabled'];
    }

    /**
    * Sets isEnabled
    *
    * @param bool|null $isEnabled 告警通知配置是否开启
    *
    * @return $this
    */
    public function setIsEnabled($isEnabled)
    {
        $this->container['isEnabled'] = $isEnabled;
        return $this;
    }

    /**
    * Gets name
    *  告警通知配置名称
    *
    * @return string|null
    */
    public function getName()
    {
        return $this->container['name'];
    }

    /**
    * Sets name
    *
    * @param string|null $name 告警通知配置名称
    *
    * @return $this
    */
    public function setName($name)
    {
        $this->container['name'] = $name;
        return $this;
    }

    /**
    * Gets topicUrn
    *  topic
    *
    * @return string|null
    */
    public function getTopicUrn()
    {
        return $this->container['topicUrn'];
    }

    /**
    * Sets topicUrn
    *
    * @param string|null $topicUrn topic
    *
    * @return $this
    */
    public function setTopicUrn($topicUrn)
    {
        $this->container['topicUrn'] = $topicUrn;
        return $this;
    }

    /**
    * Gets isNotifyDdos
    *  ddos攻击事件是否通知
    *
    * @return bool|null
    */
    public function getIsNotifyDdos()
    {
        return $this->container['isNotifyDdos'];
    }

    /**
    * Sets isNotifyDdos
    *
    * @param bool|null $isNotifyDdos ddos攻击事件是否通知
    *
    * @return $this
    */
    public function setIsNotifyDdos($isNotifyDdos)
    {
        $this->container['isNotifyDdos'] = $isNotifyDdos;
        return $this;
    }

    /**
    * Gets isNotifyBlackhole
    *  黑洞事件是否通知
    *
    * @return bool|null
    */
    public function getIsNotifyBlackhole()
    {
        return $this->container['isNotifyBlackhole'];
    }

    /**
    * Sets isNotifyBlackhole
    *
    * @param bool|null $isNotifyBlackhole 黑洞事件是否通知
    *
    * @return $this
    */
    public function setIsNotifyBlackhole($isNotifyBlackhole)
    {
        $this->container['isNotifyBlackhole'] = $isNotifyBlackhole;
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

