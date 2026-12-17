<?php

namespace HuaweiCloud\SDK\ModelArts\V1\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class NodeFragmentation implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'NodeFragmentation';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * totalNodes  参与统计的节点总数（含NPU/GPU卡的节点）。
    * partiallyAllocatedNodes  部分NPU/GPU被占用节点数。
    * idleNodes  完整资源节点数（全部卡未用）。
    * fullyAllocatedNodes  卡被全部使用的节点。
    * totalCards  总NPU/GPU卡数。
    * usedCards  已用NPU/GPU卡数。
    * fragmentCards  碎片NPU/GPU卡数，节点上使用部分NPU/GPU卡，剩余未使用的卡计入碎片卡数，节点未被使用NPU/GPU的情况不计入碎片卡数。
    * idleNodeCards  完全空闲节点上的全部物理卡。
    * nodePool  节点池名称。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'totalNodes' => 'int',
            'partiallyAllocatedNodes' => 'int',
            'idleNodes' => 'int',
            'fullyAllocatedNodes' => 'int',
            'totalCards' => 'string',
            'usedCards' => 'string',
            'fragmentCards' => 'string',
            'idleNodeCards' => 'string',
            'nodePool' => 'string'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * totalNodes  参与统计的节点总数（含NPU/GPU卡的节点）。
    * partiallyAllocatedNodes  部分NPU/GPU被占用节点数。
    * idleNodes  完整资源节点数（全部卡未用）。
    * fullyAllocatedNodes  卡被全部使用的节点。
    * totalCards  总NPU/GPU卡数。
    * usedCards  已用NPU/GPU卡数。
    * fragmentCards  碎片NPU/GPU卡数，节点上使用部分NPU/GPU卡，剩余未使用的卡计入碎片卡数，节点未被使用NPU/GPU的情况不计入碎片卡数。
    * idleNodeCards  完全空闲节点上的全部物理卡。
    * nodePool  节点池名称。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'totalNodes' => 'int32',
        'partiallyAllocatedNodes' => 'int32',
        'idleNodes' => 'int32',
        'fullyAllocatedNodes' => 'int32',
        'totalCards' => null,
        'usedCards' => null,
        'fragmentCards' => null,
        'idleNodeCards' => null,
        'nodePool' => null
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
    * totalNodes  参与统计的节点总数（含NPU/GPU卡的节点）。
    * partiallyAllocatedNodes  部分NPU/GPU被占用节点数。
    * idleNodes  完整资源节点数（全部卡未用）。
    * fullyAllocatedNodes  卡被全部使用的节点。
    * totalCards  总NPU/GPU卡数。
    * usedCards  已用NPU/GPU卡数。
    * fragmentCards  碎片NPU/GPU卡数，节点上使用部分NPU/GPU卡，剩余未使用的卡计入碎片卡数，节点未被使用NPU/GPU的情况不计入碎片卡数。
    * idleNodeCards  完全空闲节点上的全部物理卡。
    * nodePool  节点池名称。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'totalNodes' => 'totalNodes',
            'partiallyAllocatedNodes' => 'partiallyAllocatedNodes',
            'idleNodes' => 'idleNodes',
            'fullyAllocatedNodes' => 'fullyAllocatedNodes',
            'totalCards' => 'totalCards',
            'usedCards' => 'usedCards',
            'fragmentCards' => 'fragmentCards',
            'idleNodeCards' => 'idleNodeCards',
            'nodePool' => 'nodePool'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * totalNodes  参与统计的节点总数（含NPU/GPU卡的节点）。
    * partiallyAllocatedNodes  部分NPU/GPU被占用节点数。
    * idleNodes  完整资源节点数（全部卡未用）。
    * fullyAllocatedNodes  卡被全部使用的节点。
    * totalCards  总NPU/GPU卡数。
    * usedCards  已用NPU/GPU卡数。
    * fragmentCards  碎片NPU/GPU卡数，节点上使用部分NPU/GPU卡，剩余未使用的卡计入碎片卡数，节点未被使用NPU/GPU的情况不计入碎片卡数。
    * idleNodeCards  完全空闲节点上的全部物理卡。
    * nodePool  节点池名称。
    *
    * @var string[]
    */
    protected static $setters = [
            'totalNodes' => 'setTotalNodes',
            'partiallyAllocatedNodes' => 'setPartiallyAllocatedNodes',
            'idleNodes' => 'setIdleNodes',
            'fullyAllocatedNodes' => 'setFullyAllocatedNodes',
            'totalCards' => 'setTotalCards',
            'usedCards' => 'setUsedCards',
            'fragmentCards' => 'setFragmentCards',
            'idleNodeCards' => 'setIdleNodeCards',
            'nodePool' => 'setNodePool'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * totalNodes  参与统计的节点总数（含NPU/GPU卡的节点）。
    * partiallyAllocatedNodes  部分NPU/GPU被占用节点数。
    * idleNodes  完整资源节点数（全部卡未用）。
    * fullyAllocatedNodes  卡被全部使用的节点。
    * totalCards  总NPU/GPU卡数。
    * usedCards  已用NPU/GPU卡数。
    * fragmentCards  碎片NPU/GPU卡数，节点上使用部分NPU/GPU卡，剩余未使用的卡计入碎片卡数，节点未被使用NPU/GPU的情况不计入碎片卡数。
    * idleNodeCards  完全空闲节点上的全部物理卡。
    * nodePool  节点池名称。
    *
    * @var string[]
    */
    protected static $getters = [
            'totalNodes' => 'getTotalNodes',
            'partiallyAllocatedNodes' => 'getPartiallyAllocatedNodes',
            'idleNodes' => 'getIdleNodes',
            'fullyAllocatedNodes' => 'getFullyAllocatedNodes',
            'totalCards' => 'getTotalCards',
            'usedCards' => 'getUsedCards',
            'fragmentCards' => 'getFragmentCards',
            'idleNodeCards' => 'getIdleNodeCards',
            'nodePool' => 'getNodePool'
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
        $this->container['totalNodes'] = isset($data['totalNodes']) ? $data['totalNodes'] : null;
        $this->container['partiallyAllocatedNodes'] = isset($data['partiallyAllocatedNodes']) ? $data['partiallyAllocatedNodes'] : null;
        $this->container['idleNodes'] = isset($data['idleNodes']) ? $data['idleNodes'] : null;
        $this->container['fullyAllocatedNodes'] = isset($data['fullyAllocatedNodes']) ? $data['fullyAllocatedNodes'] : null;
        $this->container['totalCards'] = isset($data['totalCards']) ? $data['totalCards'] : null;
        $this->container['usedCards'] = isset($data['usedCards']) ? $data['usedCards'] : null;
        $this->container['fragmentCards'] = isset($data['fragmentCards']) ? $data['fragmentCards'] : null;
        $this->container['idleNodeCards'] = isset($data['idleNodeCards']) ? $data['idleNodeCards'] : null;
        $this->container['nodePool'] = isset($data['nodePool']) ? $data['nodePool'] : null;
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
    * Gets totalNodes
    *  参与统计的节点总数（含NPU/GPU卡的节点）。
    *
    * @return int|null
    */
    public function getTotalNodes()
    {
        return $this->container['totalNodes'];
    }

    /**
    * Sets totalNodes
    *
    * @param int|null $totalNodes 参与统计的节点总数（含NPU/GPU卡的节点）。
    *
    * @return $this
    */
    public function setTotalNodes($totalNodes)
    {
        $this->container['totalNodes'] = $totalNodes;
        return $this;
    }

    /**
    * Gets partiallyAllocatedNodes
    *  部分NPU/GPU被占用节点数。
    *
    * @return int|null
    */
    public function getPartiallyAllocatedNodes()
    {
        return $this->container['partiallyAllocatedNodes'];
    }

    /**
    * Sets partiallyAllocatedNodes
    *
    * @param int|null $partiallyAllocatedNodes 部分NPU/GPU被占用节点数。
    *
    * @return $this
    */
    public function setPartiallyAllocatedNodes($partiallyAllocatedNodes)
    {
        $this->container['partiallyAllocatedNodes'] = $partiallyAllocatedNodes;
        return $this;
    }

    /**
    * Gets idleNodes
    *  完整资源节点数（全部卡未用）。
    *
    * @return int|null
    */
    public function getIdleNodes()
    {
        return $this->container['idleNodes'];
    }

    /**
    * Sets idleNodes
    *
    * @param int|null $idleNodes 完整资源节点数（全部卡未用）。
    *
    * @return $this
    */
    public function setIdleNodes($idleNodes)
    {
        $this->container['idleNodes'] = $idleNodes;
        return $this;
    }

    /**
    * Gets fullyAllocatedNodes
    *  卡被全部使用的节点。
    *
    * @return int|null
    */
    public function getFullyAllocatedNodes()
    {
        return $this->container['fullyAllocatedNodes'];
    }

    /**
    * Sets fullyAllocatedNodes
    *
    * @param int|null $fullyAllocatedNodes 卡被全部使用的节点。
    *
    * @return $this
    */
    public function setFullyAllocatedNodes($fullyAllocatedNodes)
    {
        $this->container['fullyAllocatedNodes'] = $fullyAllocatedNodes;
        return $this;
    }

    /**
    * Gets totalCards
    *  总NPU/GPU卡数。
    *
    * @return string|null
    */
    public function getTotalCards()
    {
        return $this->container['totalCards'];
    }

    /**
    * Sets totalCards
    *
    * @param string|null $totalCards 总NPU/GPU卡数。
    *
    * @return $this
    */
    public function setTotalCards($totalCards)
    {
        $this->container['totalCards'] = $totalCards;
        return $this;
    }

    /**
    * Gets usedCards
    *  已用NPU/GPU卡数。
    *
    * @return string|null
    */
    public function getUsedCards()
    {
        return $this->container['usedCards'];
    }

    /**
    * Sets usedCards
    *
    * @param string|null $usedCards 已用NPU/GPU卡数。
    *
    * @return $this
    */
    public function setUsedCards($usedCards)
    {
        $this->container['usedCards'] = $usedCards;
        return $this;
    }

    /**
    * Gets fragmentCards
    *  碎片NPU/GPU卡数，节点上使用部分NPU/GPU卡，剩余未使用的卡计入碎片卡数，节点未被使用NPU/GPU的情况不计入碎片卡数。
    *
    * @return string|null
    */
    public function getFragmentCards()
    {
        return $this->container['fragmentCards'];
    }

    /**
    * Sets fragmentCards
    *
    * @param string|null $fragmentCards 碎片NPU/GPU卡数，节点上使用部分NPU/GPU卡，剩余未使用的卡计入碎片卡数，节点未被使用NPU/GPU的情况不计入碎片卡数。
    *
    * @return $this
    */
    public function setFragmentCards($fragmentCards)
    {
        $this->container['fragmentCards'] = $fragmentCards;
        return $this;
    }

    /**
    * Gets idleNodeCards
    *  完全空闲节点上的全部物理卡。
    *
    * @return string|null
    */
    public function getIdleNodeCards()
    {
        return $this->container['idleNodeCards'];
    }

    /**
    * Sets idleNodeCards
    *
    * @param string|null $idleNodeCards 完全空闲节点上的全部物理卡。
    *
    * @return $this
    */
    public function setIdleNodeCards($idleNodeCards)
    {
        $this->container['idleNodeCards'] = $idleNodeCards;
        return $this;
    }

    /**
    * Gets nodePool
    *  节点池名称。
    *
    * @return string|null
    */
    public function getNodePool()
    {
        return $this->container['nodePool'];
    }

    /**
    * Sets nodePool
    *
    * @param string|null $nodePool 节点池名称。
    *
    * @return $this
    */
    public function setNodePool($nodePool)
    {
        $this->container['nodePool'] = $nodePool;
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

