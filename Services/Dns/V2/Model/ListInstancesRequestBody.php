<?php

namespace HuaweiCloud\SDK\Dns\V2\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class ListInstancesRequestBody implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'ListInstancesRequestBody';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * dimName  **参数解释：** DNS批量查询接口支持查询的维度。 该字段为字符串数组，每个元素为一个维度名称，用于按维度筛选监控实例。支持的维度取值： - dns_public_zone_id：公网域名ID - dns_public_recordset_id：公网记录集ID，需与dns_public_zone_id组合使用 - dns_private_zone_id：内网域名ID - vpc_id：VPC ID，需与dns_private_zone_id组合使用  **约束限制：** 不涉及。
    * ids  **参数解释：** DNS上报的资源ID列表。二维数组，外层数组每个元素为一个资源ID组合，内层子数组的元素顺序与dim_name中的维度顺序一一对应。 获取方式：通过查询公网域名列表（ListPublicZones）或内网域名列表（ListPrivateZones）接口获取。 **约束限制：** 当dim_name为组合维度（如dns_public_zone_id与dns_public_recordset_id）时，每个内层子数组需按dim_name的维度顺序提供对应数量的ID。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'dimName' => 'string[]',
            'ids' => 'string[][]'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * dimName  **参数解释：** DNS批量查询接口支持查询的维度。 该字段为字符串数组，每个元素为一个维度名称，用于按维度筛选监控实例。支持的维度取值： - dns_public_zone_id：公网域名ID - dns_public_recordset_id：公网记录集ID，需与dns_public_zone_id组合使用 - dns_private_zone_id：内网域名ID - vpc_id：VPC ID，需与dns_private_zone_id组合使用  **约束限制：** 不涉及。
    * ids  **参数解释：** DNS上报的资源ID列表。二维数组，外层数组每个元素为一个资源ID组合，内层子数组的元素顺序与dim_name中的维度顺序一一对应。 获取方式：通过查询公网域名列表（ListPublicZones）或内网域名列表（ListPrivateZones）接口获取。 **约束限制：** 当dim_name为组合维度（如dns_public_zone_id与dns_public_recordset_id）时，每个内层子数组需按dim_name的维度顺序提供对应数量的ID。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'dimName' => null,
        'ids' => null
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
    * dimName  **参数解释：** DNS批量查询接口支持查询的维度。 该字段为字符串数组，每个元素为一个维度名称，用于按维度筛选监控实例。支持的维度取值： - dns_public_zone_id：公网域名ID - dns_public_recordset_id：公网记录集ID，需与dns_public_zone_id组合使用 - dns_private_zone_id：内网域名ID - vpc_id：VPC ID，需与dns_private_zone_id组合使用  **约束限制：** 不涉及。
    * ids  **参数解释：** DNS上报的资源ID列表。二维数组，外层数组每个元素为一个资源ID组合，内层子数组的元素顺序与dim_name中的维度顺序一一对应。 获取方式：通过查询公网域名列表（ListPublicZones）或内网域名列表（ListPrivateZones）接口获取。 **约束限制：** 当dim_name为组合维度（如dns_public_zone_id与dns_public_recordset_id）时，每个内层子数组需按dim_name的维度顺序提供对应数量的ID。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'dimName' => 'dim_name',
            'ids' => 'ids'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * dimName  **参数解释：** DNS批量查询接口支持查询的维度。 该字段为字符串数组，每个元素为一个维度名称，用于按维度筛选监控实例。支持的维度取值： - dns_public_zone_id：公网域名ID - dns_public_recordset_id：公网记录集ID，需与dns_public_zone_id组合使用 - dns_private_zone_id：内网域名ID - vpc_id：VPC ID，需与dns_private_zone_id组合使用  **约束限制：** 不涉及。
    * ids  **参数解释：** DNS上报的资源ID列表。二维数组，外层数组每个元素为一个资源ID组合，内层子数组的元素顺序与dim_name中的维度顺序一一对应。 获取方式：通过查询公网域名列表（ListPublicZones）或内网域名列表（ListPrivateZones）接口获取。 **约束限制：** 当dim_name为组合维度（如dns_public_zone_id与dns_public_recordset_id）时，每个内层子数组需按dim_name的维度顺序提供对应数量的ID。
    *
    * @var string[]
    */
    protected static $setters = [
            'dimName' => 'setDimName',
            'ids' => 'setIds'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * dimName  **参数解释：** DNS批量查询接口支持查询的维度。 该字段为字符串数组，每个元素为一个维度名称，用于按维度筛选监控实例。支持的维度取值： - dns_public_zone_id：公网域名ID - dns_public_recordset_id：公网记录集ID，需与dns_public_zone_id组合使用 - dns_private_zone_id：内网域名ID - vpc_id：VPC ID，需与dns_private_zone_id组合使用  **约束限制：** 不涉及。
    * ids  **参数解释：** DNS上报的资源ID列表。二维数组，外层数组每个元素为一个资源ID组合，内层子数组的元素顺序与dim_name中的维度顺序一一对应。 获取方式：通过查询公网域名列表（ListPublicZones）或内网域名列表（ListPrivateZones）接口获取。 **约束限制：** 当dim_name为组合维度（如dns_public_zone_id与dns_public_recordset_id）时，每个内层子数组需按dim_name的维度顺序提供对应数量的ID。
    *
    * @var string[]
    */
    protected static $getters = [
            'dimName' => 'getDimName',
            'ids' => 'getIds'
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
        $this->container['dimName'] = isset($data['dimName']) ? $data['dimName'] : null;
        $this->container['ids'] = isset($data['ids']) ? $data['ids'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['dimName'] === null) {
            $invalidProperties[] = "'dimName' can't be null";
        }
        if ($this->container['ids'] === null) {
            $invalidProperties[] = "'ids' can't be null";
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
    * Gets dimName
    *  **参数解释：** DNS批量查询接口支持查询的维度。 该字段为字符串数组，每个元素为一个维度名称，用于按维度筛选监控实例。支持的维度取值： - dns_public_zone_id：公网域名ID - dns_public_recordset_id：公网记录集ID，需与dns_public_zone_id组合使用 - dns_private_zone_id：内网域名ID - vpc_id：VPC ID，需与dns_private_zone_id组合使用  **约束限制：** 不涉及。
    *
    * @return string[]
    */
    public function getDimName()
    {
        return $this->container['dimName'];
    }

    /**
    * Sets dimName
    *
    * @param string[] $dimName **参数解释：** DNS批量查询接口支持查询的维度。 该字段为字符串数组，每个元素为一个维度名称，用于按维度筛选监控实例。支持的维度取值： - dns_public_zone_id：公网域名ID - dns_public_recordset_id：公网记录集ID，需与dns_public_zone_id组合使用 - dns_private_zone_id：内网域名ID - vpc_id：VPC ID，需与dns_private_zone_id组合使用  **约束限制：** 不涉及。
    *
    * @return $this
    */
    public function setDimName($dimName)
    {
        $this->container['dimName'] = $dimName;
        return $this;
    }

    /**
    * Gets ids
    *  **参数解释：** DNS上报的资源ID列表。二维数组，外层数组每个元素为一个资源ID组合，内层子数组的元素顺序与dim_name中的维度顺序一一对应。 获取方式：通过查询公网域名列表（ListPublicZones）或内网域名列表（ListPrivateZones）接口获取。 **约束限制：** 当dim_name为组合维度（如dns_public_zone_id与dns_public_recordset_id）时，每个内层子数组需按dim_name的维度顺序提供对应数量的ID。
    *
    * @return string[][]
    */
    public function getIds()
    {
        return $this->container['ids'];
    }

    /**
    * Sets ids
    *
    * @param string[][] $ids **参数解释：** DNS上报的资源ID列表。二维数组，外层数组每个元素为一个资源ID组合，内层子数组的元素顺序与dim_name中的维度顺序一一对应。 获取方式：通过查询公网域名列表（ListPublicZones）或内网域名列表（ListPrivateZones）接口获取。 **约束限制：** 当dim_name为组合维度（如dns_public_zone_id与dns_public_recordset_id）时，每个内层子数组需按dim_name的维度顺序提供对应数量的ID。
    *
    * @return $this
    */
    public function setIds($ids)
    {
        $this->container['ids'] = $ids;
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

