<?php

namespace HuaweiCloud\SDK\ModelArts\V1\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class BatchDeleteInferDeploymentPodResponse implements ModelInterface, ArrayAccess
{
    use SdkResponse;
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'BatchDeleteInferDeploymentPodResponse';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * total  **参数解释：** 删除的Pod总数。 **约束限制：** 不涉及。 **取值范围：** [1, 50]。 **默认取值：** 不涉及。
    * successCount  **参数解释：** 删除成功的Pod数。 **约束限制：** 不涉及。 **取值范围：** [0, 50]。 **默认取值：** 不涉及。
    * failureCount  **参数解释：** 删除失败的Pod数。 **约束限制：** 不涉及。 **取值范围：** [0, 50]。 **默认取值：** 不涉及。
    * successItems  **参数解释：** 删除成功的pod ID列表。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    * failureItems  **参数解释：** 删除失败的pod ID列表。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'total' => 'int',
            'successCount' => 'int',
            'failureCount' => 'int',
            'successItems' => '\HuaweiCloud\SDK\ModelArts\V1\Model\BatchDeletePodSuccessItem[]',
            'failureItems' => '\HuaweiCloud\SDK\ModelArts\V1\Model\BatchDeletePodFailureItem[]'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * total  **参数解释：** 删除的Pod总数。 **约束限制：** 不涉及。 **取值范围：** [1, 50]。 **默认取值：** 不涉及。
    * successCount  **参数解释：** 删除成功的Pod数。 **约束限制：** 不涉及。 **取值范围：** [0, 50]。 **默认取值：** 不涉及。
    * failureCount  **参数解释：** 删除失败的Pod数。 **约束限制：** 不涉及。 **取值范围：** [0, 50]。 **默认取值：** 不涉及。
    * successItems  **参数解释：** 删除成功的pod ID列表。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    * failureItems  **参数解释：** 删除失败的pod ID列表。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'total' => 'int32',
        'successCount' => 'int32',
        'failureCount' => 'int32',
        'successItems' => null,
        'failureItems' => null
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
    * total  **参数解释：** 删除的Pod总数。 **约束限制：** 不涉及。 **取值范围：** [1, 50]。 **默认取值：** 不涉及。
    * successCount  **参数解释：** 删除成功的Pod数。 **约束限制：** 不涉及。 **取值范围：** [0, 50]。 **默认取值：** 不涉及。
    * failureCount  **参数解释：** 删除失败的Pod数。 **约束限制：** 不涉及。 **取值范围：** [0, 50]。 **默认取值：** 不涉及。
    * successItems  **参数解释：** 删除成功的pod ID列表。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    * failureItems  **参数解释：** 删除失败的pod ID列表。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'total' => 'total',
            'successCount' => 'success_count',
            'failureCount' => 'failure_count',
            'successItems' => 'success_items',
            'failureItems' => 'failure_items'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * total  **参数解释：** 删除的Pod总数。 **约束限制：** 不涉及。 **取值范围：** [1, 50]。 **默认取值：** 不涉及。
    * successCount  **参数解释：** 删除成功的Pod数。 **约束限制：** 不涉及。 **取值范围：** [0, 50]。 **默认取值：** 不涉及。
    * failureCount  **参数解释：** 删除失败的Pod数。 **约束限制：** 不涉及。 **取值范围：** [0, 50]。 **默认取值：** 不涉及。
    * successItems  **参数解释：** 删除成功的pod ID列表。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    * failureItems  **参数解释：** 删除失败的pod ID列表。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    *
    * @var string[]
    */
    protected static $setters = [
            'total' => 'setTotal',
            'successCount' => 'setSuccessCount',
            'failureCount' => 'setFailureCount',
            'successItems' => 'setSuccessItems',
            'failureItems' => 'setFailureItems'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * total  **参数解释：** 删除的Pod总数。 **约束限制：** 不涉及。 **取值范围：** [1, 50]。 **默认取值：** 不涉及。
    * successCount  **参数解释：** 删除成功的Pod数。 **约束限制：** 不涉及。 **取值范围：** [0, 50]。 **默认取值：** 不涉及。
    * failureCount  **参数解释：** 删除失败的Pod数。 **约束限制：** 不涉及。 **取值范围：** [0, 50]。 **默认取值：** 不涉及。
    * successItems  **参数解释：** 删除成功的pod ID列表。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    * failureItems  **参数解释：** 删除失败的pod ID列表。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    *
    * @var string[]
    */
    protected static $getters = [
            'total' => 'getTotal',
            'successCount' => 'getSuccessCount',
            'failureCount' => 'getFailureCount',
            'successItems' => 'getSuccessItems',
            'failureItems' => 'getFailureItems'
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
        $this->container['total'] = isset($data['total']) ? $data['total'] : null;
        $this->container['successCount'] = isset($data['successCount']) ? $data['successCount'] : null;
        $this->container['failureCount'] = isset($data['failureCount']) ? $data['failureCount'] : null;
        $this->container['successItems'] = isset($data['successItems']) ? $data['successItems'] : null;
        $this->container['failureItems'] = isset($data['failureItems']) ? $data['failureItems'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
            if (!is_null($this->container['total']) && ($this->container['total'] > 50)) {
                $invalidProperties[] = "invalid value for 'total', must be smaller than or equal to 50.";
            }
            if (!is_null($this->container['total']) && ($this->container['total'] < 1)) {
                $invalidProperties[] = "invalid value for 'total', must be bigger than or equal to 1.";
            }
            if (!is_null($this->container['successCount']) && ($this->container['successCount'] > 50)) {
                $invalidProperties[] = "invalid value for 'successCount', must be smaller than or equal to 50.";
            }
            if (!is_null($this->container['successCount']) && ($this->container['successCount'] < 0)) {
                $invalidProperties[] = "invalid value for 'successCount', must be bigger than or equal to 0.";
            }
            if (!is_null($this->container['failureCount']) && ($this->container['failureCount'] > 50)) {
                $invalidProperties[] = "invalid value for 'failureCount', must be smaller than or equal to 50.";
            }
            if (!is_null($this->container['failureCount']) && ($this->container['failureCount'] < 0)) {
                $invalidProperties[] = "invalid value for 'failureCount', must be bigger than or equal to 0.";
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
    * Gets total
    *  **参数解释：** 删除的Pod总数。 **约束限制：** 不涉及。 **取值范围：** [1, 50]。 **默认取值：** 不涉及。
    *
    * @return int|null
    */
    public function getTotal()
    {
        return $this->container['total'];
    }

    /**
    * Sets total
    *
    * @param int|null $total **参数解释：** 删除的Pod总数。 **约束限制：** 不涉及。 **取值范围：** [1, 50]。 **默认取值：** 不涉及。
    *
    * @return $this
    */
    public function setTotal($total)
    {
        $this->container['total'] = $total;
        return $this;
    }

    /**
    * Gets successCount
    *  **参数解释：** 删除成功的Pod数。 **约束限制：** 不涉及。 **取值范围：** [0, 50]。 **默认取值：** 不涉及。
    *
    * @return int|null
    */
    public function getSuccessCount()
    {
        return $this->container['successCount'];
    }

    /**
    * Sets successCount
    *
    * @param int|null $successCount **参数解释：** 删除成功的Pod数。 **约束限制：** 不涉及。 **取值范围：** [0, 50]。 **默认取值：** 不涉及。
    *
    * @return $this
    */
    public function setSuccessCount($successCount)
    {
        $this->container['successCount'] = $successCount;
        return $this;
    }

    /**
    * Gets failureCount
    *  **参数解释：** 删除失败的Pod数。 **约束限制：** 不涉及。 **取值范围：** [0, 50]。 **默认取值：** 不涉及。
    *
    * @return int|null
    */
    public function getFailureCount()
    {
        return $this->container['failureCount'];
    }

    /**
    * Sets failureCount
    *
    * @param int|null $failureCount **参数解释：** 删除失败的Pod数。 **约束限制：** 不涉及。 **取值范围：** [0, 50]。 **默认取值：** 不涉及。
    *
    * @return $this
    */
    public function setFailureCount($failureCount)
    {
        $this->container['failureCount'] = $failureCount;
        return $this;
    }

    /**
    * Gets successItems
    *  **参数解释：** 删除成功的pod ID列表。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    *
    * @return \HuaweiCloud\SDK\ModelArts\V1\Model\BatchDeletePodSuccessItem[]|null
    */
    public function getSuccessItems()
    {
        return $this->container['successItems'];
    }

    /**
    * Sets successItems
    *
    * @param \HuaweiCloud\SDK\ModelArts\V1\Model\BatchDeletePodSuccessItem[]|null $successItems **参数解释：** 删除成功的pod ID列表。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    *
    * @return $this
    */
    public function setSuccessItems($successItems)
    {
        $this->container['successItems'] = $successItems;
        return $this;
    }

    /**
    * Gets failureItems
    *  **参数解释：** 删除失败的pod ID列表。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    *
    * @return \HuaweiCloud\SDK\ModelArts\V1\Model\BatchDeletePodFailureItem[]|null
    */
    public function getFailureItems()
    {
        return $this->container['failureItems'];
    }

    /**
    * Sets failureItems
    *
    * @param \HuaweiCloud\SDK\ModelArts\V1\Model\BatchDeletePodFailureItem[]|null $failureItems **参数解释：** 删除失败的pod ID列表。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    *
    * @return $this
    */
    public function setFailureItems($failureItems)
    {
        $this->container['failureItems'] = $failureItems;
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

