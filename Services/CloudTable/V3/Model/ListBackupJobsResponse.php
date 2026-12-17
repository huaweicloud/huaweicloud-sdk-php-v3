<?php

namespace HuaweiCloud\SDK\CloudTable\V3\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class ListBackupJobsResponse implements ModelInterface, ArrayAccess
{
    use SdkResponse;
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'ListBackupJobsResponse';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * totalCount  **参数解释**：备份任务总数。 **约束限制**：不涉及。 **取值范围**：大于等于 0 的整数。 **默认取值**：不涉及。
    * backupJobs  **参数解释**：备份任务列表。 **约束限制**：不涉及。 **取值范围**：数组元素个数 0-1024。 **默认取值**：不涉及，无匹配数据时返回空数组。
    * xRequestId  xRequestId
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'totalCount' => 'int',
            'backupJobs' => '\HuaweiCloud\SDK\CloudTable\V3\Model\BackupJob[]',
            'xRequestId' => 'string'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * totalCount  **参数解释**：备份任务总数。 **约束限制**：不涉及。 **取值范围**：大于等于 0 的整数。 **默认取值**：不涉及。
    * backupJobs  **参数解释**：备份任务列表。 **约束限制**：不涉及。 **取值范围**：数组元素个数 0-1024。 **默认取值**：不涉及，无匹配数据时返回空数组。
    * xRequestId  xRequestId
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'totalCount' => 'int64',
        'backupJobs' => null,
        'xRequestId' => null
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
    * totalCount  **参数解释**：备份任务总数。 **约束限制**：不涉及。 **取值范围**：大于等于 0 的整数。 **默认取值**：不涉及。
    * backupJobs  **参数解释**：备份任务列表。 **约束限制**：不涉及。 **取值范围**：数组元素个数 0-1024。 **默认取值**：不涉及，无匹配数据时返回空数组。
    * xRequestId  xRequestId
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'totalCount' => 'total_count',
            'backupJobs' => 'backup_jobs',
            'xRequestId' => 'X-Request-Id'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * totalCount  **参数解释**：备份任务总数。 **约束限制**：不涉及。 **取值范围**：大于等于 0 的整数。 **默认取值**：不涉及。
    * backupJobs  **参数解释**：备份任务列表。 **约束限制**：不涉及。 **取值范围**：数组元素个数 0-1024。 **默认取值**：不涉及，无匹配数据时返回空数组。
    * xRequestId  xRequestId
    *
    * @var string[]
    */
    protected static $setters = [
            'totalCount' => 'setTotalCount',
            'backupJobs' => 'setBackupJobs',
            'xRequestId' => 'setXRequestId'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * totalCount  **参数解释**：备份任务总数。 **约束限制**：不涉及。 **取值范围**：大于等于 0 的整数。 **默认取值**：不涉及。
    * backupJobs  **参数解释**：备份任务列表。 **约束限制**：不涉及。 **取值范围**：数组元素个数 0-1024。 **默认取值**：不涉及，无匹配数据时返回空数组。
    * xRequestId  xRequestId
    *
    * @var string[]
    */
    protected static $getters = [
            'totalCount' => 'getTotalCount',
            'backupJobs' => 'getBackupJobs',
            'xRequestId' => 'getXRequestId'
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
        $this->container['totalCount'] = isset($data['totalCount']) ? $data['totalCount'] : null;
        $this->container['backupJobs'] = isset($data['backupJobs']) ? $data['backupJobs'] : null;
        $this->container['xRequestId'] = isset($data['xRequestId']) ? $data['xRequestId'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
            if (!is_null($this->container['totalCount']) && ($this->container['totalCount'] > -9223372036854775616)) {
                $invalidProperties[] = "invalid value for 'totalCount', must be smaller than or equal to -9223372036854775616.";
            }
            if (!is_null($this->container['totalCount']) && ($this->container['totalCount'] < 0)) {
                $invalidProperties[] = "invalid value for 'totalCount', must be bigger than or equal to 0.";
            }
            if (!is_null($this->container['xRequestId']) && (mb_strlen($this->container['xRequestId']) > 255)) {
                $invalidProperties[] = "invalid value for 'xRequestId', the character length must be smaller than or equal to 255.";
            }
            if (!is_null($this->container['xRequestId']) && (mb_strlen($this->container['xRequestId']) < 1)) {
                $invalidProperties[] = "invalid value for 'xRequestId', the character length must be bigger than or equal to 1.";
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
    * Gets totalCount
    *  **参数解释**：备份任务总数。 **约束限制**：不涉及。 **取值范围**：大于等于 0 的整数。 **默认取值**：不涉及。
    *
    * @return int|null
    */
    public function getTotalCount()
    {
        return $this->container['totalCount'];
    }

    /**
    * Sets totalCount
    *
    * @param int|null $totalCount **参数解释**：备份任务总数。 **约束限制**：不涉及。 **取值范围**：大于等于 0 的整数。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setTotalCount($totalCount)
    {
        $this->container['totalCount'] = $totalCount;
        return $this;
    }

    /**
    * Gets backupJobs
    *  **参数解释**：备份任务列表。 **约束限制**：不涉及。 **取值范围**：数组元素个数 0-1024。 **默认取值**：不涉及，无匹配数据时返回空数组。
    *
    * @return \HuaweiCloud\SDK\CloudTable\V3\Model\BackupJob[]|null
    */
    public function getBackupJobs()
    {
        return $this->container['backupJobs'];
    }

    /**
    * Sets backupJobs
    *
    * @param \HuaweiCloud\SDK\CloudTable\V3\Model\BackupJob[]|null $backupJobs **参数解释**：备份任务列表。 **约束限制**：不涉及。 **取值范围**：数组元素个数 0-1024。 **默认取值**：不涉及，无匹配数据时返回空数组。
    *
    * @return $this
    */
    public function setBackupJobs($backupJobs)
    {
        $this->container['backupJobs'] = $backupJobs;
        return $this;
    }

    /**
    * Gets xRequestId
    *  xRequestId
    *
    * @return string|null
    */
    public function getXRequestId()
    {
        return $this->container['xRequestId'];
    }

    /**
    * Sets xRequestId
    *
    * @param string|null $xRequestId xRequestId
    *
    * @return $this
    */
    public function setXRequestId($xRequestId)
    {
        $this->container['xRequestId'] = $xRequestId;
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

