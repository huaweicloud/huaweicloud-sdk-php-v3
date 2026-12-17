<?php

namespace HuaweiCloud\SDK\Aad\V2\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class UpdateFrequencyControlRuleRequestBody implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'UpdateFrequencyControlRuleRequestBody';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * name  规则名称。只能由中文、字母、数字、下划线、连字符、冒号和英文句号组成，且不能超过128个字符长度。
    * limitNum  限速频率，单位为次，范围为1~2147483647（即2^31-1）。
    * limitPeriod  限速周期，单位为秒，范围1~3600。
    * lockTime  阻断时长，单位为秒，范围0~65535。仅防护动作为阻断（BLOCK）时生效。
    * tagType  限速模式：源限速、目的限速。 源限速： - ip：IP限速，根据IP区分单个Web访问者。 - cookie：用户限速，根据Cookie键值区分单个Web访问者。 - header：用户限速，根据Header区分单个Web访问者。 - other：根据Referer（自定义请求访问的来源）字段区分单个Web访问者。  目的限速： - policy：策略限速。 - domain：域名限速。 - url：url限速。
    * tagIndex  用户标识，当限速模式为用户限速（cookie或header）时，需要传该参数。只能由字母、数字、下划线、连字符和英文句号组成，且不能超过2048个字符长度。 选择cookie时，设置cookie字段名，即用户需要根据网站实际情况配置唯一可识别Web访问者的cookie中的某属性变量名。用户标识的cookie，不支持正则，必须完全匹配。例如：如果网站使用cookie中的某个字段name唯一标识用户，那么可以选取name字段来区分Web访问者。 选择header时，设置需要防护的自定义HTTP首部，即用户需要根据网站实际情况配置可识别Web访问者的HTTP首部。
    * tagCondition  tagCondition
    * action  action
    * conditions  限速条件。
    * unlockNum  放行频率，单位为次，范围为0~limit_num值，周期同限速周期。当防护动作类型为dynamic_block（动态阻断）时，传该字段必填数。
    * domainAggregation  域名聚合统计。不支持策略限速。 - true：开启。 - false：关闭。
    * regionAggregation  全局计数。仅支持源限速，目的限速模式下默认开启。 - true：开启。 - false：关闭。
    * captchaLockTime  锁定验证。防护动作为人机验证时，可设置锁定验证时间。当人机验证未通过，在设定时间内的访问都要进行验证。 输入值必须在0到3600之间，当值大于0时，不能小于limit_period限速周期。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'name' => 'string',
            'limitNum' => 'int',
            'limitPeriod' => 'int',
            'lockTime' => 'int',
            'tagType' => 'string',
            'tagIndex' => 'string',
            'tagCondition' => '\HuaweiCloud\SDK\Aad\V2\Model\TagCondition',
            'action' => '\HuaweiCloud\SDK\Aad\V2\Model\ActionInfo',
            'conditions' => '\HuaweiCloud\SDK\Aad\V2\Model\FrequencyControlCondition[]',
            'unlockNum' => 'int',
            'domainAggregation' => 'bool',
            'regionAggregation' => 'bool',
            'captchaLockTime' => 'int'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * name  规则名称。只能由中文、字母、数字、下划线、连字符、冒号和英文句号组成，且不能超过128个字符长度。
    * limitNum  限速频率，单位为次，范围为1~2147483647（即2^31-1）。
    * limitPeriod  限速周期，单位为秒，范围1~3600。
    * lockTime  阻断时长，单位为秒，范围0~65535。仅防护动作为阻断（BLOCK）时生效。
    * tagType  限速模式：源限速、目的限速。 源限速： - ip：IP限速，根据IP区分单个Web访问者。 - cookie：用户限速，根据Cookie键值区分单个Web访问者。 - header：用户限速，根据Header区分单个Web访问者。 - other：根据Referer（自定义请求访问的来源）字段区分单个Web访问者。  目的限速： - policy：策略限速。 - domain：域名限速。 - url：url限速。
    * tagIndex  用户标识，当限速模式为用户限速（cookie或header）时，需要传该参数。只能由字母、数字、下划线、连字符和英文句号组成，且不能超过2048个字符长度。 选择cookie时，设置cookie字段名，即用户需要根据网站实际情况配置唯一可识别Web访问者的cookie中的某属性变量名。用户标识的cookie，不支持正则，必须完全匹配。例如：如果网站使用cookie中的某个字段name唯一标识用户，那么可以选取name字段来区分Web访问者。 选择header时，设置需要防护的自定义HTTP首部，即用户需要根据网站实际情况配置可识别Web访问者的HTTP首部。
    * tagCondition  tagCondition
    * action  action
    * conditions  限速条件。
    * unlockNum  放行频率，单位为次，范围为0~limit_num值，周期同限速周期。当防护动作类型为dynamic_block（动态阻断）时，传该字段必填数。
    * domainAggregation  域名聚合统计。不支持策略限速。 - true：开启。 - false：关闭。
    * regionAggregation  全局计数。仅支持源限速，目的限速模式下默认开启。 - true：开启。 - false：关闭。
    * captchaLockTime  锁定验证。防护动作为人机验证时，可设置锁定验证时间。当人机验证未通过，在设定时间内的访问都要进行验证。 输入值必须在0到3600之间，当值大于0时，不能小于limit_period限速周期。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'name' => null,
        'limitNum' => 'int32',
        'limitPeriod' => 'int32',
        'lockTime' => 'int32',
        'tagType' => null,
        'tagIndex' => null,
        'tagCondition' => null,
        'action' => null,
        'conditions' => null,
        'unlockNum' => 'int32',
        'domainAggregation' => null,
        'regionAggregation' => null,
        'captchaLockTime' => 'int32'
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
    * name  规则名称。只能由中文、字母、数字、下划线、连字符、冒号和英文句号组成，且不能超过128个字符长度。
    * limitNum  限速频率，单位为次，范围为1~2147483647（即2^31-1）。
    * limitPeriod  限速周期，单位为秒，范围1~3600。
    * lockTime  阻断时长，单位为秒，范围0~65535。仅防护动作为阻断（BLOCK）时生效。
    * tagType  限速模式：源限速、目的限速。 源限速： - ip：IP限速，根据IP区分单个Web访问者。 - cookie：用户限速，根据Cookie键值区分单个Web访问者。 - header：用户限速，根据Header区分单个Web访问者。 - other：根据Referer（自定义请求访问的来源）字段区分单个Web访问者。  目的限速： - policy：策略限速。 - domain：域名限速。 - url：url限速。
    * tagIndex  用户标识，当限速模式为用户限速（cookie或header）时，需要传该参数。只能由字母、数字、下划线、连字符和英文句号组成，且不能超过2048个字符长度。 选择cookie时，设置cookie字段名，即用户需要根据网站实际情况配置唯一可识别Web访问者的cookie中的某属性变量名。用户标识的cookie，不支持正则，必须完全匹配。例如：如果网站使用cookie中的某个字段name唯一标识用户，那么可以选取name字段来区分Web访问者。 选择header时，设置需要防护的自定义HTTP首部，即用户需要根据网站实际情况配置可识别Web访问者的HTTP首部。
    * tagCondition  tagCondition
    * action  action
    * conditions  限速条件。
    * unlockNum  放行频率，单位为次，范围为0~limit_num值，周期同限速周期。当防护动作类型为dynamic_block（动态阻断）时，传该字段必填数。
    * domainAggregation  域名聚合统计。不支持策略限速。 - true：开启。 - false：关闭。
    * regionAggregation  全局计数。仅支持源限速，目的限速模式下默认开启。 - true：开启。 - false：关闭。
    * captchaLockTime  锁定验证。防护动作为人机验证时，可设置锁定验证时间。当人机验证未通过，在设定时间内的访问都要进行验证。 输入值必须在0到3600之间，当值大于0时，不能小于limit_period限速周期。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'name' => 'name',
            'limitNum' => 'limit_num',
            'limitPeriod' => 'limit_period',
            'lockTime' => 'lock_time',
            'tagType' => 'tag_type',
            'tagIndex' => 'tag_index',
            'tagCondition' => 'tag_condition',
            'action' => 'action',
            'conditions' => 'conditions',
            'unlockNum' => 'unlock_num',
            'domainAggregation' => 'domain_aggregation',
            'regionAggregation' => 'region_aggregation',
            'captchaLockTime' => 'captcha_lock_time'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * name  规则名称。只能由中文、字母、数字、下划线、连字符、冒号和英文句号组成，且不能超过128个字符长度。
    * limitNum  限速频率，单位为次，范围为1~2147483647（即2^31-1）。
    * limitPeriod  限速周期，单位为秒，范围1~3600。
    * lockTime  阻断时长，单位为秒，范围0~65535。仅防护动作为阻断（BLOCK）时生效。
    * tagType  限速模式：源限速、目的限速。 源限速： - ip：IP限速，根据IP区分单个Web访问者。 - cookie：用户限速，根据Cookie键值区分单个Web访问者。 - header：用户限速，根据Header区分单个Web访问者。 - other：根据Referer（自定义请求访问的来源）字段区分单个Web访问者。  目的限速： - policy：策略限速。 - domain：域名限速。 - url：url限速。
    * tagIndex  用户标识，当限速模式为用户限速（cookie或header）时，需要传该参数。只能由字母、数字、下划线、连字符和英文句号组成，且不能超过2048个字符长度。 选择cookie时，设置cookie字段名，即用户需要根据网站实际情况配置唯一可识别Web访问者的cookie中的某属性变量名。用户标识的cookie，不支持正则，必须完全匹配。例如：如果网站使用cookie中的某个字段name唯一标识用户，那么可以选取name字段来区分Web访问者。 选择header时，设置需要防护的自定义HTTP首部，即用户需要根据网站实际情况配置可识别Web访问者的HTTP首部。
    * tagCondition  tagCondition
    * action  action
    * conditions  限速条件。
    * unlockNum  放行频率，单位为次，范围为0~limit_num值，周期同限速周期。当防护动作类型为dynamic_block（动态阻断）时，传该字段必填数。
    * domainAggregation  域名聚合统计。不支持策略限速。 - true：开启。 - false：关闭。
    * regionAggregation  全局计数。仅支持源限速，目的限速模式下默认开启。 - true：开启。 - false：关闭。
    * captchaLockTime  锁定验证。防护动作为人机验证时，可设置锁定验证时间。当人机验证未通过，在设定时间内的访问都要进行验证。 输入值必须在0到3600之间，当值大于0时，不能小于limit_period限速周期。
    *
    * @var string[]
    */
    protected static $setters = [
            'name' => 'setName',
            'limitNum' => 'setLimitNum',
            'limitPeriod' => 'setLimitPeriod',
            'lockTime' => 'setLockTime',
            'tagType' => 'setTagType',
            'tagIndex' => 'setTagIndex',
            'tagCondition' => 'setTagCondition',
            'action' => 'setAction',
            'conditions' => 'setConditions',
            'unlockNum' => 'setUnlockNum',
            'domainAggregation' => 'setDomainAggregation',
            'regionAggregation' => 'setRegionAggregation',
            'captchaLockTime' => 'setCaptchaLockTime'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * name  规则名称。只能由中文、字母、数字、下划线、连字符、冒号和英文句号组成，且不能超过128个字符长度。
    * limitNum  限速频率，单位为次，范围为1~2147483647（即2^31-1）。
    * limitPeriod  限速周期，单位为秒，范围1~3600。
    * lockTime  阻断时长，单位为秒，范围0~65535。仅防护动作为阻断（BLOCK）时生效。
    * tagType  限速模式：源限速、目的限速。 源限速： - ip：IP限速，根据IP区分单个Web访问者。 - cookie：用户限速，根据Cookie键值区分单个Web访问者。 - header：用户限速，根据Header区分单个Web访问者。 - other：根据Referer（自定义请求访问的来源）字段区分单个Web访问者。  目的限速： - policy：策略限速。 - domain：域名限速。 - url：url限速。
    * tagIndex  用户标识，当限速模式为用户限速（cookie或header）时，需要传该参数。只能由字母、数字、下划线、连字符和英文句号组成，且不能超过2048个字符长度。 选择cookie时，设置cookie字段名，即用户需要根据网站实际情况配置唯一可识别Web访问者的cookie中的某属性变量名。用户标识的cookie，不支持正则，必须完全匹配。例如：如果网站使用cookie中的某个字段name唯一标识用户，那么可以选取name字段来区分Web访问者。 选择header时，设置需要防护的自定义HTTP首部，即用户需要根据网站实际情况配置可识别Web访问者的HTTP首部。
    * tagCondition  tagCondition
    * action  action
    * conditions  限速条件。
    * unlockNum  放行频率，单位为次，范围为0~limit_num值，周期同限速周期。当防护动作类型为dynamic_block（动态阻断）时，传该字段必填数。
    * domainAggregation  域名聚合统计。不支持策略限速。 - true：开启。 - false：关闭。
    * regionAggregation  全局计数。仅支持源限速，目的限速模式下默认开启。 - true：开启。 - false：关闭。
    * captchaLockTime  锁定验证。防护动作为人机验证时，可设置锁定验证时间。当人机验证未通过，在设定时间内的访问都要进行验证。 输入值必须在0到3600之间，当值大于0时，不能小于limit_period限速周期。
    *
    * @var string[]
    */
    protected static $getters = [
            'name' => 'getName',
            'limitNum' => 'getLimitNum',
            'limitPeriod' => 'getLimitPeriod',
            'lockTime' => 'getLockTime',
            'tagType' => 'getTagType',
            'tagIndex' => 'getTagIndex',
            'tagCondition' => 'getTagCondition',
            'action' => 'getAction',
            'conditions' => 'getConditions',
            'unlockNum' => 'getUnlockNum',
            'domainAggregation' => 'getDomainAggregation',
            'regionAggregation' => 'getRegionAggregation',
            'captchaLockTime' => 'getCaptchaLockTime'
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
        $this->container['name'] = isset($data['name']) ? $data['name'] : null;
        $this->container['limitNum'] = isset($data['limitNum']) ? $data['limitNum'] : null;
        $this->container['limitPeriod'] = isset($data['limitPeriod']) ? $data['limitPeriod'] : null;
        $this->container['lockTime'] = isset($data['lockTime']) ? $data['lockTime'] : null;
        $this->container['tagType'] = isset($data['tagType']) ? $data['tagType'] : null;
        $this->container['tagIndex'] = isset($data['tagIndex']) ? $data['tagIndex'] : null;
        $this->container['tagCondition'] = isset($data['tagCondition']) ? $data['tagCondition'] : null;
        $this->container['action'] = isset($data['action']) ? $data['action'] : null;
        $this->container['conditions'] = isset($data['conditions']) ? $data['conditions'] : null;
        $this->container['unlockNum'] = isset($data['unlockNum']) ? $data['unlockNum'] : null;
        $this->container['domainAggregation'] = isset($data['domainAggregation']) ? $data['domainAggregation'] : null;
        $this->container['regionAggregation'] = isset($data['regionAggregation']) ? $data['regionAggregation'] : null;
        $this->container['captchaLockTime'] = isset($data['captchaLockTime']) ? $data['captchaLockTime'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['name'] === null) {
            $invalidProperties[] = "'name' can't be null";
        }
            if ((mb_strlen($this->container['name']) > 128)) {
                $invalidProperties[] = "invalid value for 'name', the character length must be smaller than or equal to 128.";
            }
            if ((mb_strlen($this->container['name']) < 0)) {
                $invalidProperties[] = "invalid value for 'name', the character length must be bigger than or equal to 0.";
            }
        if ($this->container['limitNum'] === null) {
            $invalidProperties[] = "'limitNum' can't be null";
        }
        if ($this->container['limitPeriod'] === null) {
            $invalidProperties[] = "'limitPeriod' can't be null";
        }
        if ($this->container['tagType'] === null) {
            $invalidProperties[] = "'tagType' can't be null";
        }
            if ((mb_strlen($this->container['tagType']) > 32768)) {
                $invalidProperties[] = "invalid value for 'tagType', the character length must be smaller than or equal to 32768.";
            }
            if ((mb_strlen($this->container['tagType']) < 0)) {
                $invalidProperties[] = "invalid value for 'tagType', the character length must be bigger than or equal to 0.";
            }
            if (!is_null($this->container['tagIndex']) && (mb_strlen($this->container['tagIndex']) > 2048)) {
                $invalidProperties[] = "invalid value for 'tagIndex', the character length must be smaller than or equal to 2048.";
            }
            if (!is_null($this->container['tagIndex']) && (mb_strlen($this->container['tagIndex']) < 0)) {
                $invalidProperties[] = "invalid value for 'tagIndex', the character length must be bigger than or equal to 0.";
            }
        if ($this->container['action'] === null) {
            $invalidProperties[] = "'action' can't be null";
        }
        if ($this->container['conditions'] === null) {
            $invalidProperties[] = "'conditions' can't be null";
        }
        if ($this->container['domainAggregation'] === null) {
            $invalidProperties[] = "'domainAggregation' can't be null";
        }
            if (!is_null($this->container['captchaLockTime']) && ($this->container['captchaLockTime'] > 3600)) {
                $invalidProperties[] = "invalid value for 'captchaLockTime', must be smaller than or equal to 3600.";
            }
            if (!is_null($this->container['captchaLockTime']) && ($this->container['captchaLockTime'] < 0)) {
                $invalidProperties[] = "invalid value for 'captchaLockTime', must be bigger than or equal to 0.";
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
    * Gets name
    *  规则名称。只能由中文、字母、数字、下划线、连字符、冒号和英文句号组成，且不能超过128个字符长度。
    *
    * @return string
    */
    public function getName()
    {
        return $this->container['name'];
    }

    /**
    * Sets name
    *
    * @param string $name 规则名称。只能由中文、字母、数字、下划线、连字符、冒号和英文句号组成，且不能超过128个字符长度。
    *
    * @return $this
    */
    public function setName($name)
    {
        $this->container['name'] = $name;
        return $this;
    }

    /**
    * Gets limitNum
    *  限速频率，单位为次，范围为1~2147483647（即2^31-1）。
    *
    * @return int
    */
    public function getLimitNum()
    {
        return $this->container['limitNum'];
    }

    /**
    * Sets limitNum
    *
    * @param int $limitNum 限速频率，单位为次，范围为1~2147483647（即2^31-1）。
    *
    * @return $this
    */
    public function setLimitNum($limitNum)
    {
        $this->container['limitNum'] = $limitNum;
        return $this;
    }

    /**
    * Gets limitPeriod
    *  限速周期，单位为秒，范围1~3600。
    *
    * @return int
    */
    public function getLimitPeriod()
    {
        return $this->container['limitPeriod'];
    }

    /**
    * Sets limitPeriod
    *
    * @param int $limitPeriod 限速周期，单位为秒，范围1~3600。
    *
    * @return $this
    */
    public function setLimitPeriod($limitPeriod)
    {
        $this->container['limitPeriod'] = $limitPeriod;
        return $this;
    }

    /**
    * Gets lockTime
    *  阻断时长，单位为秒，范围0~65535。仅防护动作为阻断（BLOCK）时生效。
    *
    * @return int|null
    */
    public function getLockTime()
    {
        return $this->container['lockTime'];
    }

    /**
    * Sets lockTime
    *
    * @param int|null $lockTime 阻断时长，单位为秒，范围0~65535。仅防护动作为阻断（BLOCK）时生效。
    *
    * @return $this
    */
    public function setLockTime($lockTime)
    {
        $this->container['lockTime'] = $lockTime;
        return $this;
    }

    /**
    * Gets tagType
    *  限速模式：源限速、目的限速。 源限速： - ip：IP限速，根据IP区分单个Web访问者。 - cookie：用户限速，根据Cookie键值区分单个Web访问者。 - header：用户限速，根据Header区分单个Web访问者。 - other：根据Referer（自定义请求访问的来源）字段区分单个Web访问者。  目的限速： - policy：策略限速。 - domain：域名限速。 - url：url限速。
    *
    * @return string
    */
    public function getTagType()
    {
        return $this->container['tagType'];
    }

    /**
    * Sets tagType
    *
    * @param string $tagType 限速模式：源限速、目的限速。 源限速： - ip：IP限速，根据IP区分单个Web访问者。 - cookie：用户限速，根据Cookie键值区分单个Web访问者。 - header：用户限速，根据Header区分单个Web访问者。 - other：根据Referer（自定义请求访问的来源）字段区分单个Web访问者。  目的限速： - policy：策略限速。 - domain：域名限速。 - url：url限速。
    *
    * @return $this
    */
    public function setTagType($tagType)
    {
        $this->container['tagType'] = $tagType;
        return $this;
    }

    /**
    * Gets tagIndex
    *  用户标识，当限速模式为用户限速（cookie或header）时，需要传该参数。只能由字母、数字、下划线、连字符和英文句号组成，且不能超过2048个字符长度。 选择cookie时，设置cookie字段名，即用户需要根据网站实际情况配置唯一可识别Web访问者的cookie中的某属性变量名。用户标识的cookie，不支持正则，必须完全匹配。例如：如果网站使用cookie中的某个字段name唯一标识用户，那么可以选取name字段来区分Web访问者。 选择header时，设置需要防护的自定义HTTP首部，即用户需要根据网站实际情况配置可识别Web访问者的HTTP首部。
    *
    * @return string|null
    */
    public function getTagIndex()
    {
        return $this->container['tagIndex'];
    }

    /**
    * Sets tagIndex
    *
    * @param string|null $tagIndex 用户标识，当限速模式为用户限速（cookie或header）时，需要传该参数。只能由字母、数字、下划线、连字符和英文句号组成，且不能超过2048个字符长度。 选择cookie时，设置cookie字段名，即用户需要根据网站实际情况配置唯一可识别Web访问者的cookie中的某属性变量名。用户标识的cookie，不支持正则，必须完全匹配。例如：如果网站使用cookie中的某个字段name唯一标识用户，那么可以选取name字段来区分Web访问者。 选择header时，设置需要防护的自定义HTTP首部，即用户需要根据网站实际情况配置可识别Web访问者的HTTP首部。
    *
    * @return $this
    */
    public function setTagIndex($tagIndex)
    {
        $this->container['tagIndex'] = $tagIndex;
        return $this;
    }

    /**
    * Gets tagCondition
    *  tagCondition
    *
    * @return \HuaweiCloud\SDK\Aad\V2\Model\TagCondition|null
    */
    public function getTagCondition()
    {
        return $this->container['tagCondition'];
    }

    /**
    * Sets tagCondition
    *
    * @param \HuaweiCloud\SDK\Aad\V2\Model\TagCondition|null $tagCondition tagCondition
    *
    * @return $this
    */
    public function setTagCondition($tagCondition)
    {
        $this->container['tagCondition'] = $tagCondition;
        return $this;
    }

    /**
    * Gets action
    *  action
    *
    * @return \HuaweiCloud\SDK\Aad\V2\Model\ActionInfo
    */
    public function getAction()
    {
        return $this->container['action'];
    }

    /**
    * Sets action
    *
    * @param \HuaweiCloud\SDK\Aad\V2\Model\ActionInfo $action action
    *
    * @return $this
    */
    public function setAction($action)
    {
        $this->container['action'] = $action;
        return $this;
    }

    /**
    * Gets conditions
    *  限速条件。
    *
    * @return \HuaweiCloud\SDK\Aad\V2\Model\FrequencyControlCondition[]
    */
    public function getConditions()
    {
        return $this->container['conditions'];
    }

    /**
    * Sets conditions
    *
    * @param \HuaweiCloud\SDK\Aad\V2\Model\FrequencyControlCondition[] $conditions 限速条件。
    *
    * @return $this
    */
    public function setConditions($conditions)
    {
        $this->container['conditions'] = $conditions;
        return $this;
    }

    /**
    * Gets unlockNum
    *  放行频率，单位为次，范围为0~limit_num值，周期同限速周期。当防护动作类型为dynamic_block（动态阻断）时，传该字段必填数。
    *
    * @return int|null
    */
    public function getUnlockNum()
    {
        return $this->container['unlockNum'];
    }

    /**
    * Sets unlockNum
    *
    * @param int|null $unlockNum 放行频率，单位为次，范围为0~limit_num值，周期同限速周期。当防护动作类型为dynamic_block（动态阻断）时，传该字段必填数。
    *
    * @return $this
    */
    public function setUnlockNum($unlockNum)
    {
        $this->container['unlockNum'] = $unlockNum;
        return $this;
    }

    /**
    * Gets domainAggregation
    *  域名聚合统计。不支持策略限速。 - true：开启。 - false：关闭。
    *
    * @return bool
    */
    public function getDomainAggregation()
    {
        return $this->container['domainAggregation'];
    }

    /**
    * Sets domainAggregation
    *
    * @param bool $domainAggregation 域名聚合统计。不支持策略限速。 - true：开启。 - false：关闭。
    *
    * @return $this
    */
    public function setDomainAggregation($domainAggregation)
    {
        $this->container['domainAggregation'] = $domainAggregation;
        return $this;
    }

    /**
    * Gets regionAggregation
    *  全局计数。仅支持源限速，目的限速模式下默认开启。 - true：开启。 - false：关闭。
    *
    * @return bool|null
    */
    public function getRegionAggregation()
    {
        return $this->container['regionAggregation'];
    }

    /**
    * Sets regionAggregation
    *
    * @param bool|null $regionAggregation 全局计数。仅支持源限速，目的限速模式下默认开启。 - true：开启。 - false：关闭。
    *
    * @return $this
    */
    public function setRegionAggregation($regionAggregation)
    {
        $this->container['regionAggregation'] = $regionAggregation;
        return $this;
    }

    /**
    * Gets captchaLockTime
    *  锁定验证。防护动作为人机验证时，可设置锁定验证时间。当人机验证未通过，在设定时间内的访问都要进行验证。 输入值必须在0到3600之间，当值大于0时，不能小于limit_period限速周期。
    *
    * @return int|null
    */
    public function getCaptchaLockTime()
    {
        return $this->container['captchaLockTime'];
    }

    /**
    * Sets captchaLockTime
    *
    * @param int|null $captchaLockTime 锁定验证。防护动作为人机验证时，可设置锁定验证时间。当人机验证未通过，在设定时间内的访问都要进行验证。 输入值必须在0到3600之间，当值大于0时，不能小于limit_period限速周期。
    *
    * @return $this
    */
    public function setCaptchaLockTime($captchaLockTime)
    {
        $this->container['captchaLockTime'] = $captchaLockTime;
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

