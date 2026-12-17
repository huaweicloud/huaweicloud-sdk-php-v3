<?php

namespace HuaweiCloud\SDK\CloudTable\V3\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class FlavorDetail implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'FlavorDetail';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * flavor  **参数解释**：节点规格，与创建集群请求中 cluster_instance_info.flavor 取值一致，可直接展示，例如 8U32G 表示 8 核 32 GB。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符，只允许字母与数字。 **默认取值**：不涉及。
    * cpu  **参数解释**：vCPU 核数，用于按规格大小排序或筛选。 **约束限制**：不涉及。 **取值范围**：1-1024。 **默认取值**：不涉及。
    * memoryGb  **参数解释**：内存大小，单位 GB，与 cpu 共同构成 flavor。 **约束限制**：不涉及。 **取值范围**：1-8192。 **默认取值**：不涉及。
    * flavorDiskType  **参数解释**：存储类型，对应页面上的存储类型选项，与创建集群请求中 feature_map.flavor_disk_type 取值一致。 **约束限制**：不涉及。 **取值范围**：evs_type（云存储）。 **默认取值**：不涉及。
    * volumeSizeRange  **参数解释**：单节点磁盘容量的可选范围，单位 GB，与创建集群请求中 cluster_instance_info.volume_size 对应。 **约束限制**：不涉及。规格在该区间内自由取值。 **取值范围**：形如 40-32000 的区间字符串。 **默认取值**：不涉及。
    * azStatus  **参数解释**：该规格在本区域各可用区的售卖状态，每个元素是以可用区编码为键、售卖状态为值的对象。 **约束限制**：不涉及。数组覆盖本区域全部可用区，未返回该规格的可用区状态为 sellout。 **取值范围**：数组元素个数 1-64；值取 normal（可售）、sellout（当前不可售）。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'flavor' => 'string',
            'cpu' => 'int',
            'memoryGb' => 'int',
            'flavorDiskType' => 'string',
            'volumeSizeRange' => 'string',
            'azStatus' => 'map[string,string][]'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * flavor  **参数解释**：节点规格，与创建集群请求中 cluster_instance_info.flavor 取值一致，可直接展示，例如 8U32G 表示 8 核 32 GB。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符，只允许字母与数字。 **默认取值**：不涉及。
    * cpu  **参数解释**：vCPU 核数，用于按规格大小排序或筛选。 **约束限制**：不涉及。 **取值范围**：1-1024。 **默认取值**：不涉及。
    * memoryGb  **参数解释**：内存大小，单位 GB，与 cpu 共同构成 flavor。 **约束限制**：不涉及。 **取值范围**：1-8192。 **默认取值**：不涉及。
    * flavorDiskType  **参数解释**：存储类型，对应页面上的存储类型选项，与创建集群请求中 feature_map.flavor_disk_type 取值一致。 **约束限制**：不涉及。 **取值范围**：evs_type（云存储）。 **默认取值**：不涉及。
    * volumeSizeRange  **参数解释**：单节点磁盘容量的可选范围，单位 GB，与创建集群请求中 cluster_instance_info.volume_size 对应。 **约束限制**：不涉及。规格在该区间内自由取值。 **取值范围**：形如 40-32000 的区间字符串。 **默认取值**：不涉及。
    * azStatus  **参数解释**：该规格在本区域各可用区的售卖状态，每个元素是以可用区编码为键、售卖状态为值的对象。 **约束限制**：不涉及。数组覆盖本区域全部可用区，未返回该规格的可用区状态为 sellout。 **取值范围**：数组元素个数 1-64；值取 normal（可售）、sellout（当前不可售）。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'flavor' => null,
        'cpu' => 'int32',
        'memoryGb' => 'int32',
        'flavorDiskType' => null,
        'volumeSizeRange' => null,
        'azStatus' => null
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
    * flavor  **参数解释**：节点规格，与创建集群请求中 cluster_instance_info.flavor 取值一致，可直接展示，例如 8U32G 表示 8 核 32 GB。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符，只允许字母与数字。 **默认取值**：不涉及。
    * cpu  **参数解释**：vCPU 核数，用于按规格大小排序或筛选。 **约束限制**：不涉及。 **取值范围**：1-1024。 **默认取值**：不涉及。
    * memoryGb  **参数解释**：内存大小，单位 GB，与 cpu 共同构成 flavor。 **约束限制**：不涉及。 **取值范围**：1-8192。 **默认取值**：不涉及。
    * flavorDiskType  **参数解释**：存储类型，对应页面上的存储类型选项，与创建集群请求中 feature_map.flavor_disk_type 取值一致。 **约束限制**：不涉及。 **取值范围**：evs_type（云存储）。 **默认取值**：不涉及。
    * volumeSizeRange  **参数解释**：单节点磁盘容量的可选范围，单位 GB，与创建集群请求中 cluster_instance_info.volume_size 对应。 **约束限制**：不涉及。规格在该区间内自由取值。 **取值范围**：形如 40-32000 的区间字符串。 **默认取值**：不涉及。
    * azStatus  **参数解释**：该规格在本区域各可用区的售卖状态，每个元素是以可用区编码为键、售卖状态为值的对象。 **约束限制**：不涉及。数组覆盖本区域全部可用区，未返回该规格的可用区状态为 sellout。 **取值范围**：数组元素个数 1-64；值取 normal（可售）、sellout（当前不可售）。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'flavor' => 'flavor',
            'cpu' => 'cpu',
            'memoryGb' => 'memory_gb',
            'flavorDiskType' => 'flavor_disk_type',
            'volumeSizeRange' => 'volume_size_range',
            'azStatus' => 'az_status'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * flavor  **参数解释**：节点规格，与创建集群请求中 cluster_instance_info.flavor 取值一致，可直接展示，例如 8U32G 表示 8 核 32 GB。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符，只允许字母与数字。 **默认取值**：不涉及。
    * cpu  **参数解释**：vCPU 核数，用于按规格大小排序或筛选。 **约束限制**：不涉及。 **取值范围**：1-1024。 **默认取值**：不涉及。
    * memoryGb  **参数解释**：内存大小，单位 GB，与 cpu 共同构成 flavor。 **约束限制**：不涉及。 **取值范围**：1-8192。 **默认取值**：不涉及。
    * flavorDiskType  **参数解释**：存储类型，对应页面上的存储类型选项，与创建集群请求中 feature_map.flavor_disk_type 取值一致。 **约束限制**：不涉及。 **取值范围**：evs_type（云存储）。 **默认取值**：不涉及。
    * volumeSizeRange  **参数解释**：单节点磁盘容量的可选范围，单位 GB，与创建集群请求中 cluster_instance_info.volume_size 对应。 **约束限制**：不涉及。规格在该区间内自由取值。 **取值范围**：形如 40-32000 的区间字符串。 **默认取值**：不涉及。
    * azStatus  **参数解释**：该规格在本区域各可用区的售卖状态，每个元素是以可用区编码为键、售卖状态为值的对象。 **约束限制**：不涉及。数组覆盖本区域全部可用区，未返回该规格的可用区状态为 sellout。 **取值范围**：数组元素个数 1-64；值取 normal（可售）、sellout（当前不可售）。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $setters = [
            'flavor' => 'setFlavor',
            'cpu' => 'setCpu',
            'memoryGb' => 'setMemoryGb',
            'flavorDiskType' => 'setFlavorDiskType',
            'volumeSizeRange' => 'setVolumeSizeRange',
            'azStatus' => 'setAzStatus'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * flavor  **参数解释**：节点规格，与创建集群请求中 cluster_instance_info.flavor 取值一致，可直接展示，例如 8U32G 表示 8 核 32 GB。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符，只允许字母与数字。 **默认取值**：不涉及。
    * cpu  **参数解释**：vCPU 核数，用于按规格大小排序或筛选。 **约束限制**：不涉及。 **取值范围**：1-1024。 **默认取值**：不涉及。
    * memoryGb  **参数解释**：内存大小，单位 GB，与 cpu 共同构成 flavor。 **约束限制**：不涉及。 **取值范围**：1-8192。 **默认取值**：不涉及。
    * flavorDiskType  **参数解释**：存储类型，对应页面上的存储类型选项，与创建集群请求中 feature_map.flavor_disk_type 取值一致。 **约束限制**：不涉及。 **取值范围**：evs_type（云存储）。 **默认取值**：不涉及。
    * volumeSizeRange  **参数解释**：单节点磁盘容量的可选范围，单位 GB，与创建集群请求中 cluster_instance_info.volume_size 对应。 **约束限制**：不涉及。规格在该区间内自由取值。 **取值范围**：形如 40-32000 的区间字符串。 **默认取值**：不涉及。
    * azStatus  **参数解释**：该规格在本区域各可用区的售卖状态，每个元素是以可用区编码为键、售卖状态为值的对象。 **约束限制**：不涉及。数组覆盖本区域全部可用区，未返回该规格的可用区状态为 sellout。 **取值范围**：数组元素个数 1-64；值取 normal（可售）、sellout（当前不可售）。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $getters = [
            'flavor' => 'getFlavor',
            'cpu' => 'getCpu',
            'memoryGb' => 'getMemoryGb',
            'flavorDiskType' => 'getFlavorDiskType',
            'volumeSizeRange' => 'getVolumeSizeRange',
            'azStatus' => 'getAzStatus'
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
    const FLAVOR_DISK_TYPE_EVS_TYPE = 'evs_type';
    

    /**
    * Gets allowable values of the enum
    *
    * @return string[]
    */
    public function getFlavorDiskTypeAllowableValues()
    {
        return [
            self::FLAVOR_DISK_TYPE_EVS_TYPE,
        ];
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
        $this->container['flavor'] = isset($data['flavor']) ? $data['flavor'] : null;
        $this->container['cpu'] = isset($data['cpu']) ? $data['cpu'] : null;
        $this->container['memoryGb'] = isset($data['memoryGb']) ? $data['memoryGb'] : null;
        $this->container['flavorDiskType'] = isset($data['flavorDiskType']) ? $data['flavorDiskType'] : null;
        $this->container['volumeSizeRange'] = isset($data['volumeSizeRange']) ? $data['volumeSizeRange'] : null;
        $this->container['azStatus'] = isset($data['azStatus']) ? $data['azStatus'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['flavor'] === null) {
            $invalidProperties[] = "'flavor' can't be null";
        }
            if ((mb_strlen($this->container['flavor']) > 64)) {
                $invalidProperties[] = "invalid value for 'flavor', the character length must be smaller than or equal to 64.";
            }
            if ((mb_strlen($this->container['flavor']) < 1)) {
                $invalidProperties[] = "invalid value for 'flavor', the character length must be bigger than or equal to 1.";
            }
        if ($this->container['cpu'] === null) {
            $invalidProperties[] = "'cpu' can't be null";
        }
            if (($this->container['cpu'] > 1024)) {
                $invalidProperties[] = "invalid value for 'cpu', must be smaller than or equal to 1024.";
            }
            if (($this->container['cpu'] < 1)) {
                $invalidProperties[] = "invalid value for 'cpu', must be bigger than or equal to 1.";
            }
        if ($this->container['memoryGb'] === null) {
            $invalidProperties[] = "'memoryGb' can't be null";
        }
            if (($this->container['memoryGb'] > 8192)) {
                $invalidProperties[] = "invalid value for 'memoryGb', must be smaller than or equal to 8192.";
            }
            if (($this->container['memoryGb'] < 1)) {
                $invalidProperties[] = "invalid value for 'memoryGb', must be bigger than or equal to 1.";
            }
        if ($this->container['flavorDiskType'] === null) {
            $invalidProperties[] = "'flavorDiskType' can't be null";
        }
            $allowedValues = $this->getFlavorDiskTypeAllowableValues();
                if (!is_null($this->container['flavorDiskType']) && !in_array($this->container['flavorDiskType'], $allowedValues, true)) {
                $invalidProperties[] = sprintf(
                "invalid value for 'flavorDiskType', must be one of '%s'",
                implode("', '", $allowedValues)
                );
            }

        if ($this->container['volumeSizeRange'] === null) {
            $invalidProperties[] = "'volumeSizeRange' can't be null";
        }
            if (!preg_match("/^[0-9]+-[0-9]+$/", $this->container['volumeSizeRange'])) {
                $invalidProperties[] = "invalid value for 'volumeSizeRange', must be conform to the pattern /^[0-9]+-[0-9]+$/.";
            }
        if ($this->container['azStatus'] === null) {
            $invalidProperties[] = "'azStatus' can't be null";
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
    * Gets flavor
    *  **参数解释**：节点规格，与创建集群请求中 cluster_instance_info.flavor 取值一致，可直接展示，例如 8U32G 表示 8 核 32 GB。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符，只允许字母与数字。 **默认取值**：不涉及。
    *
    * @return string
    */
    public function getFlavor()
    {
        return $this->container['flavor'];
    }

    /**
    * Sets flavor
    *
    * @param string $flavor **参数解释**：节点规格，与创建集群请求中 cluster_instance_info.flavor 取值一致，可直接展示，例如 8U32G 表示 8 核 32 GB。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符，只允许字母与数字。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setFlavor($flavor)
    {
        $this->container['flavor'] = $flavor;
        return $this;
    }

    /**
    * Gets cpu
    *  **参数解释**：vCPU 核数，用于按规格大小排序或筛选。 **约束限制**：不涉及。 **取值范围**：1-1024。 **默认取值**：不涉及。
    *
    * @return int
    */
    public function getCpu()
    {
        return $this->container['cpu'];
    }

    /**
    * Sets cpu
    *
    * @param int $cpu **参数解释**：vCPU 核数，用于按规格大小排序或筛选。 **约束限制**：不涉及。 **取值范围**：1-1024。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setCpu($cpu)
    {
        $this->container['cpu'] = $cpu;
        return $this;
    }

    /**
    * Gets memoryGb
    *  **参数解释**：内存大小，单位 GB，与 cpu 共同构成 flavor。 **约束限制**：不涉及。 **取值范围**：1-8192。 **默认取值**：不涉及。
    *
    * @return int
    */
    public function getMemoryGb()
    {
        return $this->container['memoryGb'];
    }

    /**
    * Sets memoryGb
    *
    * @param int $memoryGb **参数解释**：内存大小，单位 GB，与 cpu 共同构成 flavor。 **约束限制**：不涉及。 **取值范围**：1-8192。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setMemoryGb($memoryGb)
    {
        $this->container['memoryGb'] = $memoryGb;
        return $this;
    }

    /**
    * Gets flavorDiskType
    *  **参数解释**：存储类型，对应页面上的存储类型选项，与创建集群请求中 feature_map.flavor_disk_type 取值一致。 **约束限制**：不涉及。 **取值范围**：evs_type（云存储）。 **默认取值**：不涉及。
    *
    * @return string
    */
    public function getFlavorDiskType()
    {
        return $this->container['flavorDiskType'];
    }

    /**
    * Sets flavorDiskType
    *
    * @param string $flavorDiskType **参数解释**：存储类型，对应页面上的存储类型选项，与创建集群请求中 feature_map.flavor_disk_type 取值一致。 **约束限制**：不涉及。 **取值范围**：evs_type（云存储）。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setFlavorDiskType($flavorDiskType)
    {
        $this->container['flavorDiskType'] = $flavorDiskType;
        return $this;
    }

    /**
    * Gets volumeSizeRange
    *  **参数解释**：单节点磁盘容量的可选范围，单位 GB，与创建集群请求中 cluster_instance_info.volume_size 对应。 **约束限制**：不涉及。规格在该区间内自由取值。 **取值范围**：形如 40-32000 的区间字符串。 **默认取值**：不涉及。
    *
    * @return string
    */
    public function getVolumeSizeRange()
    {
        return $this->container['volumeSizeRange'];
    }

    /**
    * Sets volumeSizeRange
    *
    * @param string $volumeSizeRange **参数解释**：单节点磁盘容量的可选范围，单位 GB，与创建集群请求中 cluster_instance_info.volume_size 对应。 **约束限制**：不涉及。规格在该区间内自由取值。 **取值范围**：形如 40-32000 的区间字符串。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setVolumeSizeRange($volumeSizeRange)
    {
        $this->container['volumeSizeRange'] = $volumeSizeRange;
        return $this;
    }

    /**
    * Gets azStatus
    *  **参数解释**：该规格在本区域各可用区的售卖状态，每个元素是以可用区编码为键、售卖状态为值的对象。 **约束限制**：不涉及。数组覆盖本区域全部可用区，未返回该规格的可用区状态为 sellout。 **取值范围**：数组元素个数 1-64；值取 normal（可售）、sellout（当前不可售）。 **默认取值**：不涉及。
    *
    * @return map[string,string][]
    */
    public function getAzStatus()
    {
        return $this->container['azStatus'];
    }

    /**
    * Sets azStatus
    *
    * @param map[string,string][] $azStatus **参数解释**：该规格在本区域各可用区的售卖状态，每个元素是以可用区编码为键、售卖状态为值的对象。 **约束限制**：不涉及。数组覆盖本区域全部可用区，未返回该规格的可用区状态为 sellout。 **取值范围**：数组元素个数 1-64；值取 normal（可售）、sellout（当前不可售）。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setAzStatus($azStatus)
    {
        $this->container['azStatus'] = $azStatus;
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

