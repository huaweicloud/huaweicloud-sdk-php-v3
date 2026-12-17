<?php

namespace HuaweiCloud\SDK\Aad\V2\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class CreateAdvancedAlarmConfigRequestBody implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'CreateAdvancedAlarmConfigRequestBody';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * isEnabled  是否开启，默认开启
    * enterpriseProjectId  企业项目id
    * name  告警通知配置名称，只能由数字、字母、中划线、下划线和英文句点组成,且不能超过64个字符长度。
    * topicUrn  topic
    * isNotifyDdos  ddos攻击事件是否通知
    * isNotifyBlackhole  黑洞事件是否通知
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'isEnabled' => 'bool',
            'enterpriseProjectId' => 'string',
            'name' => 'string',
            'topicUrn' => 'string',
            'isNotifyDdos' => 'bool',
            'isNotifyBlackhole' => 'bool'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * isEnabled  是否开启，默认开启
    * enterpriseProjectId  企业项目id
    * name  告警通知配置名称，只能由数字、字母、中划线、下划线和英文句点组成,且不能超过64个字符长度。
    * topicUrn  topic
    * isNotifyDdos  ddos攻击事件是否通知
    * isNotifyBlackhole  黑洞事件是否通知
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'isEnabled' => null,
        'enterpriseProjectId' => null,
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
    * isEnabled  是否开启，默认开启
    * enterpriseProjectId  企业项目id
    * name  告警通知配置名称，只能由数字、字母、中划线、下划线和英文句点组成,且不能超过64个字符长度。
    * topicUrn  topic
    * isNotifyDdos  ddos攻击事件是否通知
    * isNotifyBlackhole  黑洞事件是否通知
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'isEnabled' => 'is_enabled',
            'enterpriseProjectId' => 'enterprise_project_id',
            'name' => 'name',
            'topicUrn' => 'topic_urn',
            'isNotifyDdos' => 'is_notify_ddos',
            'isNotifyBlackhole' => 'is_notify_blackhole'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * isEnabled  是否开启，默认开启
    * enterpriseProjectId  企业项目id
    * name  告警通知配置名称，只能由数字、字母、中划线、下划线和英文句点组成,且不能超过64个字符长度。
    * topicUrn  topic
    * isNotifyDdos  ddos攻击事件是否通知
    * isNotifyBlackhole  黑洞事件是否通知
    *
    * @var string[]
    */
    protected static $setters = [
            'isEnabled' => 'setIsEnabled',
            'enterpriseProjectId' => 'setEnterpriseProjectId',
            'name' => 'setName',
            'topicUrn' => 'setTopicUrn',
            'isNotifyDdos' => 'setIsNotifyDdos',
            'isNotifyBlackhole' => 'setIsNotifyBlackhole'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * isEnabled  是否开启，默认开启
    * enterpriseProjectId  企业项目id
    * name  告警通知配置名称，只能由数字、字母、中划线、下划线和英文句点组成,且不能超过64个字符长度。
    * topicUrn  topic
    * isNotifyDdos  ddos攻击事件是否通知
    * isNotifyBlackhole  黑洞事件是否通知
    *
    * @var string[]
    */
    protected static $getters = [
            'isEnabled' => 'getIsEnabled',
            'enterpriseProjectId' => 'getEnterpriseProjectId',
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
        $this->container['enterpriseProjectId'] = isset($data['enterpriseProjectId']) ? $data['enterpriseProjectId'] : null;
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
        if ($this->container['enterpriseProjectId'] === null) {
            $invalidProperties[] = "'enterpriseProjectId' can't be null";
        }
            if ((mb_strlen($this->container['enterpriseProjectId']) > 64)) {
                $invalidProperties[] = "invalid value for 'enterpriseProjectId', the character length must be smaller than or equal to 64.";
            }
            if ((mb_strlen($this->container['enterpriseProjectId']) < 1)) {
                $invalidProperties[] = "invalid value for 'enterpriseProjectId', the character length must be bigger than or equal to 1.";
            }
        if ($this->container['name'] === null) {
            $invalidProperties[] = "'name' can't be null";
        }
            if ((mb_strlen($this->container['name']) > 64)) {
                $invalidProperties[] = "invalid value for 'name', the character length must be smaller than or equal to 64.";
            }
            if ((mb_strlen($this->container['name']) < 1)) {
                $invalidProperties[] = "invalid value for 'name', the character length must be bigger than or equal to 1.";
            }
        if ($this->container['topicUrn'] === null) {
            $invalidProperties[] = "'topicUrn' can't be null";
        }
            if ((mb_strlen($this->container['topicUrn']) > 100)) {
                $invalidProperties[] = "invalid value for 'topicUrn', the character length must be smaller than or equal to 100.";
            }
            if ((mb_strlen($this->container['topicUrn']) < 1)) {
                $invalidProperties[] = "invalid value for 'topicUrn', the character length must be bigger than or equal to 1.";
            }
        if ($this->container['isNotifyDdos'] === null) {
            $invalidProperties[] = "'isNotifyDdos' can't be null";
        }
        if ($this->container['isNotifyBlackhole'] === null) {
            $invalidProperties[] = "'isNotifyBlackhole' can't be null";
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
    *  是否开启，默认开启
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
    * @param bool|null $isEnabled 是否开启，默认开启
    *
    * @return $this
    */
    public function setIsEnabled($isEnabled)
    {
        $this->container['isEnabled'] = $isEnabled;
        return $this;
    }

    /**
    * Gets enterpriseProjectId
    *  企业项目id
    *
    * @return string
    */
    public function getEnterpriseProjectId()
    {
        return $this->container['enterpriseProjectId'];
    }

    /**
    * Sets enterpriseProjectId
    *
    * @param string $enterpriseProjectId 企业项目id
    *
    * @return $this
    */
    public function setEnterpriseProjectId($enterpriseProjectId)
    {
        $this->container['enterpriseProjectId'] = $enterpriseProjectId;
        return $this;
    }

    /**
    * Gets name
    *  告警通知配置名称，只能由数字、字母、中划线、下划线和英文句点组成,且不能超过64个字符长度。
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
    * @param string $name 告警通知配置名称，只能由数字、字母、中划线、下划线和英文句点组成,且不能超过64个字符长度。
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
    * @return string
    */
    public function getTopicUrn()
    {
        return $this->container['topicUrn'];
    }

    /**
    * Sets topicUrn
    *
    * @param string $topicUrn topic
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
    * @return bool
    */
    public function getIsNotifyDdos()
    {
        return $this->container['isNotifyDdos'];
    }

    /**
    * Sets isNotifyDdos
    *
    * @param bool $isNotifyDdos ddos攻击事件是否通知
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
    * @return bool
    */
    public function getIsNotifyBlackhole()
    {
        return $this->container['isNotifyBlackhole'];
    }

    /**
    * Sets isNotifyBlackhole
    *
    * @param bool $isNotifyBlackhole 黑洞事件是否通知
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

