<?php

namespace HuaweiCloud\SDK\Ces\V2\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class NotificationTemplateInfo implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'NotificationTemplateInfo';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * metricTemplateInfo  **参数解释**： 指标类型通知内容模板信息。 **约束限制**： 列表对象数量为0到8。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'metricTemplateInfo' => '\HuaweiCloud\SDK\Ces\V2\Model\NotificationTemplate[]'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * metricTemplateInfo  **参数解释**： 指标类型通知内容模板信息。 **约束限制**： 列表对象数量为0到8。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'metricTemplateInfo' => null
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
    * metricTemplateInfo  **参数解释**： 指标类型通知内容模板信息。 **约束限制**： 列表对象数量为0到8。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'metricTemplateInfo' => 'metric_template_info'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * metricTemplateInfo  **参数解释**： 指标类型通知内容模板信息。 **约束限制**： 列表对象数量为0到8。
    *
    * @var string[]
    */
    protected static $setters = [
            'metricTemplateInfo' => 'setMetricTemplateInfo'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * metricTemplateInfo  **参数解释**： 指标类型通知内容模板信息。 **约束限制**： 列表对象数量为0到8。
    *
    * @var string[]
    */
    protected static $getters = [
            'metricTemplateInfo' => 'getMetricTemplateInfo'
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
        $this->container['metricTemplateInfo'] = isset($data['metricTemplateInfo']) ? $data['metricTemplateInfo'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['metricTemplateInfo'] === null) {
            $invalidProperties[] = "'metricTemplateInfo' can't be null";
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
    * Gets metricTemplateInfo
    *  **参数解释**： 指标类型通知内容模板信息。 **约束限制**： 列表对象数量为0到8。
    *
    * @return \HuaweiCloud\SDK\Ces\V2\Model\NotificationTemplate[]
    */
    public function getMetricTemplateInfo()
    {
        return $this->container['metricTemplateInfo'];
    }

    /**
    * Sets metricTemplateInfo
    *
    * @param \HuaweiCloud\SDK\Ces\V2\Model\NotificationTemplate[] $metricTemplateInfo **参数解释**： 指标类型通知内容模板信息。 **约束限制**： 列表对象数量为0到8。
    *
    * @return $this
    */
    public function setMetricTemplateInfo($metricTemplateInfo)
    {
        $this->container['metricTemplateInfo'] = $metricTemplateInfo;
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

