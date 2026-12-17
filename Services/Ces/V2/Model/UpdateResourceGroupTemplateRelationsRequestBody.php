<?php

namespace HuaweiCloud\SDK\Ces\V2\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class UpdateResourceGroupTemplateRelationsRequestBody implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'UpdateResourceGroupTemplateRelationsRequestBody';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * templateIds  **参数解释**： 告警模板ID列表。 **约束限制**： 告警模板ID不超过100个。 > 当告警模板ID列表为空或不传时，会解除资源分组关联的全部告警模板。
    * inheritNotification  inheritNotification
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'templateIds' => 'string[]',
            'inheritNotification' => '\HuaweiCloud\SDK\Ces\V2\Model\InheritNotification'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * templateIds  **参数解释**： 告警模板ID列表。 **约束限制**： 告警模板ID不超过100个。 > 当告警模板ID列表为空或不传时，会解除资源分组关联的全部告警模板。
    * inheritNotification  inheritNotification
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'templateIds' => null,
        'inheritNotification' => null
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
    * templateIds  **参数解释**： 告警模板ID列表。 **约束限制**： 告警模板ID不超过100个。 > 当告警模板ID列表为空或不传时，会解除资源分组关联的全部告警模板。
    * inheritNotification  inheritNotification
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'templateIds' => 'template_ids',
            'inheritNotification' => 'inherit_notification'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * templateIds  **参数解释**： 告警模板ID列表。 **约束限制**： 告警模板ID不超过100个。 > 当告警模板ID列表为空或不传时，会解除资源分组关联的全部告警模板。
    * inheritNotification  inheritNotification
    *
    * @var string[]
    */
    protected static $setters = [
            'templateIds' => 'setTemplateIds',
            'inheritNotification' => 'setInheritNotification'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * templateIds  **参数解释**： 告警模板ID列表。 **约束限制**： 告警模板ID不超过100个。 > 当告警模板ID列表为空或不传时，会解除资源分组关联的全部告警模板。
    * inheritNotification  inheritNotification
    *
    * @var string[]
    */
    protected static $getters = [
            'templateIds' => 'getTemplateIds',
            'inheritNotification' => 'getInheritNotification'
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
        $this->container['templateIds'] = isset($data['templateIds']) ? $data['templateIds'] : null;
        $this->container['inheritNotification'] = isset($data['inheritNotification']) ? $data['inheritNotification'] : null;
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
    * Gets templateIds
    *  **参数解释**： 告警模板ID列表。 **约束限制**： 告警模板ID不超过100个。 > 当告警模板ID列表为空或不传时，会解除资源分组关联的全部告警模板。
    *
    * @return string[]|null
    */
    public function getTemplateIds()
    {
        return $this->container['templateIds'];
    }

    /**
    * Sets templateIds
    *
    * @param string[]|null $templateIds **参数解释**： 告警模板ID列表。 **约束限制**： 告警模板ID不超过100个。 > 当告警模板ID列表为空或不传时，会解除资源分组关联的全部告警模板。
    *
    * @return $this
    */
    public function setTemplateIds($templateIds)
    {
        $this->container['templateIds'] = $templateIds;
        return $this;
    }

    /**
    * Gets inheritNotification
    *  inheritNotification
    *
    * @return \HuaweiCloud\SDK\Ces\V2\Model\InheritNotification|null
    */
    public function getInheritNotification()
    {
        return $this->container['inheritNotification'];
    }

    /**
    * Sets inheritNotification
    *
    * @param \HuaweiCloud\SDK\Ces\V2\Model\InheritNotification|null $inheritNotification inheritNotification
    *
    * @return $this
    */
    public function setInheritNotification($inheritNotification)
    {
        $this->container['inheritNotification'] = $inheritNotification;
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

