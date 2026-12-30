<?php

namespace HuaweiCloud\SDK\Hss\V5\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class QuotaHostStatistics implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'QuotaHostStatistics';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * version  **参数解释**: 配额版本 **取值范围**: - hss.version.basic：基础版 - hss.version.advanced：专业版 - hss.version.enterprise：企业版 - hss.version.premium：旗舰版 - hss.version.container.enterprise：容器版 - hss.version.wtp：网页防篡改版 - hss.version.container.wtp：容器网页防篡改版
    * totalNum  **参数解释**: 总数 **取值范围**: 最小值0，最大值2147483647
    * aboutToExpireNum  **参数解释**: 即将过期数量 **取值范围**: 最小值0，最大值2147483647
    * idleNum  **参数解释**: 空闲数量 **取值范围**: 最小值0，最大值2147483647
    * hostNum  **参数解释**: 防护主机数量。 **取值范围**: 最小值1，最大值2000000
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'version' => 'string',
            'totalNum' => 'int',
            'aboutToExpireNum' => 'int',
            'idleNum' => 'int',
            'hostNum' => 'int'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * version  **参数解释**: 配额版本 **取值范围**: - hss.version.basic：基础版 - hss.version.advanced：专业版 - hss.version.enterprise：企业版 - hss.version.premium：旗舰版 - hss.version.container.enterprise：容器版 - hss.version.wtp：网页防篡改版 - hss.version.container.wtp：容器网页防篡改版
    * totalNum  **参数解释**: 总数 **取值范围**: 最小值0，最大值2147483647
    * aboutToExpireNum  **参数解释**: 即将过期数量 **取值范围**: 最小值0，最大值2147483647
    * idleNum  **参数解释**: 空闲数量 **取值范围**: 最小值0，最大值2147483647
    * hostNum  **参数解释**: 防护主机数量。 **取值范围**: 最小值1，最大值2000000
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'version' => null,
        'totalNum' => 'int32',
        'aboutToExpireNum' => 'int32',
        'idleNum' => 'int32',
        'hostNum' => 'int32'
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
    * version  **参数解释**: 配额版本 **取值范围**: - hss.version.basic：基础版 - hss.version.advanced：专业版 - hss.version.enterprise：企业版 - hss.version.premium：旗舰版 - hss.version.container.enterprise：容器版 - hss.version.wtp：网页防篡改版 - hss.version.container.wtp：容器网页防篡改版
    * totalNum  **参数解释**: 总数 **取值范围**: 最小值0，最大值2147483647
    * aboutToExpireNum  **参数解释**: 即将过期数量 **取值范围**: 最小值0，最大值2147483647
    * idleNum  **参数解释**: 空闲数量 **取值范围**: 最小值0，最大值2147483647
    * hostNum  **参数解释**: 防护主机数量。 **取值范围**: 最小值1，最大值2000000
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'version' => 'version',
            'totalNum' => 'total_num',
            'aboutToExpireNum' => 'about_to_expire_num',
            'idleNum' => 'idle_num',
            'hostNum' => 'host_num'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * version  **参数解释**: 配额版本 **取值范围**: - hss.version.basic：基础版 - hss.version.advanced：专业版 - hss.version.enterprise：企业版 - hss.version.premium：旗舰版 - hss.version.container.enterprise：容器版 - hss.version.wtp：网页防篡改版 - hss.version.container.wtp：容器网页防篡改版
    * totalNum  **参数解释**: 总数 **取值范围**: 最小值0，最大值2147483647
    * aboutToExpireNum  **参数解释**: 即将过期数量 **取值范围**: 最小值0，最大值2147483647
    * idleNum  **参数解释**: 空闲数量 **取值范围**: 最小值0，最大值2147483647
    * hostNum  **参数解释**: 防护主机数量。 **取值范围**: 最小值1，最大值2000000
    *
    * @var string[]
    */
    protected static $setters = [
            'version' => 'setVersion',
            'totalNum' => 'setTotalNum',
            'aboutToExpireNum' => 'setAboutToExpireNum',
            'idleNum' => 'setIdleNum',
            'hostNum' => 'setHostNum'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * version  **参数解释**: 配额版本 **取值范围**: - hss.version.basic：基础版 - hss.version.advanced：专业版 - hss.version.enterprise：企业版 - hss.version.premium：旗舰版 - hss.version.container.enterprise：容器版 - hss.version.wtp：网页防篡改版 - hss.version.container.wtp：容器网页防篡改版
    * totalNum  **参数解释**: 总数 **取值范围**: 最小值0，最大值2147483647
    * aboutToExpireNum  **参数解释**: 即将过期数量 **取值范围**: 最小值0，最大值2147483647
    * idleNum  **参数解释**: 空闲数量 **取值范围**: 最小值0，最大值2147483647
    * hostNum  **参数解释**: 防护主机数量。 **取值范围**: 最小值1，最大值2000000
    *
    * @var string[]
    */
    protected static $getters = [
            'version' => 'getVersion',
            'totalNum' => 'getTotalNum',
            'aboutToExpireNum' => 'getAboutToExpireNum',
            'idleNum' => 'getIdleNum',
            'hostNum' => 'getHostNum'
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
    const VERSION_HSS_VERSION_BASIC = 'hss.version.basic';
    const VERSION_HSS_VERSION_ADVANCED = 'hss.version.advanced';
    const VERSION_HSS_VERSION_ENTERPRISE = 'hss.version.enterprise';
    const VERSION_HSS_VERSION_PREMIUM = 'hss.version.premium';
    const VERSION_HSS_VERSION_CONTAINER_ENTERPRISE = 'hss.version.container.enterprise';
    const VERSION_HSS_VERSION_WTP = 'hss.version.wtp';
    const VERSION_HSS_VERSION_CONTAINER_WTP = 'hss.version.container.wtp';
    

    /**
    * Gets allowable values of the enum
    *
    * @return string[]
    */
    public function getVersionAllowableValues()
    {
        return [
            self::VERSION_HSS_VERSION_BASIC,
            self::VERSION_HSS_VERSION_ADVANCED,
            self::VERSION_HSS_VERSION_ENTERPRISE,
            self::VERSION_HSS_VERSION_PREMIUM,
            self::VERSION_HSS_VERSION_CONTAINER_ENTERPRISE,
            self::VERSION_HSS_VERSION_WTP,
            self::VERSION_HSS_VERSION_CONTAINER_WTP,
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
        $this->container['version'] = isset($data['version']) ? $data['version'] : null;
        $this->container['totalNum'] = isset($data['totalNum']) ? $data['totalNum'] : null;
        $this->container['aboutToExpireNum'] = isset($data['aboutToExpireNum']) ? $data['aboutToExpireNum'] : null;
        $this->container['idleNum'] = isset($data['idleNum']) ? $data['idleNum'] : null;
        $this->container['hostNum'] = isset($data['hostNum']) ? $data['hostNum'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
            $allowedValues = $this->getVersionAllowableValues();
                if (!is_null($this->container['version']) && !in_array($this->container['version'], $allowedValues, true)) {
                $invalidProperties[] = sprintf(
                "invalid value for 'version', must be one of '%s'",
                implode("', '", $allowedValues)
                );
            }

            if (!is_null($this->container['totalNum']) && ($this->container['totalNum'] > 2147483647)) {
                $invalidProperties[] = "invalid value for 'totalNum', must be smaller than or equal to 2147483647.";
            }
            if (!is_null($this->container['totalNum']) && ($this->container['totalNum'] < 0)) {
                $invalidProperties[] = "invalid value for 'totalNum', must be bigger than or equal to 0.";
            }
            if (!is_null($this->container['aboutToExpireNum']) && ($this->container['aboutToExpireNum'] > 2147483647)) {
                $invalidProperties[] = "invalid value for 'aboutToExpireNum', must be smaller than or equal to 2147483647.";
            }
            if (!is_null($this->container['aboutToExpireNum']) && ($this->container['aboutToExpireNum'] < 0)) {
                $invalidProperties[] = "invalid value for 'aboutToExpireNum', must be bigger than or equal to 0.";
            }
            if (!is_null($this->container['idleNum']) && ($this->container['idleNum'] > 2147483647)) {
                $invalidProperties[] = "invalid value for 'idleNum', must be smaller than or equal to 2147483647.";
            }
            if (!is_null($this->container['idleNum']) && ($this->container['idleNum'] < 0)) {
                $invalidProperties[] = "invalid value for 'idleNum', must be bigger than or equal to 0.";
            }
            if (!is_null($this->container['hostNum']) && ($this->container['hostNum'] > 2000000)) {
                $invalidProperties[] = "invalid value for 'hostNum', must be smaller than or equal to 2000000.";
            }
            if (!is_null($this->container['hostNum']) && ($this->container['hostNum'] < 0)) {
                $invalidProperties[] = "invalid value for 'hostNum', must be bigger than or equal to 0.";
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
    * Gets version
    *  **参数解释**: 配额版本 **取值范围**: - hss.version.basic：基础版 - hss.version.advanced：专业版 - hss.version.enterprise：企业版 - hss.version.premium：旗舰版 - hss.version.container.enterprise：容器版 - hss.version.wtp：网页防篡改版 - hss.version.container.wtp：容器网页防篡改版
    *
    * @return string|null
    */
    public function getVersion()
    {
        return $this->container['version'];
    }

    /**
    * Sets version
    *
    * @param string|null $version **参数解释**: 配额版本 **取值范围**: - hss.version.basic：基础版 - hss.version.advanced：专业版 - hss.version.enterprise：企业版 - hss.version.premium：旗舰版 - hss.version.container.enterprise：容器版 - hss.version.wtp：网页防篡改版 - hss.version.container.wtp：容器网页防篡改版
    *
    * @return $this
    */
    public function setVersion($version)
    {
        $this->container['version'] = $version;
        return $this;
    }

    /**
    * Gets totalNum
    *  **参数解释**: 总数 **取值范围**: 最小值0，最大值2147483647
    *
    * @return int|null
    */
    public function getTotalNum()
    {
        return $this->container['totalNum'];
    }

    /**
    * Sets totalNum
    *
    * @param int|null $totalNum **参数解释**: 总数 **取值范围**: 最小值0，最大值2147483647
    *
    * @return $this
    */
    public function setTotalNum($totalNum)
    {
        $this->container['totalNum'] = $totalNum;
        return $this;
    }

    /**
    * Gets aboutToExpireNum
    *  **参数解释**: 即将过期数量 **取值范围**: 最小值0，最大值2147483647
    *
    * @return int|null
    */
    public function getAboutToExpireNum()
    {
        return $this->container['aboutToExpireNum'];
    }

    /**
    * Sets aboutToExpireNum
    *
    * @param int|null $aboutToExpireNum **参数解释**: 即将过期数量 **取值范围**: 最小值0，最大值2147483647
    *
    * @return $this
    */
    public function setAboutToExpireNum($aboutToExpireNum)
    {
        $this->container['aboutToExpireNum'] = $aboutToExpireNum;
        return $this;
    }

    /**
    * Gets idleNum
    *  **参数解释**: 空闲数量 **取值范围**: 最小值0，最大值2147483647
    *
    * @return int|null
    */
    public function getIdleNum()
    {
        return $this->container['idleNum'];
    }

    /**
    * Sets idleNum
    *
    * @param int|null $idleNum **参数解释**: 空闲数量 **取值范围**: 最小值0，最大值2147483647
    *
    * @return $this
    */
    public function setIdleNum($idleNum)
    {
        $this->container['idleNum'] = $idleNum;
        return $this;
    }

    /**
    * Gets hostNum
    *  **参数解释**: 防护主机数量。 **取值范围**: 最小值1，最大值2000000
    *
    * @return int|null
    */
    public function getHostNum()
    {
        return $this->container['hostNum'];
    }

    /**
    * Sets hostNum
    *
    * @param int|null $hostNum **参数解释**: 防护主机数量。 **取值范围**: 最小值1，最大值2000000
    *
    * @return $this
    */
    public function setHostNum($hostNum)
    {
        $this->container['hostNum'] = $hostNum;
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

