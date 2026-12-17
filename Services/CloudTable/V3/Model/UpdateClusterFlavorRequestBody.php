<?php

namespace HuaweiCloud\SDK\CloudTable\V3\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class UpdateClusterFlavorRequestBody implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'UpdateClusterFlavorRequestBody';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * targetFlavor  **参数解释**：变更后的节点规格，例如 8U32G。 **约束限制**：必填，不允许空白；须为当前引擎支持的规格，非法取值返回错误。 **取值范围**：长度 1-255，只允许字母和数字。 **默认取值**：不涉及。
    * restartMode  **参数解释**：规格变更完成后的重启方式。 **约束限制**：可选，不传等价于 full_restart。 各引擎支持情况：clickhouse 仅支持 full_restart，传 rolling_restart 返回 CloudTable.0001， 错误信息中会指明当前引擎不支持滚动规格变更，建议改用 full_restart 或省略本字段； doris、hbase、starrocks 支持 rolling_restart。 使用 rolling_restart 时还受以下限制：存算分离模式（compute_storage_mode 为 cloud）不支持，返回 CloudTable.0001， 错误信息中会指明存算分离模式不支持滚动规格变更； starrocks 需项目级滚动规格变更开关已开启，节点数不满足滚动要求时返回 CloudTable.4439；hbase 的 hmaster 备节点不参与规格变更。 **取值范围**：full_restart（一次性重启集群全部节点）、rolling_restart（逐节点重启，重启期间其余节点继续对外提供服务）。 **默认取值**：full_restart。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'targetFlavor' => 'string',
            'restartMode' => 'string'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * targetFlavor  **参数解释**：变更后的节点规格，例如 8U32G。 **约束限制**：必填，不允许空白；须为当前引擎支持的规格，非法取值返回错误。 **取值范围**：长度 1-255，只允许字母和数字。 **默认取值**：不涉及。
    * restartMode  **参数解释**：规格变更完成后的重启方式。 **约束限制**：可选，不传等价于 full_restart。 各引擎支持情况：clickhouse 仅支持 full_restart，传 rolling_restart 返回 CloudTable.0001， 错误信息中会指明当前引擎不支持滚动规格变更，建议改用 full_restart 或省略本字段； doris、hbase、starrocks 支持 rolling_restart。 使用 rolling_restart 时还受以下限制：存算分离模式（compute_storage_mode 为 cloud）不支持，返回 CloudTable.0001， 错误信息中会指明存算分离模式不支持滚动规格变更； starrocks 需项目级滚动规格变更开关已开启，节点数不满足滚动要求时返回 CloudTable.4439；hbase 的 hmaster 备节点不参与规格变更。 **取值范围**：full_restart（一次性重启集群全部节点）、rolling_restart（逐节点重启，重启期间其余节点继续对外提供服务）。 **默认取值**：full_restart。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'targetFlavor' => null,
        'restartMode' => null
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
    * targetFlavor  **参数解释**：变更后的节点规格，例如 8U32G。 **约束限制**：必填，不允许空白；须为当前引擎支持的规格，非法取值返回错误。 **取值范围**：长度 1-255，只允许字母和数字。 **默认取值**：不涉及。
    * restartMode  **参数解释**：规格变更完成后的重启方式。 **约束限制**：可选，不传等价于 full_restart。 各引擎支持情况：clickhouse 仅支持 full_restart，传 rolling_restart 返回 CloudTable.0001， 错误信息中会指明当前引擎不支持滚动规格变更，建议改用 full_restart 或省略本字段； doris、hbase、starrocks 支持 rolling_restart。 使用 rolling_restart 时还受以下限制：存算分离模式（compute_storage_mode 为 cloud）不支持，返回 CloudTable.0001， 错误信息中会指明存算分离模式不支持滚动规格变更； starrocks 需项目级滚动规格变更开关已开启，节点数不满足滚动要求时返回 CloudTable.4439；hbase 的 hmaster 备节点不参与规格变更。 **取值范围**：full_restart（一次性重启集群全部节点）、rolling_restart（逐节点重启，重启期间其余节点继续对外提供服务）。 **默认取值**：full_restart。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'targetFlavor' => 'target_flavor',
            'restartMode' => 'restart_mode'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * targetFlavor  **参数解释**：变更后的节点规格，例如 8U32G。 **约束限制**：必填，不允许空白；须为当前引擎支持的规格，非法取值返回错误。 **取值范围**：长度 1-255，只允许字母和数字。 **默认取值**：不涉及。
    * restartMode  **参数解释**：规格变更完成后的重启方式。 **约束限制**：可选，不传等价于 full_restart。 各引擎支持情况：clickhouse 仅支持 full_restart，传 rolling_restart 返回 CloudTable.0001， 错误信息中会指明当前引擎不支持滚动规格变更，建议改用 full_restart 或省略本字段； doris、hbase、starrocks 支持 rolling_restart。 使用 rolling_restart 时还受以下限制：存算分离模式（compute_storage_mode 为 cloud）不支持，返回 CloudTable.0001， 错误信息中会指明存算分离模式不支持滚动规格变更； starrocks 需项目级滚动规格变更开关已开启，节点数不满足滚动要求时返回 CloudTable.4439；hbase 的 hmaster 备节点不参与规格变更。 **取值范围**：full_restart（一次性重启集群全部节点）、rolling_restart（逐节点重启，重启期间其余节点继续对外提供服务）。 **默认取值**：full_restart。
    *
    * @var string[]
    */
    protected static $setters = [
            'targetFlavor' => 'setTargetFlavor',
            'restartMode' => 'setRestartMode'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * targetFlavor  **参数解释**：变更后的节点规格，例如 8U32G。 **约束限制**：必填，不允许空白；须为当前引擎支持的规格，非法取值返回错误。 **取值范围**：长度 1-255，只允许字母和数字。 **默认取值**：不涉及。
    * restartMode  **参数解释**：规格变更完成后的重启方式。 **约束限制**：可选，不传等价于 full_restart。 各引擎支持情况：clickhouse 仅支持 full_restart，传 rolling_restart 返回 CloudTable.0001， 错误信息中会指明当前引擎不支持滚动规格变更，建议改用 full_restart 或省略本字段； doris、hbase、starrocks 支持 rolling_restart。 使用 rolling_restart 时还受以下限制：存算分离模式（compute_storage_mode 为 cloud）不支持，返回 CloudTable.0001， 错误信息中会指明存算分离模式不支持滚动规格变更； starrocks 需项目级滚动规格变更开关已开启，节点数不满足滚动要求时返回 CloudTable.4439；hbase 的 hmaster 备节点不参与规格变更。 **取值范围**：full_restart（一次性重启集群全部节点）、rolling_restart（逐节点重启，重启期间其余节点继续对外提供服务）。 **默认取值**：full_restart。
    *
    * @var string[]
    */
    protected static $getters = [
            'targetFlavor' => 'getTargetFlavor',
            'restartMode' => 'getRestartMode'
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
    const RESTART_MODE_ROLLING_RESTART = 'rolling_restart';
    const RESTART_MODE_FULL_RESTART = 'full_restart';
    

    /**
    * Gets allowable values of the enum
    *
    * @return string[]
    */
    public function getRestartModeAllowableValues()
    {
        return [
            self::RESTART_MODE_ROLLING_RESTART,
            self::RESTART_MODE_FULL_RESTART,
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
        $this->container['targetFlavor'] = isset($data['targetFlavor']) ? $data['targetFlavor'] : null;
        $this->container['restartMode'] = isset($data['restartMode']) ? $data['restartMode'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['targetFlavor'] === null) {
            $invalidProperties[] = "'targetFlavor' can't be null";
        }
            if ((mb_strlen($this->container['targetFlavor']) > 255)) {
                $invalidProperties[] = "invalid value for 'targetFlavor', the character length must be smaller than or equal to 255.";
            }
            if ((mb_strlen($this->container['targetFlavor']) < 1)) {
                $invalidProperties[] = "invalid value for 'targetFlavor', the character length must be bigger than or equal to 1.";
            }
            if (!preg_match("/^[a-zA-Z0-9\/._:-]{0,255}$/", $this->container['targetFlavor'])) {
                $invalidProperties[] = "invalid value for 'targetFlavor', must be conform to the pattern /^[a-zA-Z0-9\/._:-]{0,255}$/.";
            }
            $allowedValues = $this->getRestartModeAllowableValues();
                if (!is_null($this->container['restartMode']) && !in_array($this->container['restartMode'], $allowedValues, true)) {
                $invalidProperties[] = sprintf(
                "invalid value for 'restartMode', must be one of '%s'",
                implode("', '", $allowedValues)
                );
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
    * Gets targetFlavor
    *  **参数解释**：变更后的节点规格，例如 8U32G。 **约束限制**：必填，不允许空白；须为当前引擎支持的规格，非法取值返回错误。 **取值范围**：长度 1-255，只允许字母和数字。 **默认取值**：不涉及。
    *
    * @return string
    */
    public function getTargetFlavor()
    {
        return $this->container['targetFlavor'];
    }

    /**
    * Sets targetFlavor
    *
    * @param string $targetFlavor **参数解释**：变更后的节点规格，例如 8U32G。 **约束限制**：必填，不允许空白；须为当前引擎支持的规格，非法取值返回错误。 **取值范围**：长度 1-255，只允许字母和数字。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setTargetFlavor($targetFlavor)
    {
        $this->container['targetFlavor'] = $targetFlavor;
        return $this;
    }

    /**
    * Gets restartMode
    *  **参数解释**：规格变更完成后的重启方式。 **约束限制**：可选，不传等价于 full_restart。 各引擎支持情况：clickhouse 仅支持 full_restart，传 rolling_restart 返回 CloudTable.0001， 错误信息中会指明当前引擎不支持滚动规格变更，建议改用 full_restart 或省略本字段； doris、hbase、starrocks 支持 rolling_restart。 使用 rolling_restart 时还受以下限制：存算分离模式（compute_storage_mode 为 cloud）不支持，返回 CloudTable.0001， 错误信息中会指明存算分离模式不支持滚动规格变更； starrocks 需项目级滚动规格变更开关已开启，节点数不满足滚动要求时返回 CloudTable.4439；hbase 的 hmaster 备节点不参与规格变更。 **取值范围**：full_restart（一次性重启集群全部节点）、rolling_restart（逐节点重启，重启期间其余节点继续对外提供服务）。 **默认取值**：full_restart。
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
    * @param string|null $restartMode **参数解释**：规格变更完成后的重启方式。 **约束限制**：可选，不传等价于 full_restart。 各引擎支持情况：clickhouse 仅支持 full_restart，传 rolling_restart 返回 CloudTable.0001， 错误信息中会指明当前引擎不支持滚动规格变更，建议改用 full_restart 或省略本字段； doris、hbase、starrocks 支持 rolling_restart。 使用 rolling_restart 时还受以下限制：存算分离模式（compute_storage_mode 为 cloud）不支持，返回 CloudTable.0001， 错误信息中会指明存算分离模式不支持滚动规格变更； starrocks 需项目级滚动规格变更开关已开启，节点数不满足滚动要求时返回 CloudTable.4439；hbase 的 hmaster 备节点不参与规格变更。 **取值范围**：full_restart（一次性重启集群全部节点）、rolling_restart（逐节点重启，重启期间其余节点继续对外提供服务）。 **默认取值**：full_restart。
    *
    * @return $this
    */
    public function setRestartMode($restartMode)
    {
        $this->container['restartMode'] = $restartMode;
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

