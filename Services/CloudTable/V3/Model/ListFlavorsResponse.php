<?php

namespace HuaweiCloud\SDK\CloudTable\V3\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class ListFlavorsResponse implements ModelInterface, ArrayAccess
{
    use SdkResponse;
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'ListFlavorsResponse';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * datastores  **参数解释**：按引擎与版本分组的规格信息。 **约束限制**：不涉及。datastore_type 与 datastore_version 都指定时只有一个元素。 **取值范围**：数组元素个数 0-64。 **默认取值**：不涉及，无匹配数据时返回空数组。
    * xRequestId  xRequestId
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'datastores' => '\HuaweiCloud\SDK\CloudTable\V3\Model\DatastoreFlavors[]',
            'xRequestId' => 'string'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * datastores  **参数解释**：按引擎与版本分组的规格信息。 **约束限制**：不涉及。datastore_type 与 datastore_version 都指定时只有一个元素。 **取值范围**：数组元素个数 0-64。 **默认取值**：不涉及，无匹配数据时返回空数组。
    * xRequestId  xRequestId
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'datastores' => null,
        'xRequestId' => null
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
    * datastores  **参数解释**：按引擎与版本分组的规格信息。 **约束限制**：不涉及。datastore_type 与 datastore_version 都指定时只有一个元素。 **取值范围**：数组元素个数 0-64。 **默认取值**：不涉及，无匹配数据时返回空数组。
    * xRequestId  xRequestId
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'datastores' => 'datastores',
            'xRequestId' => 'X-Request-Id'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * datastores  **参数解释**：按引擎与版本分组的规格信息。 **约束限制**：不涉及。datastore_type 与 datastore_version 都指定时只有一个元素。 **取值范围**：数组元素个数 0-64。 **默认取值**：不涉及，无匹配数据时返回空数组。
    * xRequestId  xRequestId
    *
    * @var string[]
    */
    protected static $setters = [
            'datastores' => 'setDatastores',
            'xRequestId' => 'setXRequestId'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * datastores  **参数解释**：按引擎与版本分组的规格信息。 **约束限制**：不涉及。datastore_type 与 datastore_version 都指定时只有一个元素。 **取值范围**：数组元素个数 0-64。 **默认取值**：不涉及，无匹配数据时返回空数组。
    * xRequestId  xRequestId
    *
    * @var string[]
    */
    protected static $getters = [
            'datastores' => 'getDatastores',
            'xRequestId' => 'getXRequestId'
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
        $this->container['datastores'] = isset($data['datastores']) ? $data['datastores'] : null;
        $this->container['xRequestId'] = isset($data['xRequestId']) ? $data['xRequestId'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
            if (!is_null($this->container['xRequestId']) && (mb_strlen($this->container['xRequestId']) > 255)) {
                $invalidProperties[] = "invalid value for 'xRequestId', the character length must be smaller than or equal to 255.";
            }
            if (!is_null($this->container['xRequestId']) && (mb_strlen($this->container['xRequestId']) < 1)) {
                $invalidProperties[] = "invalid value for 'xRequestId', the character length must be bigger than or equal to 1.";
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
    * Gets datastores
    *  **参数解释**：按引擎与版本分组的规格信息。 **约束限制**：不涉及。datastore_type 与 datastore_version 都指定时只有一个元素。 **取值范围**：数组元素个数 0-64。 **默认取值**：不涉及，无匹配数据时返回空数组。
    *
    * @return \HuaweiCloud\SDK\CloudTable\V3\Model\DatastoreFlavors[]|null
    */
    public function getDatastores()
    {
        return $this->container['datastores'];
    }

    /**
    * Sets datastores
    *
    * @param \HuaweiCloud\SDK\CloudTable\V3\Model\DatastoreFlavors[]|null $datastores **参数解释**：按引擎与版本分组的规格信息。 **约束限制**：不涉及。datastore_type 与 datastore_version 都指定时只有一个元素。 **取值范围**：数组元素个数 0-64。 **默认取值**：不涉及，无匹配数据时返回空数组。
    *
    * @return $this
    */
    public function setDatastores($datastores)
    {
        $this->container['datastores'] = $datastores;
        return $this;
    }

    /**
    * Gets xRequestId
    *  xRequestId
    *
    * @return string|null
    */
    public function getXRequestId()
    {
        return $this->container['xRequestId'];
    }

    /**
    * Sets xRequestId
    *
    * @param string|null $xRequestId xRequestId
    *
    * @return $this
    */
    public function setXRequestId($xRequestId)
    {
        $this->container['xRequestId'] = $xRequestId;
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

