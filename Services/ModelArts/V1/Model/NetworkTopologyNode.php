<?php

namespace HuaweiCloud\SDK\ModelArts\V1\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class NetworkTopologyNode implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'NetworkTopologyNode';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * type  拓扑层级类型,可扩展。当前取值如下： - roce：参数面网络 - superpod：超平面网络 - rack：机柜（仅A5机型存在）
    * count  该层级下所有节点总数。
    * availableCount  该层级下可用节点数（状态为Available且非HA冗余的节点）。
    * resourceflavor  资源规格名称。
    * labelkey  对应的节点标签键。
    * labelvalue  对应的节点标签值。
    * subs  子拓扑节点列表。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'type' => 'string',
            'count' => 'int',
            'availableCount' => 'int',
            'resourceflavor' => 'string',
            'labelkey' => 'string',
            'labelvalue' => 'string',
            'subs' => '\HuaweiCloud\SDK\ModelArts\V1\Model\NetworkTopologyNode[]'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * type  拓扑层级类型,可扩展。当前取值如下： - roce：参数面网络 - superpod：超平面网络 - rack：机柜（仅A5机型存在）
    * count  该层级下所有节点总数。
    * availableCount  该层级下可用节点数（状态为Available且非HA冗余的节点）。
    * resourceflavor  资源规格名称。
    * labelkey  对应的节点标签键。
    * labelvalue  对应的节点标签值。
    * subs  子拓扑节点列表。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'type' => null,
        'count' => 'int32',
        'availableCount' => 'int32',
        'resourceflavor' => null,
        'labelkey' => null,
        'labelvalue' => null,
        'subs' => null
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
    * type  拓扑层级类型,可扩展。当前取值如下： - roce：参数面网络 - superpod：超平面网络 - rack：机柜（仅A5机型存在）
    * count  该层级下所有节点总数。
    * availableCount  该层级下可用节点数（状态为Available且非HA冗余的节点）。
    * resourceflavor  资源规格名称。
    * labelkey  对应的节点标签键。
    * labelvalue  对应的节点标签值。
    * subs  子拓扑节点列表。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'type' => 'type',
            'count' => 'count',
            'availableCount' => 'availableCount',
            'resourceflavor' => 'resourceflavor',
            'labelkey' => 'labelkey',
            'labelvalue' => 'labelvalue',
            'subs' => 'subs'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * type  拓扑层级类型,可扩展。当前取值如下： - roce：参数面网络 - superpod：超平面网络 - rack：机柜（仅A5机型存在）
    * count  该层级下所有节点总数。
    * availableCount  该层级下可用节点数（状态为Available且非HA冗余的节点）。
    * resourceflavor  资源规格名称。
    * labelkey  对应的节点标签键。
    * labelvalue  对应的节点标签值。
    * subs  子拓扑节点列表。
    *
    * @var string[]
    */
    protected static $setters = [
            'type' => 'setType',
            'count' => 'setCount',
            'availableCount' => 'setAvailableCount',
            'resourceflavor' => 'setResourceflavor',
            'labelkey' => 'setLabelkey',
            'labelvalue' => 'setLabelvalue',
            'subs' => 'setSubs'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * type  拓扑层级类型,可扩展。当前取值如下： - roce：参数面网络 - superpod：超平面网络 - rack：机柜（仅A5机型存在）
    * count  该层级下所有节点总数。
    * availableCount  该层级下可用节点数（状态为Available且非HA冗余的节点）。
    * resourceflavor  资源规格名称。
    * labelkey  对应的节点标签键。
    * labelvalue  对应的节点标签值。
    * subs  子拓扑节点列表。
    *
    * @var string[]
    */
    protected static $getters = [
            'type' => 'getType',
            'count' => 'getCount',
            'availableCount' => 'getAvailableCount',
            'resourceflavor' => 'getResourceflavor',
            'labelkey' => 'getLabelkey',
            'labelvalue' => 'getLabelvalue',
            'subs' => 'getSubs'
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
        $this->container['type'] = isset($data['type']) ? $data['type'] : null;
        $this->container['count'] = isset($data['count']) ? $data['count'] : null;
        $this->container['availableCount'] = isset($data['availableCount']) ? $data['availableCount'] : null;
        $this->container['resourceflavor'] = isset($data['resourceflavor']) ? $data['resourceflavor'] : null;
        $this->container['labelkey'] = isset($data['labelkey']) ? $data['labelkey'] : null;
        $this->container['labelvalue'] = isset($data['labelvalue']) ? $data['labelvalue'] : null;
        $this->container['subs'] = isset($data['subs']) ? $data['subs'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['type'] === null) {
            $invalidProperties[] = "'type' can't be null";
        }
            if ((mb_strlen($this->container['type']) > 20)) {
                $invalidProperties[] = "invalid value for 'type', the character length must be smaller than or equal to 20.";
            }
            if ((mb_strlen($this->container['type']) < 1)) {
                $invalidProperties[] = "invalid value for 'type', the character length must be bigger than or equal to 1.";
            }
        if ($this->container['count'] === null) {
            $invalidProperties[] = "'count' can't be null";
        }
            if (($this->container['count'] > 3000)) {
                $invalidProperties[] = "invalid value for 'count', must be smaller than or equal to 3000.";
            }
            if (($this->container['count'] < 0)) {
                $invalidProperties[] = "invalid value for 'count', must be bigger than or equal to 0.";
            }
        if ($this->container['availableCount'] === null) {
            $invalidProperties[] = "'availableCount' can't be null";
        }
            if (($this->container['availableCount'] > 3000)) {
                $invalidProperties[] = "invalid value for 'availableCount', must be smaller than or equal to 3000.";
            }
            if (($this->container['availableCount'] < 0)) {
                $invalidProperties[] = "invalid value for 'availableCount', must be bigger than or equal to 0.";
            }
        if ($this->container['resourceflavor'] === null) {
            $invalidProperties[] = "'resourceflavor' can't be null";
        }
            if ((mb_strlen($this->container['resourceflavor']) > 256)) {
                $invalidProperties[] = "invalid value for 'resourceflavor', the character length must be smaller than or equal to 256.";
            }
            if ((mb_strlen($this->container['resourceflavor']) < 0)) {
                $invalidProperties[] = "invalid value for 'resourceflavor', the character length must be bigger than or equal to 0.";
            }
        if ($this->container['labelkey'] === null) {
            $invalidProperties[] = "'labelkey' can't be null";
        }
            if ((mb_strlen($this->container['labelkey']) > 256)) {
                $invalidProperties[] = "invalid value for 'labelkey', the character length must be smaller than or equal to 256.";
            }
            if ((mb_strlen($this->container['labelkey']) < 0)) {
                $invalidProperties[] = "invalid value for 'labelkey', the character length must be bigger than or equal to 0.";
            }
        if ($this->container['labelvalue'] === null) {
            $invalidProperties[] = "'labelvalue' can't be null";
        }
            if ((mb_strlen($this->container['labelvalue']) > 256)) {
                $invalidProperties[] = "invalid value for 'labelvalue', the character length must be smaller than or equal to 256.";
            }
            if ((mb_strlen($this->container['labelvalue']) < 0)) {
                $invalidProperties[] = "invalid value for 'labelvalue', the character length must be bigger than or equal to 0.";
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
    * Gets type
    *  拓扑层级类型,可扩展。当前取值如下： - roce：参数面网络 - superpod：超平面网络 - rack：机柜（仅A5机型存在）
    *
    * @return string
    */
    public function getType()
    {
        return $this->container['type'];
    }

    /**
    * Sets type
    *
    * @param string $type 拓扑层级类型,可扩展。当前取值如下： - roce：参数面网络 - superpod：超平面网络 - rack：机柜（仅A5机型存在）
    *
    * @return $this
    */
    public function setType($type)
    {
        $this->container['type'] = $type;
        return $this;
    }

    /**
    * Gets count
    *  该层级下所有节点总数。
    *
    * @return int
    */
    public function getCount()
    {
        return $this->container['count'];
    }

    /**
    * Sets count
    *
    * @param int $count 该层级下所有节点总数。
    *
    * @return $this
    */
    public function setCount($count)
    {
        $this->container['count'] = $count;
        return $this;
    }

    /**
    * Gets availableCount
    *  该层级下可用节点数（状态为Available且非HA冗余的节点）。
    *
    * @return int
    */
    public function getAvailableCount()
    {
        return $this->container['availableCount'];
    }

    /**
    * Sets availableCount
    *
    * @param int $availableCount 该层级下可用节点数（状态为Available且非HA冗余的节点）。
    *
    * @return $this
    */
    public function setAvailableCount($availableCount)
    {
        $this->container['availableCount'] = $availableCount;
        return $this;
    }

    /**
    * Gets resourceflavor
    *  资源规格名称。
    *
    * @return string
    */
    public function getResourceflavor()
    {
        return $this->container['resourceflavor'];
    }

    /**
    * Sets resourceflavor
    *
    * @param string $resourceflavor 资源规格名称。
    *
    * @return $this
    */
    public function setResourceflavor($resourceflavor)
    {
        $this->container['resourceflavor'] = $resourceflavor;
        return $this;
    }

    /**
    * Gets labelkey
    *  对应的节点标签键。
    *
    * @return string
    */
    public function getLabelkey()
    {
        return $this->container['labelkey'];
    }

    /**
    * Sets labelkey
    *
    * @param string $labelkey 对应的节点标签键。
    *
    * @return $this
    */
    public function setLabelkey($labelkey)
    {
        $this->container['labelkey'] = $labelkey;
        return $this;
    }

    /**
    * Gets labelvalue
    *  对应的节点标签值。
    *
    * @return string
    */
    public function getLabelvalue()
    {
        return $this->container['labelvalue'];
    }

    /**
    * Sets labelvalue
    *
    * @param string $labelvalue 对应的节点标签值。
    *
    * @return $this
    */
    public function setLabelvalue($labelvalue)
    {
        $this->container['labelvalue'] = $labelvalue;
        return $this;
    }

    /**
    * Gets subs
    *  子拓扑节点列表。
    *
    * @return \HuaweiCloud\SDK\ModelArts\V1\Model\NetworkTopologyNode[]|null
    */
    public function getSubs()
    {
        return $this->container['subs'];
    }

    /**
    * Sets subs
    *
    * @param \HuaweiCloud\SDK\ModelArts\V1\Model\NetworkTopologyNode[]|null $subs 子拓扑节点列表。
    *
    * @return $this
    */
    public function setSubs($subs)
    {
        $this->container['subs'] = $subs;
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

