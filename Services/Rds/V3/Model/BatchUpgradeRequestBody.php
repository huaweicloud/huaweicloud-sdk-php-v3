<?php

namespace HuaweiCloud\SDK\Rds\V3\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class BatchUpgradeRequestBody implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'BatchUpgradeRequestBody';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * instanceIds  **参数解释**： 待升级的实例ID列表。 **约束限制**： 单次最多 50 个实例。 **取值范围**： 实例ID，长度为 36 个字符。 **默认取值**： 无。
    * targetVersion  **参数解释**： 目标小版本号。 **约束限制**： 仅 RDS for PostgreSQL 实例支持；仅当实例支持指定小版本升级时生效。 **取值范围**： 格式为 x.y.z，例如 16.6.241100。 **默认取值**： 不传时默认升级到当前大版本的最新小版本。
    * delay  **参数解释**： 是否延迟升级。 **取值范围**： - true：在可维护时间段内升级。 - false：立即升级。 **默认取值**： false。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'instanceIds' => 'string[]',
            'targetVersion' => 'string',
            'delay' => 'bool'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * instanceIds  **参数解释**： 待升级的实例ID列表。 **约束限制**： 单次最多 50 个实例。 **取值范围**： 实例ID，长度为 36 个字符。 **默认取值**： 无。
    * targetVersion  **参数解释**： 目标小版本号。 **约束限制**： 仅 RDS for PostgreSQL 实例支持；仅当实例支持指定小版本升级时生效。 **取值范围**： 格式为 x.y.z，例如 16.6.241100。 **默认取值**： 不传时默认升级到当前大版本的最新小版本。
    * delay  **参数解释**： 是否延迟升级。 **取值范围**： - true：在可维护时间段内升级。 - false：立即升级。 **默认取值**： false。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'instanceIds' => null,
        'targetVersion' => null,
        'delay' => null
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
    * instanceIds  **参数解释**： 待升级的实例ID列表。 **约束限制**： 单次最多 50 个实例。 **取值范围**： 实例ID，长度为 36 个字符。 **默认取值**： 无。
    * targetVersion  **参数解释**： 目标小版本号。 **约束限制**： 仅 RDS for PostgreSQL 实例支持；仅当实例支持指定小版本升级时生效。 **取值范围**： 格式为 x.y.z，例如 16.6.241100。 **默认取值**： 不传时默认升级到当前大版本的最新小版本。
    * delay  **参数解释**： 是否延迟升级。 **取值范围**： - true：在可维护时间段内升级。 - false：立即升级。 **默认取值**： false。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'instanceIds' => 'instance_ids',
            'targetVersion' => 'target_version',
            'delay' => 'delay'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * instanceIds  **参数解释**： 待升级的实例ID列表。 **约束限制**： 单次最多 50 个实例。 **取值范围**： 实例ID，长度为 36 个字符。 **默认取值**： 无。
    * targetVersion  **参数解释**： 目标小版本号。 **约束限制**： 仅 RDS for PostgreSQL 实例支持；仅当实例支持指定小版本升级时生效。 **取值范围**： 格式为 x.y.z，例如 16.6.241100。 **默认取值**： 不传时默认升级到当前大版本的最新小版本。
    * delay  **参数解释**： 是否延迟升级。 **取值范围**： - true：在可维护时间段内升级。 - false：立即升级。 **默认取值**： false。
    *
    * @var string[]
    */
    protected static $setters = [
            'instanceIds' => 'setInstanceIds',
            'targetVersion' => 'setTargetVersion',
            'delay' => 'setDelay'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * instanceIds  **参数解释**： 待升级的实例ID列表。 **约束限制**： 单次最多 50 个实例。 **取值范围**： 实例ID，长度为 36 个字符。 **默认取值**： 无。
    * targetVersion  **参数解释**： 目标小版本号。 **约束限制**： 仅 RDS for PostgreSQL 实例支持；仅当实例支持指定小版本升级时生效。 **取值范围**： 格式为 x.y.z，例如 16.6.241100。 **默认取值**： 不传时默认升级到当前大版本的最新小版本。
    * delay  **参数解释**： 是否延迟升级。 **取值范围**： - true：在可维护时间段内升级。 - false：立即升级。 **默认取值**： false。
    *
    * @var string[]
    */
    protected static $getters = [
            'instanceIds' => 'getInstanceIds',
            'targetVersion' => 'getTargetVersion',
            'delay' => 'getDelay'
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
        $this->container['instanceIds'] = isset($data['instanceIds']) ? $data['instanceIds'] : null;
        $this->container['targetVersion'] = isset($data['targetVersion']) ? $data['targetVersion'] : null;
        $this->container['delay'] = isset($data['delay']) ? $data['delay'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['instanceIds'] === null) {
            $invalidProperties[] = "'instanceIds' can't be null";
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
    * Gets instanceIds
    *  **参数解释**： 待升级的实例ID列表。 **约束限制**： 单次最多 50 个实例。 **取值范围**： 实例ID，长度为 36 个字符。 **默认取值**： 无。
    *
    * @return string[]
    */
    public function getInstanceIds()
    {
        return $this->container['instanceIds'];
    }

    /**
    * Sets instanceIds
    *
    * @param string[] $instanceIds **参数解释**： 待升级的实例ID列表。 **约束限制**： 单次最多 50 个实例。 **取值范围**： 实例ID，长度为 36 个字符。 **默认取值**： 无。
    *
    * @return $this
    */
    public function setInstanceIds($instanceIds)
    {
        $this->container['instanceIds'] = $instanceIds;
        return $this;
    }

    /**
    * Gets targetVersion
    *  **参数解释**： 目标小版本号。 **约束限制**： 仅 RDS for PostgreSQL 实例支持；仅当实例支持指定小版本升级时生效。 **取值范围**： 格式为 x.y.z，例如 16.6.241100。 **默认取值**： 不传时默认升级到当前大版本的最新小版本。
    *
    * @return string|null
    */
    public function getTargetVersion()
    {
        return $this->container['targetVersion'];
    }

    /**
    * Sets targetVersion
    *
    * @param string|null $targetVersion **参数解释**： 目标小版本号。 **约束限制**： 仅 RDS for PostgreSQL 实例支持；仅当实例支持指定小版本升级时生效。 **取值范围**： 格式为 x.y.z，例如 16.6.241100。 **默认取值**： 不传时默认升级到当前大版本的最新小版本。
    *
    * @return $this
    */
    public function setTargetVersion($targetVersion)
    {
        $this->container['targetVersion'] = $targetVersion;
        return $this;
    }

    /**
    * Gets delay
    *  **参数解释**： 是否延迟升级。 **取值范围**： - true：在可维护时间段内升级。 - false：立即升级。 **默认取值**： false。
    *
    * @return bool|null
    */
    public function getDelay()
    {
        return $this->container['delay'];
    }

    /**
    * Sets delay
    *
    * @param bool|null $delay **参数解释**： 是否延迟升级。 **取值范围**： - true：在可维护时间段内升级。 - false：立即升级。 **默认取值**： false。
    *
    * @return $this
    */
    public function setDelay($delay)
    {
        $this->container['delay'] = $delay;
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

