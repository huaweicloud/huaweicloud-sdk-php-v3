<?php

namespace HuaweiCloud\SDK\ModelArts\V1\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class UpdateResourceTagsRequest implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'UpdateResourceTagsRequest';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * action  **参数解释**：对资源标签的操作类型。 **约束限制**：不涉及。 **取值范围**：可选值如下：   - create：添加指定的资源标签。如果标签的key已经存在，则覆盖相应标签的value字段   - delete：删除指定的资源标签。移除资源上key和value都相等的资源标签   - reset：将资源上的资源标签重置为请求中的值 **默认取值**：不涉及。
    * tags  **参数解释**：资源标签列表。只有action值为reset时允许为空。 **约束限制**：不涉及。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'action' => 'string',
            'tags' => '\HuaweiCloud\SDK\ModelArts\V1\Model\Tag[]'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * action  **参数解释**：对资源标签的操作类型。 **约束限制**：不涉及。 **取值范围**：可选值如下：   - create：添加指定的资源标签。如果标签的key已经存在，则覆盖相应标签的value字段   - delete：删除指定的资源标签。移除资源上key和value都相等的资源标签   - reset：将资源上的资源标签重置为请求中的值 **默认取值**：不涉及。
    * tags  **参数解释**：资源标签列表。只有action值为reset时允许为空。 **约束限制**：不涉及。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'action' => null,
        'tags' => null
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
    * action  **参数解释**：对资源标签的操作类型。 **约束限制**：不涉及。 **取值范围**：可选值如下：   - create：添加指定的资源标签。如果标签的key已经存在，则覆盖相应标签的value字段   - delete：删除指定的资源标签。移除资源上key和value都相等的资源标签   - reset：将资源上的资源标签重置为请求中的值 **默认取值**：不涉及。
    * tags  **参数解释**：资源标签列表。只有action值为reset时允许为空。 **约束限制**：不涉及。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'action' => 'action',
            'tags' => 'tags'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * action  **参数解释**：对资源标签的操作类型。 **约束限制**：不涉及。 **取值范围**：可选值如下：   - create：添加指定的资源标签。如果标签的key已经存在，则覆盖相应标签的value字段   - delete：删除指定的资源标签。移除资源上key和value都相等的资源标签   - reset：将资源上的资源标签重置为请求中的值 **默认取值**：不涉及。
    * tags  **参数解释**：资源标签列表。只有action值为reset时允许为空。 **约束限制**：不涉及。
    *
    * @var string[]
    */
    protected static $setters = [
            'action' => 'setAction',
            'tags' => 'setTags'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * action  **参数解释**：对资源标签的操作类型。 **约束限制**：不涉及。 **取值范围**：可选值如下：   - create：添加指定的资源标签。如果标签的key已经存在，则覆盖相应标签的value字段   - delete：删除指定的资源标签。移除资源上key和value都相等的资源标签   - reset：将资源上的资源标签重置为请求中的值 **默认取值**：不涉及。
    * tags  **参数解释**：资源标签列表。只有action值为reset时允许为空。 **约束限制**：不涉及。
    *
    * @var string[]
    */
    protected static $getters = [
            'action' => 'getAction',
            'tags' => 'getTags'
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
        $this->container['action'] = isset($data['action']) ? $data['action'] : null;
        $this->container['tags'] = isset($data['tags']) ? $data['tags'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['action'] === null) {
            $invalidProperties[] = "'action' can't be null";
        }
        if ($this->container['tags'] === null) {
            $invalidProperties[] = "'tags' can't be null";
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
    * Gets action
    *  **参数解释**：对资源标签的操作类型。 **约束限制**：不涉及。 **取值范围**：可选值如下：   - create：添加指定的资源标签。如果标签的key已经存在，则覆盖相应标签的value字段   - delete：删除指定的资源标签。移除资源上key和value都相等的资源标签   - reset：将资源上的资源标签重置为请求中的值 **默认取值**：不涉及。
    *
    * @return string
    */
    public function getAction()
    {
        return $this->container['action'];
    }

    /**
    * Sets action
    *
    * @param string $action **参数解释**：对资源标签的操作类型。 **约束限制**：不涉及。 **取值范围**：可选值如下：   - create：添加指定的资源标签。如果标签的key已经存在，则覆盖相应标签的value字段   - delete：删除指定的资源标签。移除资源上key和value都相等的资源标签   - reset：将资源上的资源标签重置为请求中的值 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setAction($action)
    {
        $this->container['action'] = $action;
        return $this;
    }

    /**
    * Gets tags
    *  **参数解释**：资源标签列表。只有action值为reset时允许为空。 **约束限制**：不涉及。
    *
    * @return \HuaweiCloud\SDK\ModelArts\V1\Model\Tag[]
    */
    public function getTags()
    {
        return $this->container['tags'];
    }

    /**
    * Sets tags
    *
    * @param \HuaweiCloud\SDK\ModelArts\V1\Model\Tag[] $tags **参数解释**：资源标签列表。只有action值为reset时允许为空。 **约束限制**：不涉及。
    *
    * @return $this
    */
    public function setTags($tags)
    {
        $this->container['tags'] = $tags;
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

