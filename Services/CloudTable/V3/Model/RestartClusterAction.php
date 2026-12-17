<?php

namespace HuaweiCloud\SDK\CloudTable\V3\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class RestartClusterAction implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'RestartClusterAction';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * restartMode  **参数解释**：重启方式。 **约束限制**：可选。full_restart 一次性重启集群全部节点，期间集群不可用； rolling_restart 逐个重启 instance_type 指定类型的节点，重启期间其余节点继续提供读写。 各引擎支持情况：hbase、doris、starrocks、clickhouse 均支持 rolling_restart（注意与规格变更接口不同， - 规格变更时 clickhouse 不支持滚动重启）。 **取值范围**：full_restart（全量重启）、rolling_restart（滚动重启）。 **默认取值**：full_restart。
    * instanceType  **参数解释**：滚动重启的目标节点类型，只重启该类型的节点，不涉及其他类型。 **约束限制**：restart_mode 为 rolling_restart 时必填；为 full_restart 或不传时该字段被忽略。 **取值范围**：hbase 为 hmaster、regionserver；doris 与 starrocks 为 frontend、backend； clickhouse 为 server、zookeeper。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'restartMode' => 'string',
            'instanceType' => 'string'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * restartMode  **参数解释**：重启方式。 **约束限制**：可选。full_restart 一次性重启集群全部节点，期间集群不可用； rolling_restart 逐个重启 instance_type 指定类型的节点，重启期间其余节点继续提供读写。 各引擎支持情况：hbase、doris、starrocks、clickhouse 均支持 rolling_restart（注意与规格变更接口不同， - 规格变更时 clickhouse 不支持滚动重启）。 **取值范围**：full_restart（全量重启）、rolling_restart（滚动重启）。 **默认取值**：full_restart。
    * instanceType  **参数解释**：滚动重启的目标节点类型，只重启该类型的节点，不涉及其他类型。 **约束限制**：restart_mode 为 rolling_restart 时必填；为 full_restart 或不传时该字段被忽略。 **取值范围**：hbase 为 hmaster、regionserver；doris 与 starrocks 为 frontend、backend； clickhouse 为 server、zookeeper。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'restartMode' => null,
        'instanceType' => null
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
    * restartMode  **参数解释**：重启方式。 **约束限制**：可选。full_restart 一次性重启集群全部节点，期间集群不可用； rolling_restart 逐个重启 instance_type 指定类型的节点，重启期间其余节点继续提供读写。 各引擎支持情况：hbase、doris、starrocks、clickhouse 均支持 rolling_restart（注意与规格变更接口不同， - 规格变更时 clickhouse 不支持滚动重启）。 **取值范围**：full_restart（全量重启）、rolling_restart（滚动重启）。 **默认取值**：full_restart。
    * instanceType  **参数解释**：滚动重启的目标节点类型，只重启该类型的节点，不涉及其他类型。 **约束限制**：restart_mode 为 rolling_restart 时必填；为 full_restart 或不传时该字段被忽略。 **取值范围**：hbase 为 hmaster、regionserver；doris 与 starrocks 为 frontend、backend； clickhouse 为 server、zookeeper。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'restartMode' => 'restart_mode',
            'instanceType' => 'instance_type'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * restartMode  **参数解释**：重启方式。 **约束限制**：可选。full_restart 一次性重启集群全部节点，期间集群不可用； rolling_restart 逐个重启 instance_type 指定类型的节点，重启期间其余节点继续提供读写。 各引擎支持情况：hbase、doris、starrocks、clickhouse 均支持 rolling_restart（注意与规格变更接口不同， - 规格变更时 clickhouse 不支持滚动重启）。 **取值范围**：full_restart（全量重启）、rolling_restart（滚动重启）。 **默认取值**：full_restart。
    * instanceType  **参数解释**：滚动重启的目标节点类型，只重启该类型的节点，不涉及其他类型。 **约束限制**：restart_mode 为 rolling_restart 时必填；为 full_restart 或不传时该字段被忽略。 **取值范围**：hbase 为 hmaster、regionserver；doris 与 starrocks 为 frontend、backend； clickhouse 为 server、zookeeper。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $setters = [
            'restartMode' => 'setRestartMode',
            'instanceType' => 'setInstanceType'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * restartMode  **参数解释**：重启方式。 **约束限制**：可选。full_restart 一次性重启集群全部节点，期间集群不可用； rolling_restart 逐个重启 instance_type 指定类型的节点，重启期间其余节点继续提供读写。 各引擎支持情况：hbase、doris、starrocks、clickhouse 均支持 rolling_restart（注意与规格变更接口不同， - 规格变更时 clickhouse 不支持滚动重启）。 **取值范围**：full_restart（全量重启）、rolling_restart（滚动重启）。 **默认取值**：full_restart。
    * instanceType  **参数解释**：滚动重启的目标节点类型，只重启该类型的节点，不涉及其他类型。 **约束限制**：restart_mode 为 rolling_restart 时必填；为 full_restart 或不传时该字段被忽略。 **取值范围**：hbase 为 hmaster、regionserver；doris 与 starrocks 为 frontend、backend； clickhouse 为 server、zookeeper。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $getters = [
            'restartMode' => 'getRestartMode',
            'instanceType' => 'getInstanceType'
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
    const RESTART_MODE_FULL_RESTART = 'full_restart';
    const RESTART_MODE_ROLLING_RESTART = 'rolling_restart';
    const INSTANCE_TYPE_HMASTER = 'hmaster';
    const INSTANCE_TYPE_REGIONSERVER = 'regionserver';
    const INSTANCE_TYPE_FRONTEND = 'frontend';
    const INSTANCE_TYPE_BACKEND = 'backend';
    const INSTANCE_TYPE_SERVER = 'server';
    const INSTANCE_TYPE_ZOOKEEPER = 'zookeeper';
    

    /**
    * Gets allowable values of the enum
    *
    * @return string[]
    */
    public function getRestartModeAllowableValues()
    {
        return [
            self::RESTART_MODE_FULL_RESTART,
            self::RESTART_MODE_ROLLING_RESTART,
        ];
    }

    /**
    * Gets allowable values of the enum
    *
    * @return string[]
    */
    public function getInstanceTypeAllowableValues()
    {
        return [
            self::INSTANCE_TYPE_HMASTER,
            self::INSTANCE_TYPE_REGIONSERVER,
            self::INSTANCE_TYPE_FRONTEND,
            self::INSTANCE_TYPE_BACKEND,
            self::INSTANCE_TYPE_SERVER,
            self::INSTANCE_TYPE_ZOOKEEPER,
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
        $this->container['restartMode'] = isset($data['restartMode']) ? $data['restartMode'] : null;
        $this->container['instanceType'] = isset($data['instanceType']) ? $data['instanceType'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
            $allowedValues = $this->getRestartModeAllowableValues();
                if (!is_null($this->container['restartMode']) && !in_array($this->container['restartMode'], $allowedValues, true)) {
                $invalidProperties[] = sprintf(
                "invalid value for 'restartMode', must be one of '%s'",
                implode("', '", $allowedValues)
                );
            }

            $allowedValues = $this->getInstanceTypeAllowableValues();
                if (!is_null($this->container['instanceType']) && !in_array($this->container['instanceType'], $allowedValues, true)) {
                $invalidProperties[] = sprintf(
                "invalid value for 'instanceType', must be one of '%s'",
                implode("', '", $allowedValues)
                );
            }

            if (!is_null($this->container['instanceType']) && (mb_strlen($this->container['instanceType']) > 32)) {
                $invalidProperties[] = "invalid value for 'instanceType', the character length must be smaller than or equal to 32.";
            }
            if (!is_null($this->container['instanceType']) && (mb_strlen($this->container['instanceType']) < 1)) {
                $invalidProperties[] = "invalid value for 'instanceType', the character length must be bigger than or equal to 1.";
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
    * Gets restartMode
    *  **参数解释**：重启方式。 **约束限制**：可选。full_restart 一次性重启集群全部节点，期间集群不可用； rolling_restart 逐个重启 instance_type 指定类型的节点，重启期间其余节点继续提供读写。 各引擎支持情况：hbase、doris、starrocks、clickhouse 均支持 rolling_restart（注意与规格变更接口不同， - 规格变更时 clickhouse 不支持滚动重启）。 **取值范围**：full_restart（全量重启）、rolling_restart（滚动重启）。 **默认取值**：full_restart。
    *
    * @return string|null
    */
    public function getRestartMode()
    {
        return $this->container['restartMode'];
    }

    /**
    * Sets restartMode
    *
    * @param string|null $restartMode **参数解释**：重启方式。 **约束限制**：可选。full_restart 一次性重启集群全部节点，期间集群不可用； rolling_restart 逐个重启 instance_type 指定类型的节点，重启期间其余节点继续提供读写。 各引擎支持情况：hbase、doris、starrocks、clickhouse 均支持 rolling_restart（注意与规格变更接口不同， - 规格变更时 clickhouse 不支持滚动重启）。 **取值范围**：full_restart（全量重启）、rolling_restart（滚动重启）。 **默认取值**：full_restart。
    *
    * @return $this
    */
    public function setRestartMode($restartMode)
    {
        $this->container['restartMode'] = $restartMode;
        return $this;
    }

    /**
    * Gets instanceType
    *  **参数解释**：滚动重启的目标节点类型，只重启该类型的节点，不涉及其他类型。 **约束限制**：restart_mode 为 rolling_restart 时必填；为 full_restart 或不传时该字段被忽略。 **取值范围**：hbase 为 hmaster、regionserver；doris 与 starrocks 为 frontend、backend； clickhouse 为 server、zookeeper。 **默认取值**：不涉及。
    *
    * @return string|null
    */
    public function getInstanceType()
    {
        return $this->container['instanceType'];
    }

    /**
    * Sets instanceType
    *
    * @param string|null $instanceType **参数解释**：滚动重启的目标节点类型，只重启该类型的节点，不涉及其他类型。 **约束限制**：restart_mode 为 rolling_restart 时必填；为 full_restart 或不传时该字段被忽略。 **取值范围**：hbase 为 hmaster、regionserver；doris 与 starrocks 为 frontend、backend； clickhouse 为 server、zookeeper。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setInstanceType($instanceType)
    {
        $this->container['instanceType'] = $instanceType;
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

