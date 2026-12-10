<?php

namespace HuaweiCloud\SDK\ModelArts\V1\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class Extend implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'Extend';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * field  **参数解释**：指标扩展字段。 **取值范围**：不涉及。
    * cn  **参数解释**：指标扩展字段中文名称。 **取值范围**：不涉及。
    * desCn  **参数解释**：指标扩展字段中文描述。 **取值范围**：不涉及。
    * en  **参数解释**：指标扩展字段英文名称。 **取值范围**：不涉及。
    * desEn  **参数解释**：指标扩展字段英文描述。 **取值范围**：不涉及。
    * unit  **参数解释**：指标扩展字段单位。 **取值范围**：不涉及。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'field' => 'string',
            'cn' => 'string',
            'desCn' => 'string',
            'en' => 'string',
            'desEn' => 'string',
            'unit' => 'string'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * field  **参数解释**：指标扩展字段。 **取值范围**：不涉及。
    * cn  **参数解释**：指标扩展字段中文名称。 **取值范围**：不涉及。
    * desCn  **参数解释**：指标扩展字段中文描述。 **取值范围**：不涉及。
    * en  **参数解释**：指标扩展字段英文名称。 **取值范围**：不涉及。
    * desEn  **参数解释**：指标扩展字段英文描述。 **取值范围**：不涉及。
    * unit  **参数解释**：指标扩展字段单位。 **取值范围**：不涉及。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'field' => null,
        'cn' => null,
        'desCn' => null,
        'en' => null,
        'desEn' => null,
        'unit' => null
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
    * field  **参数解释**：指标扩展字段。 **取值范围**：不涉及。
    * cn  **参数解释**：指标扩展字段中文名称。 **取值范围**：不涉及。
    * desCn  **参数解释**：指标扩展字段中文描述。 **取值范围**：不涉及。
    * en  **参数解释**：指标扩展字段英文名称。 **取值范围**：不涉及。
    * desEn  **参数解释**：指标扩展字段英文描述。 **取值范围**：不涉及。
    * unit  **参数解释**：指标扩展字段单位。 **取值范围**：不涉及。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'field' => 'field',
            'cn' => 'cn',
            'desCn' => 'des_cn',
            'en' => 'en',
            'desEn' => 'des_en',
            'unit' => 'unit'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * field  **参数解释**：指标扩展字段。 **取值范围**：不涉及。
    * cn  **参数解释**：指标扩展字段中文名称。 **取值范围**：不涉及。
    * desCn  **参数解释**：指标扩展字段中文描述。 **取值范围**：不涉及。
    * en  **参数解释**：指标扩展字段英文名称。 **取值范围**：不涉及。
    * desEn  **参数解释**：指标扩展字段英文描述。 **取值范围**：不涉及。
    * unit  **参数解释**：指标扩展字段单位。 **取值范围**：不涉及。
    *
    * @var string[]
    */
    protected static $setters = [
            'field' => 'setField',
            'cn' => 'setCn',
            'desCn' => 'setDesCn',
            'en' => 'setEn',
            'desEn' => 'setDesEn',
            'unit' => 'setUnit'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * field  **参数解释**：指标扩展字段。 **取值范围**：不涉及。
    * cn  **参数解释**：指标扩展字段中文名称。 **取值范围**：不涉及。
    * desCn  **参数解释**：指标扩展字段中文描述。 **取值范围**：不涉及。
    * en  **参数解释**：指标扩展字段英文名称。 **取值范围**：不涉及。
    * desEn  **参数解释**：指标扩展字段英文描述。 **取值范围**：不涉及。
    * unit  **参数解释**：指标扩展字段单位。 **取值范围**：不涉及。
    *
    * @var string[]
    */
    protected static $getters = [
            'field' => 'getField',
            'cn' => 'getCn',
            'desCn' => 'getDesCn',
            'en' => 'getEn',
            'desEn' => 'getDesEn',
            'unit' => 'getUnit'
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
        $this->container['field'] = isset($data['field']) ? $data['field'] : null;
        $this->container['cn'] = isset($data['cn']) ? $data['cn'] : null;
        $this->container['desCn'] = isset($data['desCn']) ? $data['desCn'] : null;
        $this->container['en'] = isset($data['en']) ? $data['en'] : null;
        $this->container['desEn'] = isset($data['desEn']) ? $data['desEn'] : null;
        $this->container['unit'] = isset($data['unit']) ? $data['unit'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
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
    * Gets field
    *  **参数解释**：指标扩展字段。 **取值范围**：不涉及。
    *
    * @return string|null
    */
    public function getField()
    {
        return $this->container['field'];
    }

    /**
    * Sets field
    *
    * @param string|null $field **参数解释**：指标扩展字段。 **取值范围**：不涉及。
    *
    * @return $this
    */
    public function setField($field)
    {
        $this->container['field'] = $field;
        return $this;
    }

    /**
    * Gets cn
    *  **参数解释**：指标扩展字段中文名称。 **取值范围**：不涉及。
    *
    * @return string|null
    */
    public function getCn()
    {
        return $this->container['cn'];
    }

    /**
    * Sets cn
    *
    * @param string|null $cn **参数解释**：指标扩展字段中文名称。 **取值范围**：不涉及。
    *
    * @return $this
    */
    public function setCn($cn)
    {
        $this->container['cn'] = $cn;
        return $this;
    }

    /**
    * Gets desCn
    *  **参数解释**：指标扩展字段中文描述。 **取值范围**：不涉及。
    *
    * @return string|null
    */
    public function getDesCn()
    {
        return $this->container['desCn'];
    }

    /**
    * Sets desCn
    *
    * @param string|null $desCn **参数解释**：指标扩展字段中文描述。 **取值范围**：不涉及。
    *
    * @return $this
    */
    public function setDesCn($desCn)
    {
        $this->container['desCn'] = $desCn;
        return $this;
    }

    /**
    * Gets en
    *  **参数解释**：指标扩展字段英文名称。 **取值范围**：不涉及。
    *
    * @return string|null
    */
    public function getEn()
    {
        return $this->container['en'];
    }

    /**
    * Sets en
    *
    * @param string|null $en **参数解释**：指标扩展字段英文名称。 **取值范围**：不涉及。
    *
    * @return $this
    */
    public function setEn($en)
    {
        $this->container['en'] = $en;
        return $this;
    }

    /**
    * Gets desEn
    *  **参数解释**：指标扩展字段英文描述。 **取值范围**：不涉及。
    *
    * @return string|null
    */
    public function getDesEn()
    {
        return $this->container['desEn'];
    }

    /**
    * Sets desEn
    *
    * @param string|null $desEn **参数解释**：指标扩展字段英文描述。 **取值范围**：不涉及。
    *
    * @return $this
    */
    public function setDesEn($desEn)
    {
        $this->container['desEn'] = $desEn;
        return $this;
    }

    /**
    * Gets unit
    *  **参数解释**：指标扩展字段单位。 **取值范围**：不涉及。
    *
    * @return string|null
    */
    public function getUnit()
    {
        return $this->container['unit'];
    }

    /**
    * Sets unit
    *
    * @param string|null $unit **参数解释**：指标扩展字段单位。 **取值范围**：不涉及。
    *
    * @return $this
    */
    public function setUnit($unit)
    {
        $this->container['unit'] = $unit;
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

