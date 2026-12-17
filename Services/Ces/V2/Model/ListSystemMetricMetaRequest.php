<?php

namespace HuaweiCloud\SDK\Ces\V2\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class ListSystemMetricMetaRequest implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'ListSystemMetricMetaRequest';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * language  **参数解释** 语种。 **约束限制** 不涉及。 **取值范围** - zh-cn：中文简体 - en-us：英语 - pt-br：葡萄牙语 - es-us：西班牙语 **默认取值** 不涉及
    * namespace  **参数解释** 云服务命名空间。 **约束限制** 不涉及 **取值范围** 长度范围[3,32]，以字母开头，中间用\".\"分隔，分隔后每部分以字母开头，由字母、数字、下划线组成。 **默认取值** 不涉及
    * dimName  **参数解释** 维度名，多维度场景时维度名之间逗号分隔，例如：instance_id,node_id。 **约束限制** 不涉及 **取值范围** 多维度用\",\"分隔，只能包含0-9、a-z、A-Z、_、-、#、/、(、)，每个维度的最大长度为32。字符串总长度最小为1，最大为131。 **默认取值** 不涉及
    * metricName  **参数解释** 系统指标名。 **约束限制** 不涉及 **取值范围** 长度范围[1,96]，以字母开头，由字母、数字、下划线、中划线组成。 **默认取值** 不涉及
    * offset  **参数解释** 分页偏移量。 **约束限制** 不涉及 **取值范围** 最小值0，最大值999999999。 **默认取值** 0
    * limit  **参数解释** 分页大小。 **约束限制** 不涉及。 **取值范围** 在[1,2000]区间内。 **默认取值** 1000
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'language' => 'string',
            'namespace' => 'string',
            'dimName' => 'string',
            'metricName' => 'string',
            'offset' => 'int',
            'limit' => 'int'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * language  **参数解释** 语种。 **约束限制** 不涉及。 **取值范围** - zh-cn：中文简体 - en-us：英语 - pt-br：葡萄牙语 - es-us：西班牙语 **默认取值** 不涉及
    * namespace  **参数解释** 云服务命名空间。 **约束限制** 不涉及 **取值范围** 长度范围[3,32]，以字母开头，中间用\".\"分隔，分隔后每部分以字母开头，由字母、数字、下划线组成。 **默认取值** 不涉及
    * dimName  **参数解释** 维度名，多维度场景时维度名之间逗号分隔，例如：instance_id,node_id。 **约束限制** 不涉及 **取值范围** 多维度用\",\"分隔，只能包含0-9、a-z、A-Z、_、-、#、/、(、)，每个维度的最大长度为32。字符串总长度最小为1，最大为131。 **默认取值** 不涉及
    * metricName  **参数解释** 系统指标名。 **约束限制** 不涉及 **取值范围** 长度范围[1,96]，以字母开头，由字母、数字、下划线、中划线组成。 **默认取值** 不涉及
    * offset  **参数解释** 分页偏移量。 **约束限制** 不涉及 **取值范围** 最小值0，最大值999999999。 **默认取值** 0
    * limit  **参数解释** 分页大小。 **约束限制** 不涉及。 **取值范围** 在[1,2000]区间内。 **默认取值** 1000
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'language' => null,
        'namespace' => null,
        'dimName' => null,
        'metricName' => null,
        'offset' => null,
        'limit' => null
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
    * language  **参数解释** 语种。 **约束限制** 不涉及。 **取值范围** - zh-cn：中文简体 - en-us：英语 - pt-br：葡萄牙语 - es-us：西班牙语 **默认取值** 不涉及
    * namespace  **参数解释** 云服务命名空间。 **约束限制** 不涉及 **取值范围** 长度范围[3,32]，以字母开头，中间用\".\"分隔，分隔后每部分以字母开头，由字母、数字、下划线组成。 **默认取值** 不涉及
    * dimName  **参数解释** 维度名，多维度场景时维度名之间逗号分隔，例如：instance_id,node_id。 **约束限制** 不涉及 **取值范围** 多维度用\",\"分隔，只能包含0-9、a-z、A-Z、_、-、#、/、(、)，每个维度的最大长度为32。字符串总长度最小为1，最大为131。 **默认取值** 不涉及
    * metricName  **参数解释** 系统指标名。 **约束限制** 不涉及 **取值范围** 长度范围[1,96]，以字母开头，由字母、数字、下划线、中划线组成。 **默认取值** 不涉及
    * offset  **参数解释** 分页偏移量。 **约束限制** 不涉及 **取值范围** 最小值0，最大值999999999。 **默认取值** 0
    * limit  **参数解释** 分页大小。 **约束限制** 不涉及。 **取值范围** 在[1,2000]区间内。 **默认取值** 1000
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'language' => 'language',
            'namespace' => 'namespace',
            'dimName' => 'dim_name',
            'metricName' => 'metric_name',
            'offset' => 'offset',
            'limit' => 'limit'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * language  **参数解释** 语种。 **约束限制** 不涉及。 **取值范围** - zh-cn：中文简体 - en-us：英语 - pt-br：葡萄牙语 - es-us：西班牙语 **默认取值** 不涉及
    * namespace  **参数解释** 云服务命名空间。 **约束限制** 不涉及 **取值范围** 长度范围[3,32]，以字母开头，中间用\".\"分隔，分隔后每部分以字母开头，由字母、数字、下划线组成。 **默认取值** 不涉及
    * dimName  **参数解释** 维度名，多维度场景时维度名之间逗号分隔，例如：instance_id,node_id。 **约束限制** 不涉及 **取值范围** 多维度用\",\"分隔，只能包含0-9、a-z、A-Z、_、-、#、/、(、)，每个维度的最大长度为32。字符串总长度最小为1，最大为131。 **默认取值** 不涉及
    * metricName  **参数解释** 系统指标名。 **约束限制** 不涉及 **取值范围** 长度范围[1,96]，以字母开头，由字母、数字、下划线、中划线组成。 **默认取值** 不涉及
    * offset  **参数解释** 分页偏移量。 **约束限制** 不涉及 **取值范围** 最小值0，最大值999999999。 **默认取值** 0
    * limit  **参数解释** 分页大小。 **约束限制** 不涉及。 **取值范围** 在[1,2000]区间内。 **默认取值** 1000
    *
    * @var string[]
    */
    protected static $setters = [
            'language' => 'setLanguage',
            'namespace' => 'setNamespace',
            'dimName' => 'setDimName',
            'metricName' => 'setMetricName',
            'offset' => 'setOffset',
            'limit' => 'setLimit'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * language  **参数解释** 语种。 **约束限制** 不涉及。 **取值范围** - zh-cn：中文简体 - en-us：英语 - pt-br：葡萄牙语 - es-us：西班牙语 **默认取值** 不涉及
    * namespace  **参数解释** 云服务命名空间。 **约束限制** 不涉及 **取值范围** 长度范围[3,32]，以字母开头，中间用\".\"分隔，分隔后每部分以字母开头，由字母、数字、下划线组成。 **默认取值** 不涉及
    * dimName  **参数解释** 维度名，多维度场景时维度名之间逗号分隔，例如：instance_id,node_id。 **约束限制** 不涉及 **取值范围** 多维度用\",\"分隔，只能包含0-9、a-z、A-Z、_、-、#、/、(、)，每个维度的最大长度为32。字符串总长度最小为1，最大为131。 **默认取值** 不涉及
    * metricName  **参数解释** 系统指标名。 **约束限制** 不涉及 **取值范围** 长度范围[1,96]，以字母开头，由字母、数字、下划线、中划线组成。 **默认取值** 不涉及
    * offset  **参数解释** 分页偏移量。 **约束限制** 不涉及 **取值范围** 最小值0，最大值999999999。 **默认取值** 0
    * limit  **参数解释** 分页大小。 **约束限制** 不涉及。 **取值范围** 在[1,2000]区间内。 **默认取值** 1000
    *
    * @var string[]
    */
    protected static $getters = [
            'language' => 'getLanguage',
            'namespace' => 'getNamespace',
            'dimName' => 'getDimName',
            'metricName' => 'getMetricName',
            'offset' => 'getOffset',
            'limit' => 'getLimit'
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
        $this->container['language'] = isset($data['language']) ? $data['language'] : null;
        $this->container['namespace'] = isset($data['namespace']) ? $data['namespace'] : null;
        $this->container['dimName'] = isset($data['dimName']) ? $data['dimName'] : null;
        $this->container['metricName'] = isset($data['metricName']) ? $data['metricName'] : null;
        $this->container['offset'] = isset($data['offset']) ? $data['offset'] : null;
        $this->container['limit'] = isset($data['limit']) ? $data['limit'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['language'] === null) {
            $invalidProperties[] = "'language' can't be null";
        }
            if (!preg_match("/^(zh-cn|en-us|pt-br|es-us)$/", $this->container['language'])) {
                $invalidProperties[] = "invalid value for 'language', must be conform to the pattern /^(zh-cn|en-us|pt-br|es-us)$/.";
            }
            if (!is_null($this->container['namespace']) && (mb_strlen($this->container['namespace']) > 32)) {
                $invalidProperties[] = "invalid value for 'namespace', the character length must be smaller than or equal to 32.";
            }
            if (!is_null($this->container['namespace']) && (mb_strlen($this->container['namespace']) < 3)) {
                $invalidProperties[] = "invalid value for 'namespace', the character length must be bigger than or equal to 3.";
            }
            if (!is_null($this->container['namespace']) && !preg_match("/^([a-z]|[A-Z]){1}([a-z]|[A-Z]|[0-9]|_)*\\.([a-z]|[A-Z]){1}([a-z]|[A-Z]|[0-9]|_)*$/", $this->container['namespace'])) {
                $invalidProperties[] = "invalid value for 'namespace', must be conform to the pattern /^([a-z]|[A-Z]){1}([a-z]|[A-Z]|[0-9]|_)*\\.([a-z]|[A-Z]){1}([a-z]|[A-Z]|[0-9]|_)*$/.";
            }
            if (!is_null($this->container['dimName']) && (mb_strlen($this->container['dimName']) > 131)) {
                $invalidProperties[] = "invalid value for 'dimName', the character length must be smaller than or equal to 131.";
            }
            if (!is_null($this->container['dimName']) && (mb_strlen($this->container['dimName']) < 1)) {
                $invalidProperties[] = "invalid value for 'dimName', the character length must be bigger than or equal to 1.";
            }
            if (!is_null($this->container['dimName']) && !preg_match("/^([a-z]|[A-Z]|\/|#|\\(|\\)){1}([a-z]|[A-Z]|[0-9]|_|-|\/|#|\\(|\\)){0,31}(,([a-z]|[A-Z]|\/|#|\\(|\\)){1}([a-z]|[A-Z]|[0-9]|_|-|\/|#|\\(|\\)){0,31}){0,3}$/", $this->container['dimName'])) {
                $invalidProperties[] = "invalid value for 'dimName', must be conform to the pattern /^([a-z]|[A-Z]|\/|#|\\(|\\)){1}([a-z]|[A-Z]|[0-9]|_|-|\/|#|\\(|\\)){0,31}(,([a-z]|[A-Z]|\/|#|\\(|\\)){1}([a-z]|[A-Z]|[0-9]|_|-|\/|#|\\(|\\)){0,31}){0,3}$/.";
            }
            if (!is_null($this->container['metricName']) && (mb_strlen($this->container['metricName']) > 96)) {
                $invalidProperties[] = "invalid value for 'metricName', the character length must be smaller than or equal to 96.";
            }
            if (!is_null($this->container['metricName']) && (mb_strlen($this->container['metricName']) < 1)) {
                $invalidProperties[] = "invalid value for 'metricName', the character length must be bigger than or equal to 1.";
            }
            if (!is_null($this->container['metricName']) && !preg_match("/^([A-Za-z]){1}([0-9A-Za-z]|_|-)*$/", $this->container['metricName'])) {
                $invalidProperties[] = "invalid value for 'metricName', must be conform to the pattern /^([A-Za-z]){1}([0-9A-Za-z]|_|-)*$/.";
            }
            if (!is_null($this->container['offset']) && ($this->container['offset'] > 999999999)) {
                $invalidProperties[] = "invalid value for 'offset', must be smaller than or equal to 999999999.";
            }
            if (!is_null($this->container['offset']) && ($this->container['offset'] < 0)) {
                $invalidProperties[] = "invalid value for 'offset', must be bigger than or equal to 0.";
            }
            if (!is_null($this->container['limit']) && ($this->container['limit'] > 2000)) {
                $invalidProperties[] = "invalid value for 'limit', must be smaller than or equal to 2000.";
            }
            if (!is_null($this->container['limit']) && ($this->container['limit'] < 1)) {
                $invalidProperties[] = "invalid value for 'limit', must be bigger than or equal to 1.";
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
    * Gets language
    *  **参数解释** 语种。 **约束限制** 不涉及。 **取值范围** - zh-cn：中文简体 - en-us：英语 - pt-br：葡萄牙语 - es-us：西班牙语 **默认取值** 不涉及
    *
    * @return string
    */
    public function getLanguage()
    {
        return $this->container['language'];
    }

    /**
    * Sets language
    *
    * @param string $language **参数解释** 语种。 **约束限制** 不涉及。 **取值范围** - zh-cn：中文简体 - en-us：英语 - pt-br：葡萄牙语 - es-us：西班牙语 **默认取值** 不涉及
    *
    * @return $this
    */
    public function setLanguage($language)
    {
        $this->container['language'] = $language;
        return $this;
    }

    /**
    * Gets namespace
    *  **参数解释** 云服务命名空间。 **约束限制** 不涉及 **取值范围** 长度范围[3,32]，以字母开头，中间用\".\"分隔，分隔后每部分以字母开头，由字母、数字、下划线组成。 **默认取值** 不涉及
    *
    * @return string|null
    */
    public function getNamespace()
    {
        return $this->container['namespace'];
    }

    /**
    * Sets namespace
    *
    * @param string|null $namespace **参数解释** 云服务命名空间。 **约束限制** 不涉及 **取值范围** 长度范围[3,32]，以字母开头，中间用\".\"分隔，分隔后每部分以字母开头，由字母、数字、下划线组成。 **默认取值** 不涉及
    *
    * @return $this
    */
    public function setNamespace($namespace)
    {
        $this->container['namespace'] = $namespace;
        return $this;
    }

    /**
    * Gets dimName
    *  **参数解释** 维度名，多维度场景时维度名之间逗号分隔，例如：instance_id,node_id。 **约束限制** 不涉及 **取值范围** 多维度用\",\"分隔，只能包含0-9、a-z、A-Z、_、-、#、/、(、)，每个维度的最大长度为32。字符串总长度最小为1，最大为131。 **默认取值** 不涉及
    *
    * @return string|null
    */
    public function getDimName()
    {
        return $this->container['dimName'];
    }

    /**
    * Sets dimName
    *
    * @param string|null $dimName **参数解释** 维度名，多维度场景时维度名之间逗号分隔，例如：instance_id,node_id。 **约束限制** 不涉及 **取值范围** 多维度用\",\"分隔，只能包含0-9、a-z、A-Z、_、-、#、/、(、)，每个维度的最大长度为32。字符串总长度最小为1，最大为131。 **默认取值** 不涉及
    *
    * @return $this
    */
    public function setDimName($dimName)
    {
        $this->container['dimName'] = $dimName;
        return $this;
    }

    /**
    * Gets metricName
    *  **参数解释** 系统指标名。 **约束限制** 不涉及 **取值范围** 长度范围[1,96]，以字母开头，由字母、数字、下划线、中划线组成。 **默认取值** 不涉及
    *
    * @return string|null
    */
    public function getMetricName()
    {
        return $this->container['metricName'];
    }

    /**
    * Sets metricName
    *
    * @param string|null $metricName **参数解释** 系统指标名。 **约束限制** 不涉及 **取值范围** 长度范围[1,96]，以字母开头，由字母、数字、下划线、中划线组成。 **默认取值** 不涉及
    *
    * @return $this
    */
    public function setMetricName($metricName)
    {
        $this->container['metricName'] = $metricName;
        return $this;
    }

    /**
    * Gets offset
    *  **参数解释** 分页偏移量。 **约束限制** 不涉及 **取值范围** 最小值0，最大值999999999。 **默认取值** 0
    *
    * @return int|null
    */
    public function getOffset()
    {
        return $this->container['offset'];
    }

    /**
    * Sets offset
    *
    * @param int|null $offset **参数解释** 分页偏移量。 **约束限制** 不涉及 **取值范围** 最小值0，最大值999999999。 **默认取值** 0
    *
    * @return $this
    */
    public function setOffset($offset)
    {
        $this->container['offset'] = $offset;
        return $this;
    }

    /**
    * Gets limit
    *  **参数解释** 分页大小。 **约束限制** 不涉及。 **取值范围** 在[1,2000]区间内。 **默认取值** 1000
    *
    * @return int|null
    */
    public function getLimit()
    {
        return $this->container['limit'];
    }

    /**
    * Sets limit
    *
    * @param int|null $limit **参数解释** 分页大小。 **约束限制** 不涉及。 **取值范围** 在[1,2000]区间内。 **默认取值** 1000
    *
    * @return $this
    */
    public function setLimit($limit)
    {
        $this->container['limit'] = $limit;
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

