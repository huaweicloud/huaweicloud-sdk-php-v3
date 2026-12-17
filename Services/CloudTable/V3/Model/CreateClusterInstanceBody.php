<?php

namespace HuaweiCloud\SDK\CloudTable\V3\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class CreateClusterInstanceBody implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'CreateClusterInstanceBody';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * instanceType  **参数解释**：节点类型。 **约束限制**：必选，不允许空白；取值随引擎不同，需与集群引擎匹配。 **取值范围**：hbase 取 hmaster、regionserver； - doris 与 starrocks 均取 frontend、backend； - clickhouse 取 server； 元数据节点取 zookeeper。 **默认取值**：不涉及。
    * instanceNum  **参数解释**：节点数量。 **约束限制**：必选，至少 1 个；具体上下限由所选引擎与节点类型决定，取值来源为规格查询接口返回的 instance_num_range。 创建时按引擎校验：Doris 与 StarRocks 的 FE、BE 下限为 3，Doris 的 BE 上限为 100，ClickHouse 的 server 下限为 2， 各引擎的上限受账号配额限制，可通过规格查询接口获取。 不同引擎对副本数有奇偶要求，不满足时创建失败。 **取值范围**：1-100，实际取值受上述引擎约束。 **默认取值**：不涉及。
    * flavor  **参数解释**：节点规格，例如 8U32G、16U64G。 **约束限制**：flavor_type 为 0（规格模式）时必填，需在所选引擎的规格清单内。 **取值范围**：形如 8U32G，由 CPU 核数加大写 U、内存大小加大写 G 组成，例如 8U32G、16U64G。 **默认取值**：不涉及。
    * volumeType  **参数解释**：磁盘类型。 **约束限制**：条件必选，按节点类型与规格判定： HBase 的 hmaster 不需要设置该字段； ClickHouse 的 server 节点必须设置，缺失时返回 ClickHouse.4252（volume type is empty）； 命中免费规格的节点必须设置且取值固定，Doris 免费 frontend 要求 instance_num=3、volume_type=HIGH、volume_size=200， 不满足时返回 CloudTable.0255； 其余节点按该字段选择存储介质，取值与规格查询接口返回的 volume_type 一致。 **取值范围**：大写字母串，云盘取值 COMMON、HIGH、NORMALHIGH、ULTRAHIGH、EXTREMEHIGH。 **默认取值**：不涉及。
    * volumeSize  **参数解释**：单节点磁盘大小，单位 GB。 **约束限制**：必填，且必须为 100 的整数倍。 创建时按引擎与节点类型校验上下限：Doris 与 StarRocks 的 FE 为 200-2000， Doris 的 BE 与 StarRocks 的 BE 均为 400 至账号配额上限，ClickHouse 的 server 不小于 500 且不超过账号配额上限， ClickHouse 的 zookeeper 不超过 1000，HBase 的 regionserver 不超过 30000； 超出范围时创建失败。 **取值范围**：1-30000，实际取值受上述引擎与节点类型约束。 **默认取值**：不涉及。
    * flavorType  **参数解释**：节点计费规格模式。 **约束限制**：可选。0 表示按规格（flavor）创建，1 表示按计算单元（CU）模式创建。 **取值范围**：0、1。 **默认取值**：0。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'instanceType' => 'string',
            'instanceNum' => 'int',
            'flavor' => 'string',
            'volumeType' => 'string',
            'volumeSize' => 'int',
            'flavorType' => 'string'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * instanceType  **参数解释**：节点类型。 **约束限制**：必选，不允许空白；取值随引擎不同，需与集群引擎匹配。 **取值范围**：hbase 取 hmaster、regionserver； - doris 与 starrocks 均取 frontend、backend； - clickhouse 取 server； 元数据节点取 zookeeper。 **默认取值**：不涉及。
    * instanceNum  **参数解释**：节点数量。 **约束限制**：必选，至少 1 个；具体上下限由所选引擎与节点类型决定，取值来源为规格查询接口返回的 instance_num_range。 创建时按引擎校验：Doris 与 StarRocks 的 FE、BE 下限为 3，Doris 的 BE 上限为 100，ClickHouse 的 server 下限为 2， 各引擎的上限受账号配额限制，可通过规格查询接口获取。 不同引擎对副本数有奇偶要求，不满足时创建失败。 **取值范围**：1-100，实际取值受上述引擎约束。 **默认取值**：不涉及。
    * flavor  **参数解释**：节点规格，例如 8U32G、16U64G。 **约束限制**：flavor_type 为 0（规格模式）时必填，需在所选引擎的规格清单内。 **取值范围**：形如 8U32G，由 CPU 核数加大写 U、内存大小加大写 G 组成，例如 8U32G、16U64G。 **默认取值**：不涉及。
    * volumeType  **参数解释**：磁盘类型。 **约束限制**：条件必选，按节点类型与规格判定： HBase 的 hmaster 不需要设置该字段； ClickHouse 的 server 节点必须设置，缺失时返回 ClickHouse.4252（volume type is empty）； 命中免费规格的节点必须设置且取值固定，Doris 免费 frontend 要求 instance_num=3、volume_type=HIGH、volume_size=200， 不满足时返回 CloudTable.0255； 其余节点按该字段选择存储介质，取值与规格查询接口返回的 volume_type 一致。 **取值范围**：大写字母串，云盘取值 COMMON、HIGH、NORMALHIGH、ULTRAHIGH、EXTREMEHIGH。 **默认取值**：不涉及。
    * volumeSize  **参数解释**：单节点磁盘大小，单位 GB。 **约束限制**：必填，且必须为 100 的整数倍。 创建时按引擎与节点类型校验上下限：Doris 与 StarRocks 的 FE 为 200-2000， Doris 的 BE 与 StarRocks 的 BE 均为 400 至账号配额上限，ClickHouse 的 server 不小于 500 且不超过账号配额上限， ClickHouse 的 zookeeper 不超过 1000，HBase 的 regionserver 不超过 30000； 超出范围时创建失败。 **取值范围**：1-30000，实际取值受上述引擎与节点类型约束。 **默认取值**：不涉及。
    * flavorType  **参数解释**：节点计费规格模式。 **约束限制**：可选。0 表示按规格（flavor）创建，1 表示按计算单元（CU）模式创建。 **取值范围**：0、1。 **默认取值**：0。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'instanceType' => null,
        'instanceNum' => 'int32',
        'flavor' => null,
        'volumeType' => null,
        'volumeSize' => 'int32',
        'flavorType' => null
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
    * instanceType  **参数解释**：节点类型。 **约束限制**：必选，不允许空白；取值随引擎不同，需与集群引擎匹配。 **取值范围**：hbase 取 hmaster、regionserver； - doris 与 starrocks 均取 frontend、backend； - clickhouse 取 server； 元数据节点取 zookeeper。 **默认取值**：不涉及。
    * instanceNum  **参数解释**：节点数量。 **约束限制**：必选，至少 1 个；具体上下限由所选引擎与节点类型决定，取值来源为规格查询接口返回的 instance_num_range。 创建时按引擎校验：Doris 与 StarRocks 的 FE、BE 下限为 3，Doris 的 BE 上限为 100，ClickHouse 的 server 下限为 2， 各引擎的上限受账号配额限制，可通过规格查询接口获取。 不同引擎对副本数有奇偶要求，不满足时创建失败。 **取值范围**：1-100，实际取值受上述引擎约束。 **默认取值**：不涉及。
    * flavor  **参数解释**：节点规格，例如 8U32G、16U64G。 **约束限制**：flavor_type 为 0（规格模式）时必填，需在所选引擎的规格清单内。 **取值范围**：形如 8U32G，由 CPU 核数加大写 U、内存大小加大写 G 组成，例如 8U32G、16U64G。 **默认取值**：不涉及。
    * volumeType  **参数解释**：磁盘类型。 **约束限制**：条件必选，按节点类型与规格判定： HBase 的 hmaster 不需要设置该字段； ClickHouse 的 server 节点必须设置，缺失时返回 ClickHouse.4252（volume type is empty）； 命中免费规格的节点必须设置且取值固定，Doris 免费 frontend 要求 instance_num=3、volume_type=HIGH、volume_size=200， 不满足时返回 CloudTable.0255； 其余节点按该字段选择存储介质，取值与规格查询接口返回的 volume_type 一致。 **取值范围**：大写字母串，云盘取值 COMMON、HIGH、NORMALHIGH、ULTRAHIGH、EXTREMEHIGH。 **默认取值**：不涉及。
    * volumeSize  **参数解释**：单节点磁盘大小，单位 GB。 **约束限制**：必填，且必须为 100 的整数倍。 创建时按引擎与节点类型校验上下限：Doris 与 StarRocks 的 FE 为 200-2000， Doris 的 BE 与 StarRocks 的 BE 均为 400 至账号配额上限，ClickHouse 的 server 不小于 500 且不超过账号配额上限， ClickHouse 的 zookeeper 不超过 1000，HBase 的 regionserver 不超过 30000； 超出范围时创建失败。 **取值范围**：1-30000，实际取值受上述引擎与节点类型约束。 **默认取值**：不涉及。
    * flavorType  **参数解释**：节点计费规格模式。 **约束限制**：可选。0 表示按规格（flavor）创建，1 表示按计算单元（CU）模式创建。 **取值范围**：0、1。 **默认取值**：0。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'instanceType' => 'instance_type',
            'instanceNum' => 'instance_num',
            'flavor' => 'flavor',
            'volumeType' => 'volume_type',
            'volumeSize' => 'volume_size',
            'flavorType' => 'flavor_type'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * instanceType  **参数解释**：节点类型。 **约束限制**：必选，不允许空白；取值随引擎不同，需与集群引擎匹配。 **取值范围**：hbase 取 hmaster、regionserver； - doris 与 starrocks 均取 frontend、backend； - clickhouse 取 server； 元数据节点取 zookeeper。 **默认取值**：不涉及。
    * instanceNum  **参数解释**：节点数量。 **约束限制**：必选，至少 1 个；具体上下限由所选引擎与节点类型决定，取值来源为规格查询接口返回的 instance_num_range。 创建时按引擎校验：Doris 与 StarRocks 的 FE、BE 下限为 3，Doris 的 BE 上限为 100，ClickHouse 的 server 下限为 2， 各引擎的上限受账号配额限制，可通过规格查询接口获取。 不同引擎对副本数有奇偶要求，不满足时创建失败。 **取值范围**：1-100，实际取值受上述引擎约束。 **默认取值**：不涉及。
    * flavor  **参数解释**：节点规格，例如 8U32G、16U64G。 **约束限制**：flavor_type 为 0（规格模式）时必填，需在所选引擎的规格清单内。 **取值范围**：形如 8U32G，由 CPU 核数加大写 U、内存大小加大写 G 组成，例如 8U32G、16U64G。 **默认取值**：不涉及。
    * volumeType  **参数解释**：磁盘类型。 **约束限制**：条件必选，按节点类型与规格判定： HBase 的 hmaster 不需要设置该字段； ClickHouse 的 server 节点必须设置，缺失时返回 ClickHouse.4252（volume type is empty）； 命中免费规格的节点必须设置且取值固定，Doris 免费 frontend 要求 instance_num=3、volume_type=HIGH、volume_size=200， 不满足时返回 CloudTable.0255； 其余节点按该字段选择存储介质，取值与规格查询接口返回的 volume_type 一致。 **取值范围**：大写字母串，云盘取值 COMMON、HIGH、NORMALHIGH、ULTRAHIGH、EXTREMEHIGH。 **默认取值**：不涉及。
    * volumeSize  **参数解释**：单节点磁盘大小，单位 GB。 **约束限制**：必填，且必须为 100 的整数倍。 创建时按引擎与节点类型校验上下限：Doris 与 StarRocks 的 FE 为 200-2000， Doris 的 BE 与 StarRocks 的 BE 均为 400 至账号配额上限，ClickHouse 的 server 不小于 500 且不超过账号配额上限， ClickHouse 的 zookeeper 不超过 1000，HBase 的 regionserver 不超过 30000； 超出范围时创建失败。 **取值范围**：1-30000，实际取值受上述引擎与节点类型约束。 **默认取值**：不涉及。
    * flavorType  **参数解释**：节点计费规格模式。 **约束限制**：可选。0 表示按规格（flavor）创建，1 表示按计算单元（CU）模式创建。 **取值范围**：0、1。 **默认取值**：0。
    *
    * @var string[]
    */
    protected static $setters = [
            'instanceType' => 'setInstanceType',
            'instanceNum' => 'setInstanceNum',
            'flavor' => 'setFlavor',
            'volumeType' => 'setVolumeType',
            'volumeSize' => 'setVolumeSize',
            'flavorType' => 'setFlavorType'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * instanceType  **参数解释**：节点类型。 **约束限制**：必选，不允许空白；取值随引擎不同，需与集群引擎匹配。 **取值范围**：hbase 取 hmaster、regionserver； - doris 与 starrocks 均取 frontend、backend； - clickhouse 取 server； 元数据节点取 zookeeper。 **默认取值**：不涉及。
    * instanceNum  **参数解释**：节点数量。 **约束限制**：必选，至少 1 个；具体上下限由所选引擎与节点类型决定，取值来源为规格查询接口返回的 instance_num_range。 创建时按引擎校验：Doris 与 StarRocks 的 FE、BE 下限为 3，Doris 的 BE 上限为 100，ClickHouse 的 server 下限为 2， 各引擎的上限受账号配额限制，可通过规格查询接口获取。 不同引擎对副本数有奇偶要求，不满足时创建失败。 **取值范围**：1-100，实际取值受上述引擎约束。 **默认取值**：不涉及。
    * flavor  **参数解释**：节点规格，例如 8U32G、16U64G。 **约束限制**：flavor_type 为 0（规格模式）时必填，需在所选引擎的规格清单内。 **取值范围**：形如 8U32G，由 CPU 核数加大写 U、内存大小加大写 G 组成，例如 8U32G、16U64G。 **默认取值**：不涉及。
    * volumeType  **参数解释**：磁盘类型。 **约束限制**：条件必选，按节点类型与规格判定： HBase 的 hmaster 不需要设置该字段； ClickHouse 的 server 节点必须设置，缺失时返回 ClickHouse.4252（volume type is empty）； 命中免费规格的节点必须设置且取值固定，Doris 免费 frontend 要求 instance_num=3、volume_type=HIGH、volume_size=200， 不满足时返回 CloudTable.0255； 其余节点按该字段选择存储介质，取值与规格查询接口返回的 volume_type 一致。 **取值范围**：大写字母串，云盘取值 COMMON、HIGH、NORMALHIGH、ULTRAHIGH、EXTREMEHIGH。 **默认取值**：不涉及。
    * volumeSize  **参数解释**：单节点磁盘大小，单位 GB。 **约束限制**：必填，且必须为 100 的整数倍。 创建时按引擎与节点类型校验上下限：Doris 与 StarRocks 的 FE 为 200-2000， Doris 的 BE 与 StarRocks 的 BE 均为 400 至账号配额上限，ClickHouse 的 server 不小于 500 且不超过账号配额上限， ClickHouse 的 zookeeper 不超过 1000，HBase 的 regionserver 不超过 30000； 超出范围时创建失败。 **取值范围**：1-30000，实际取值受上述引擎与节点类型约束。 **默认取值**：不涉及。
    * flavorType  **参数解释**：节点计费规格模式。 **约束限制**：可选。0 表示按规格（flavor）创建，1 表示按计算单元（CU）模式创建。 **取值范围**：0、1。 **默认取值**：0。
    *
    * @var string[]
    */
    protected static $getters = [
            'instanceType' => 'getInstanceType',
            'instanceNum' => 'getInstanceNum',
            'flavor' => 'getFlavor',
            'volumeType' => 'getVolumeType',
            'volumeSize' => 'getVolumeSize',
            'flavorType' => 'getFlavorType'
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
    const INSTANCE_TYPE_HMASTER = 'hmaster';
    const INSTANCE_TYPE_REGIONSERVER = 'regionserver';
    const INSTANCE_TYPE_FRONTEND = 'frontend';
    const INSTANCE_TYPE_BACKEND = 'backend';
    const INSTANCE_TYPE_SERVER = 'server';
    const INSTANCE_TYPE_ZOOKEEPER = 'zookeeper';
    const VOLUME_TYPE_COMMON = 'COMMON';
    const VOLUME_TYPE_HIGH = 'HIGH';
    const VOLUME_TYPE_NORMALHIGH = 'NORMALHIGH';
    const VOLUME_TYPE_ULTRAHIGH = 'ULTRAHIGH';
    const VOLUME_TYPE_EXTREMEHIGH = 'EXTREMEHIGH';
    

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
    * Gets allowable values of the enum
    *
    * @return string[]
    */
    public function getVolumeTypeAllowableValues()
    {
        return [
            self::VOLUME_TYPE_COMMON,
            self::VOLUME_TYPE_HIGH,
            self::VOLUME_TYPE_NORMALHIGH,
            self::VOLUME_TYPE_ULTRAHIGH,
            self::VOLUME_TYPE_EXTREMEHIGH,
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
        $this->container['instanceType'] = isset($data['instanceType']) ? $data['instanceType'] : null;
        $this->container['instanceNum'] = isset($data['instanceNum']) ? $data['instanceNum'] : null;
        $this->container['flavor'] = isset($data['flavor']) ? $data['flavor'] : null;
        $this->container['volumeType'] = isset($data['volumeType']) ? $data['volumeType'] : null;
        $this->container['volumeSize'] = isset($data['volumeSize']) ? $data['volumeSize'] : null;
        $this->container['flavorType'] = isset($data['flavorType']) ? $data['flavorType'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['instanceType'] === null) {
            $invalidProperties[] = "'instanceType' can't be null";
        }
            $allowedValues = $this->getInstanceTypeAllowableValues();
                if (!is_null($this->container['instanceType']) && !in_array($this->container['instanceType'], $allowedValues, true)) {
                $invalidProperties[] = sprintf(
                "invalid value for 'instanceType', must be one of '%s'",
                implode("', '", $allowedValues)
                );
            }

            if (!preg_match("/^[a-zA-Z0-9\\u4e00-\\u9fa5_.+= :@!#-]{0,255}$/", $this->container['instanceType'])) {
                $invalidProperties[] = "invalid value for 'instanceType', must be conform to the pattern /^[a-zA-Z0-9\\u4e00-\\u9fa5_.+= :@!#-]{0,255}$/.";
            }
        if ($this->container['instanceNum'] === null) {
            $invalidProperties[] = "'instanceNum' can't be null";
        }
            if (($this->container['instanceNum'] > 100)) {
                $invalidProperties[] = "invalid value for 'instanceNum', must be smaller than or equal to 100.";
            }
            if (($this->container['instanceNum'] < 1)) {
                $invalidProperties[] = "invalid value for 'instanceNum', must be bigger than or equal to 1.";
            }
        if ($this->container['flavor'] === null) {
            $invalidProperties[] = "'flavor' can't be null";
        }
            if (!preg_match("/^[0-9]+[Uu][0-9]+[Gg]$/", $this->container['flavor'])) {
                $invalidProperties[] = "invalid value for 'flavor', must be conform to the pattern /^[0-9]+[Uu][0-9]+[Gg]$/.";
            }
            $allowedValues = $this->getVolumeTypeAllowableValues();
                if (!is_null($this->container['volumeType']) && !in_array($this->container['volumeType'], $allowedValues, true)) {
                $invalidProperties[] = sprintf(
                "invalid value for 'volumeType', must be one of '%s'",
                implode("', '", $allowedValues)
                );
            }

            if (!is_null($this->container['volumeType']) && !preg_match("/^[A-Z]{0,255}$/", $this->container['volumeType'])) {
                $invalidProperties[] = "invalid value for 'volumeType', must be conform to the pattern /^[A-Z]{0,255}$/.";
            }
        if ($this->container['volumeSize'] === null) {
            $invalidProperties[] = "'volumeSize' can't be null";
        }
            if (($this->container['volumeSize'] > 30000)) {
                $invalidProperties[] = "invalid value for 'volumeSize', must be smaller than or equal to 30000.";
            }
            if (($this->container['volumeSize'] < 1)) {
                $invalidProperties[] = "invalid value for 'volumeSize', must be bigger than or equal to 1.";
            }
            if (!is_null($this->container['flavorType']) && !preg_match("/^[0-9]*$/", $this->container['flavorType'])) {
                $invalidProperties[] = "invalid value for 'flavorType', must be conform to the pattern /^[0-9]*$/.";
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
    * Gets instanceType
    *  **参数解释**：节点类型。 **约束限制**：必选，不允许空白；取值随引擎不同，需与集群引擎匹配。 **取值范围**：hbase 取 hmaster、regionserver； - doris 与 starrocks 均取 frontend、backend； - clickhouse 取 server； 元数据节点取 zookeeper。 **默认取值**：不涉及。
    *
    * @return string
    */
    public function getInstanceType()
    {
        return $this->container['instanceType'];
    }

    /**
    * Sets instanceType
    *
    * @param string $instanceType **参数解释**：节点类型。 **约束限制**：必选，不允许空白；取值随引擎不同，需与集群引擎匹配。 **取值范围**：hbase 取 hmaster、regionserver； - doris 与 starrocks 均取 frontend、backend； - clickhouse 取 server； 元数据节点取 zookeeper。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setInstanceType($instanceType)
    {
        $this->container['instanceType'] = $instanceType;
        return $this;
    }

    /**
    * Gets instanceNum
    *  **参数解释**：节点数量。 **约束限制**：必选，至少 1 个；具体上下限由所选引擎与节点类型决定，取值来源为规格查询接口返回的 instance_num_range。 创建时按引擎校验：Doris 与 StarRocks 的 FE、BE 下限为 3，Doris 的 BE 上限为 100，ClickHouse 的 server 下限为 2， 各引擎的上限受账号配额限制，可通过规格查询接口获取。 不同引擎对副本数有奇偶要求，不满足时创建失败。 **取值范围**：1-100，实际取值受上述引擎约束。 **默认取值**：不涉及。
    *
    * @return int
    */
    public function getInstanceNum()
    {
        return $this->container['instanceNum'];
    }

    /**
    * Sets instanceNum
    *
    * @param int $instanceNum **参数解释**：节点数量。 **约束限制**：必选，至少 1 个；具体上下限由所选引擎与节点类型决定，取值来源为规格查询接口返回的 instance_num_range。 创建时按引擎校验：Doris 与 StarRocks 的 FE、BE 下限为 3，Doris 的 BE 上限为 100，ClickHouse 的 server 下限为 2， 各引擎的上限受账号配额限制，可通过规格查询接口获取。 不同引擎对副本数有奇偶要求，不满足时创建失败。 **取值范围**：1-100，实际取值受上述引擎约束。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setInstanceNum($instanceNum)
    {
        $this->container['instanceNum'] = $instanceNum;
        return $this;
    }

    /**
    * Gets flavor
    *  **参数解释**：节点规格，例如 8U32G、16U64G。 **约束限制**：flavor_type 为 0（规格模式）时必填，需在所选引擎的规格清单内。 **取值范围**：形如 8U32G，由 CPU 核数加大写 U、内存大小加大写 G 组成，例如 8U32G、16U64G。 **默认取值**：不涉及。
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
    * @param string $flavor **参数解释**：节点规格，例如 8U32G、16U64G。 **约束限制**：flavor_type 为 0（规格模式）时必填，需在所选引擎的规格清单内。 **取值范围**：形如 8U32G，由 CPU 核数加大写 U、内存大小加大写 G 组成，例如 8U32G、16U64G。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setFlavor($flavor)
    {
        $this->container['flavor'] = $flavor;
        return $this;
    }

    /**
    * Gets volumeType
    *  **参数解释**：磁盘类型。 **约束限制**：条件必选，按节点类型与规格判定： HBase 的 hmaster 不需要设置该字段； ClickHouse 的 server 节点必须设置，缺失时返回 ClickHouse.4252（volume type is empty）； 命中免费规格的节点必须设置且取值固定，Doris 免费 frontend 要求 instance_num=3、volume_type=HIGH、volume_size=200， 不满足时返回 CloudTable.0255； 其余节点按该字段选择存储介质，取值与规格查询接口返回的 volume_type 一致。 **取值范围**：大写字母串，云盘取值 COMMON、HIGH、NORMALHIGH、ULTRAHIGH、EXTREMEHIGH。 **默认取值**：不涉及。
    *
    * @return string|null
    */
    public function getVolumeType()
    {
        return $this->container['volumeType'];
    }

    /**
    * Sets volumeType
    *
    * @param string|null $volumeType **参数解释**：磁盘类型。 **约束限制**：条件必选，按节点类型与规格判定： HBase 的 hmaster 不需要设置该字段； ClickHouse 的 server 节点必须设置，缺失时返回 ClickHouse.4252（volume type is empty）； 命中免费规格的节点必须设置且取值固定，Doris 免费 frontend 要求 instance_num=3、volume_type=HIGH、volume_size=200， 不满足时返回 CloudTable.0255； 其余节点按该字段选择存储介质，取值与规格查询接口返回的 volume_type 一致。 **取值范围**：大写字母串，云盘取值 COMMON、HIGH、NORMALHIGH、ULTRAHIGH、EXTREMEHIGH。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setVolumeType($volumeType)
    {
        $this->container['volumeType'] = $volumeType;
        return $this;
    }

    /**
    * Gets volumeSize
    *  **参数解释**：单节点磁盘大小，单位 GB。 **约束限制**：必填，且必须为 100 的整数倍。 创建时按引擎与节点类型校验上下限：Doris 与 StarRocks 的 FE 为 200-2000， Doris 的 BE 与 StarRocks 的 BE 均为 400 至账号配额上限，ClickHouse 的 server 不小于 500 且不超过账号配额上限， ClickHouse 的 zookeeper 不超过 1000，HBase 的 regionserver 不超过 30000； 超出范围时创建失败。 **取值范围**：1-30000，实际取值受上述引擎与节点类型约束。 **默认取值**：不涉及。
    *
    * @return int
    */
    public function getVolumeSize()
    {
        return $this->container['volumeSize'];
    }

    /**
    * Sets volumeSize
    *
    * @param int $volumeSize **参数解释**：单节点磁盘大小，单位 GB。 **约束限制**：必填，且必须为 100 的整数倍。 创建时按引擎与节点类型校验上下限：Doris 与 StarRocks 的 FE 为 200-2000， Doris 的 BE 与 StarRocks 的 BE 均为 400 至账号配额上限，ClickHouse 的 server 不小于 500 且不超过账号配额上限， ClickHouse 的 zookeeper 不超过 1000，HBase 的 regionserver 不超过 30000； 超出范围时创建失败。 **取值范围**：1-30000，实际取值受上述引擎与节点类型约束。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setVolumeSize($volumeSize)
    {
        $this->container['volumeSize'] = $volumeSize;
        return $this;
    }

    /**
    * Gets flavorType
    *  **参数解释**：节点计费规格模式。 **约束限制**：可选。0 表示按规格（flavor）创建，1 表示按计算单元（CU）模式创建。 **取值范围**：0、1。 **默认取值**：0。
    *
    * @return string|null
    */
    public function getFlavorType()
    {
        return $this->container['flavorType'];
    }

    /**
    * Sets flavorType
    *
    * @param string|null $flavorType **参数解释**：节点计费规格模式。 **约束限制**：可选。0 表示按规格（flavor）创建，1 表示按计算单元（CU）模式创建。 **取值范围**：0、1。 **默认取值**：0。
    *
    * @return $this
    */
    public function setFlavorType($flavorType)
    {
        $this->container['flavorType'] = $flavorType;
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

