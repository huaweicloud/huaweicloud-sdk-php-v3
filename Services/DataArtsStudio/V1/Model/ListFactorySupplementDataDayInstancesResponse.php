<?php

namespace HuaweiCloud\SDK\DataArtsStudio\V1\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class ListFactorySupplementDataDayInstancesResponse implements ModelInterface, ArrayAccess
{
    use SdkResponse;
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'ListFactorySupplementDataDayInstancesResponse';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * msg  **参数解释**： 查询结果信息，成功时为success。 **取值范围**： 长度为0~512个字符。
    * rows  **参数解释**： 该天的作业实例列表。 **取值范围**： 数组元素个数为0~1000个。
    * success  **参数解释**： 查询是否成功。 **取值范围**： true、false。
    * total  **参数解释**： 该天的作业实例总数。 **取值范围**： 大于等于0的整数。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'msg' => 'string',
            'rows' => '\HuaweiCloud\SDK\DataArtsStudio\V1\Model\SupplementDayInstance[]',
            'success' => 'bool',
            'total' => 'int'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * msg  **参数解释**： 查询结果信息，成功时为success。 **取值范围**： 长度为0~512个字符。
    * rows  **参数解释**： 该天的作业实例列表。 **取值范围**： 数组元素个数为0~1000个。
    * success  **参数解释**： 查询是否成功。 **取值范围**： true、false。
    * total  **参数解释**： 该天的作业实例总数。 **取值范围**： 大于等于0的整数。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'msg' => null,
        'rows' => null,
        'success' => null,
        'total' => 'int32'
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
    * msg  **参数解释**： 查询结果信息，成功时为success。 **取值范围**： 长度为0~512个字符。
    * rows  **参数解释**： 该天的作业实例列表。 **取值范围**： 数组元素个数为0~1000个。
    * success  **参数解释**： 查询是否成功。 **取值范围**： true、false。
    * total  **参数解释**： 该天的作业实例总数。 **取值范围**： 大于等于0的整数。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'msg' => 'msg',
            'rows' => 'rows',
            'success' => 'success',
            'total' => 'total'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * msg  **参数解释**： 查询结果信息，成功时为success。 **取值范围**： 长度为0~512个字符。
    * rows  **参数解释**： 该天的作业实例列表。 **取值范围**： 数组元素个数为0~1000个。
    * success  **参数解释**： 查询是否成功。 **取值范围**： true、false。
    * total  **参数解释**： 该天的作业实例总数。 **取值范围**： 大于等于0的整数。
    *
    * @var string[]
    */
    protected static $setters = [
            'msg' => 'setMsg',
            'rows' => 'setRows',
            'success' => 'setSuccess',
            'total' => 'setTotal'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * msg  **参数解释**： 查询结果信息，成功时为success。 **取值范围**： 长度为0~512个字符。
    * rows  **参数解释**： 该天的作业实例列表。 **取值范围**： 数组元素个数为0~1000个。
    * success  **参数解释**： 查询是否成功。 **取值范围**： true、false。
    * total  **参数解释**： 该天的作业实例总数。 **取值范围**： 大于等于0的整数。
    *
    * @var string[]
    */
    protected static $getters = [
            'msg' => 'getMsg',
            'rows' => 'getRows',
            'success' => 'getSuccess',
            'total' => 'getTotal'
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
        $this->container['msg'] = isset($data['msg']) ? $data['msg'] : null;
        $this->container['rows'] = isset($data['rows']) ? $data['rows'] : null;
        $this->container['success'] = isset($data['success']) ? $data['success'] : null;
        $this->container['total'] = isset($data['total']) ? $data['total'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
            if (!is_null($this->container['msg']) && (mb_strlen($this->container['msg']) > 512)) {
                $invalidProperties[] = "invalid value for 'msg', the character length must be smaller than or equal to 512.";
            }
            if (!is_null($this->container['total']) && ($this->container['total'] > 2147483647)) {
                $invalidProperties[] = "invalid value for 'total', must be smaller than or equal to 2147483647.";
            }
            if (!is_null($this->container['total']) && ($this->container['total'] < 0)) {
                $invalidProperties[] = "invalid value for 'total', must be bigger than or equal to 0.";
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
    * Gets msg
    *  **参数解释**： 查询结果信息，成功时为success。 **取值范围**： 长度为0~512个字符。
    *
    * @return string|null
    */
    public function getMsg()
    {
        return $this->container['msg'];
    }

    /**
    * Sets msg
    *
    * @param string|null $msg **参数解释**： 查询结果信息，成功时为success。 **取值范围**： 长度为0~512个字符。
    *
    * @return $this
    */
    public function setMsg($msg)
    {
        $this->container['msg'] = $msg;
        return $this;
    }

    /**
    * Gets rows
    *  **参数解释**： 该天的作业实例列表。 **取值范围**： 数组元素个数为0~1000个。
    *
    * @return \HuaweiCloud\SDK\DataArtsStudio\V1\Model\SupplementDayInstance[]|null
    */
    public function getRows()
    {
        return $this->container['rows'];
    }

    /**
    * Sets rows
    *
    * @param \HuaweiCloud\SDK\DataArtsStudio\V1\Model\SupplementDayInstance[]|null $rows **参数解释**： 该天的作业实例列表。 **取值范围**： 数组元素个数为0~1000个。
    *
    * @return $this
    */
    public function setRows($rows)
    {
        $this->container['rows'] = $rows;
        return $this;
    }

    /**
    * Gets success
    *  **参数解释**： 查询是否成功。 **取值范围**： true、false。
    *
    * @return bool|null
    */
    public function getSuccess()
    {
        return $this->container['success'];
    }

    /**
    * Sets success
    *
    * @param bool|null $success **参数解释**： 查询是否成功。 **取值范围**： true、false。
    *
    * @return $this
    */
    public function setSuccess($success)
    {
        $this->container['success'] = $success;
        return $this;
    }

    /**
    * Gets total
    *  **参数解释**： 该天的作业实例总数。 **取值范围**： 大于等于0的整数。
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
    * @param int|null $total **参数解释**： 该天的作业实例总数。 **取值范围**： 大于等于0的整数。
    *
    * @return $this
    */
    public function setTotal($total)
    {
        $this->container['total'] = $total;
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

