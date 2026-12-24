<?php

namespace HuaweiCloud\SDK\Rds\V3\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class UpdateAutoSqlLimitingReq implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'UpdateAutoSqlLimitingReq';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * cpuUsage  **参数解释**：  CPU使用率阈值。  **约束限制**：  condition参数为空时，cpu_usage与active_sessions参数只能填入一个。  **取值范围**：  70-100。  **默认取值**：  不涉及。
    * activeSessions  **参数解释**：  活跃会话数阈值。  **约束限制**：  condition参数为空时，cpu_usage与active_sessions参数只能填入一个。  **取值范围**：  1-5000。  **默认取值**：  不涉及。
    * condition  **参数解释**：  进行CPU、活跃会话的复合判断条件。  **约束限制**：  不涉及。  **取值范围**：  - or：cpu_usage和active_sessions条件满足任意一种，进行自治限流。 - and：cpu_usage和active_sessions条件均满足时，进行自治限流。 - 空：只使用cpu_usage和active_sessions中的一种条件进行限流检测。  **默认取值**：  空。
    * duration  **参数解释**：  触发限流的异常事件持续时长（分钟）。  **约束限制**：  不涉及。  **取值范围**：  2-60。  **默认取值**：  不涉及。
    * startTime  **参数解释**：  限流时间窗起始时间。  **约束限制**：  不涉及。  **取值范围**：  00:00-23:59。  **默认取值**：  不涉及。
    * endTime  **参数解释**：  限流时间窗结束时间。  **约束限制**：  不涉及。  **取值范围**：  00:00-23:59。  **默认取值**：  不涉及。
    * sessionAllow  **参数解释**：  限流期间，允许执行的SQL数量。  **约束限制**：  仅当is_keyword不为true时，该参数生效。  **取值范围**：  0-5000。  **默认取值**：  不涉及。
    * user  **参数解释**：  限流的用户列表。  **约束限制**：  仅当is_keyword不为true时，该参数生效。  **取值范围**：  不涉及。  **默认取值**：  不涉及。
    * db  **参数解释**：  限流的数据库库名列表。  **约束限制**：  仅当is_keyword不为true时，该参数生效。  **取值范围**：  不涉及。  **默认取值**：  不涉及。
    * clearTime  **参数解释**：  每次限流的最大时长（分钟）。  **约束限制**：  不涉及。  **取值范围**：  1-1440。  **默认取值**：  不涉及。
    * isKeyword  **参数解释**：  自治限流是否使用关键字限流。  **约束限制**：  该功能为白名单功能，如果需要使用，请提交工单申请。  **取值范围**：  - true：自治限流使用关键字限流。 - false：自治限流使用非关键字限流。  **默认取值**：  false。
    * maxConcurrency  **参数解释**：  触发自治限流关键字限流时，单条限流规则限制的SQL并发数。  **约束限制**：  仅当is_keyword为true时，该参数生效。  **取值范围**：  0-10000000。  **默认取值**：  不涉及。
    * retainSqlRule  **参数解释**：  是否保留已有SQL限流规则。  使用关键字方式限流会开启SQL限流开关，如果当前SQL限流开关状态为关闭，SQL限流规则将被清理。  **约束限制**：  仅当is_keyword为true时，该参数生效。  **取值范围**：  - true：保留存量限流规则。 - false：不保留存量限流规则。  **默认取值**：  false。
    * killSessionSwitch  **参数解释**：  使用关键字自治限流，触发限流时是否kill满足规则的已有会话。  **约束限制**：  仅当is_keyword为true时，该参数生效。  **取值范围**：  - true：触发限流时kill满足规则的已有会话。 - false：触发限流时不kill满足规则的已有会话。  **默认取值**：  false。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'cpuUsage' => 'int',
            'activeSessions' => 'int',
            'condition' => 'string',
            'duration' => 'int',
            'startTime' => 'string',
            'endTime' => 'string',
            'sessionAllow' => 'int',
            'user' => 'string[]',
            'db' => 'string[]',
            'clearTime' => 'int',
            'isKeyword' => 'bool',
            'maxConcurrency' => 'int',
            'retainSqlRule' => 'bool',
            'killSessionSwitch' => 'bool'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * cpuUsage  **参数解释**：  CPU使用率阈值。  **约束限制**：  condition参数为空时，cpu_usage与active_sessions参数只能填入一个。  **取值范围**：  70-100。  **默认取值**：  不涉及。
    * activeSessions  **参数解释**：  活跃会话数阈值。  **约束限制**：  condition参数为空时，cpu_usage与active_sessions参数只能填入一个。  **取值范围**：  1-5000。  **默认取值**：  不涉及。
    * condition  **参数解释**：  进行CPU、活跃会话的复合判断条件。  **约束限制**：  不涉及。  **取值范围**：  - or：cpu_usage和active_sessions条件满足任意一种，进行自治限流。 - and：cpu_usage和active_sessions条件均满足时，进行自治限流。 - 空：只使用cpu_usage和active_sessions中的一种条件进行限流检测。  **默认取值**：  空。
    * duration  **参数解释**：  触发限流的异常事件持续时长（分钟）。  **约束限制**：  不涉及。  **取值范围**：  2-60。  **默认取值**：  不涉及。
    * startTime  **参数解释**：  限流时间窗起始时间。  **约束限制**：  不涉及。  **取值范围**：  00:00-23:59。  **默认取值**：  不涉及。
    * endTime  **参数解释**：  限流时间窗结束时间。  **约束限制**：  不涉及。  **取值范围**：  00:00-23:59。  **默认取值**：  不涉及。
    * sessionAllow  **参数解释**：  限流期间，允许执行的SQL数量。  **约束限制**：  仅当is_keyword不为true时，该参数生效。  **取值范围**：  0-5000。  **默认取值**：  不涉及。
    * user  **参数解释**：  限流的用户列表。  **约束限制**：  仅当is_keyword不为true时，该参数生效。  **取值范围**：  不涉及。  **默认取值**：  不涉及。
    * db  **参数解释**：  限流的数据库库名列表。  **约束限制**：  仅当is_keyword不为true时，该参数生效。  **取值范围**：  不涉及。  **默认取值**：  不涉及。
    * clearTime  **参数解释**：  每次限流的最大时长（分钟）。  **约束限制**：  不涉及。  **取值范围**：  1-1440。  **默认取值**：  不涉及。
    * isKeyword  **参数解释**：  自治限流是否使用关键字限流。  **约束限制**：  该功能为白名单功能，如果需要使用，请提交工单申请。  **取值范围**：  - true：自治限流使用关键字限流。 - false：自治限流使用非关键字限流。  **默认取值**：  false。
    * maxConcurrency  **参数解释**：  触发自治限流关键字限流时，单条限流规则限制的SQL并发数。  **约束限制**：  仅当is_keyword为true时，该参数生效。  **取值范围**：  0-10000000。  **默认取值**：  不涉及。
    * retainSqlRule  **参数解释**：  是否保留已有SQL限流规则。  使用关键字方式限流会开启SQL限流开关，如果当前SQL限流开关状态为关闭，SQL限流规则将被清理。  **约束限制**：  仅当is_keyword为true时，该参数生效。  **取值范围**：  - true：保留存量限流规则。 - false：不保留存量限流规则。  **默认取值**：  false。
    * killSessionSwitch  **参数解释**：  使用关键字自治限流，触发限流时是否kill满足规则的已有会话。  **约束限制**：  仅当is_keyword为true时，该参数生效。  **取值范围**：  - true：触发限流时kill满足规则的已有会话。 - false：触发限流时不kill满足规则的已有会话。  **默认取值**：  false。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'cpuUsage' => 'int32',
        'activeSessions' => 'int32',
        'condition' => null,
        'duration' => 'int32',
        'startTime' => null,
        'endTime' => null,
        'sessionAllow' => 'int32',
        'user' => null,
        'db' => null,
        'clearTime' => 'int32',
        'isKeyword' => null,
        'maxConcurrency' => 'int32',
        'retainSqlRule' => null,
        'killSessionSwitch' => null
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
    * cpuUsage  **参数解释**：  CPU使用率阈值。  **约束限制**：  condition参数为空时，cpu_usage与active_sessions参数只能填入一个。  **取值范围**：  70-100。  **默认取值**：  不涉及。
    * activeSessions  **参数解释**：  活跃会话数阈值。  **约束限制**：  condition参数为空时，cpu_usage与active_sessions参数只能填入一个。  **取值范围**：  1-5000。  **默认取值**：  不涉及。
    * condition  **参数解释**：  进行CPU、活跃会话的复合判断条件。  **约束限制**：  不涉及。  **取值范围**：  - or：cpu_usage和active_sessions条件满足任意一种，进行自治限流。 - and：cpu_usage和active_sessions条件均满足时，进行自治限流。 - 空：只使用cpu_usage和active_sessions中的一种条件进行限流检测。  **默认取值**：  空。
    * duration  **参数解释**：  触发限流的异常事件持续时长（分钟）。  **约束限制**：  不涉及。  **取值范围**：  2-60。  **默认取值**：  不涉及。
    * startTime  **参数解释**：  限流时间窗起始时间。  **约束限制**：  不涉及。  **取值范围**：  00:00-23:59。  **默认取值**：  不涉及。
    * endTime  **参数解释**：  限流时间窗结束时间。  **约束限制**：  不涉及。  **取值范围**：  00:00-23:59。  **默认取值**：  不涉及。
    * sessionAllow  **参数解释**：  限流期间，允许执行的SQL数量。  **约束限制**：  仅当is_keyword不为true时，该参数生效。  **取值范围**：  0-5000。  **默认取值**：  不涉及。
    * user  **参数解释**：  限流的用户列表。  **约束限制**：  仅当is_keyword不为true时，该参数生效。  **取值范围**：  不涉及。  **默认取值**：  不涉及。
    * db  **参数解释**：  限流的数据库库名列表。  **约束限制**：  仅当is_keyword不为true时，该参数生效。  **取值范围**：  不涉及。  **默认取值**：  不涉及。
    * clearTime  **参数解释**：  每次限流的最大时长（分钟）。  **约束限制**：  不涉及。  **取值范围**：  1-1440。  **默认取值**：  不涉及。
    * isKeyword  **参数解释**：  自治限流是否使用关键字限流。  **约束限制**：  该功能为白名单功能，如果需要使用，请提交工单申请。  **取值范围**：  - true：自治限流使用关键字限流。 - false：自治限流使用非关键字限流。  **默认取值**：  false。
    * maxConcurrency  **参数解释**：  触发自治限流关键字限流时，单条限流规则限制的SQL并发数。  **约束限制**：  仅当is_keyword为true时，该参数生效。  **取值范围**：  0-10000000。  **默认取值**：  不涉及。
    * retainSqlRule  **参数解释**：  是否保留已有SQL限流规则。  使用关键字方式限流会开启SQL限流开关，如果当前SQL限流开关状态为关闭，SQL限流规则将被清理。  **约束限制**：  仅当is_keyword为true时，该参数生效。  **取值范围**：  - true：保留存量限流规则。 - false：不保留存量限流规则。  **默认取值**：  false。
    * killSessionSwitch  **参数解释**：  使用关键字自治限流，触发限流时是否kill满足规则的已有会话。  **约束限制**：  仅当is_keyword为true时，该参数生效。  **取值范围**：  - true：触发限流时kill满足规则的已有会话。 - false：触发限流时不kill满足规则的已有会话。  **默认取值**：  false。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'cpuUsage' => 'cpu_usage',
            'activeSessions' => 'active_sessions',
            'condition' => 'condition',
            'duration' => 'duration',
            'startTime' => 'start_time',
            'endTime' => 'end_time',
            'sessionAllow' => 'session_allow',
            'user' => 'user',
            'db' => 'db',
            'clearTime' => 'clear_time',
            'isKeyword' => 'is_keyword',
            'maxConcurrency' => 'max_concurrency',
            'retainSqlRule' => 'retain_sql_rule',
            'killSessionSwitch' => 'kill_session_switch'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * cpuUsage  **参数解释**：  CPU使用率阈值。  **约束限制**：  condition参数为空时，cpu_usage与active_sessions参数只能填入一个。  **取值范围**：  70-100。  **默认取值**：  不涉及。
    * activeSessions  **参数解释**：  活跃会话数阈值。  **约束限制**：  condition参数为空时，cpu_usage与active_sessions参数只能填入一个。  **取值范围**：  1-5000。  **默认取值**：  不涉及。
    * condition  **参数解释**：  进行CPU、活跃会话的复合判断条件。  **约束限制**：  不涉及。  **取值范围**：  - or：cpu_usage和active_sessions条件满足任意一种，进行自治限流。 - and：cpu_usage和active_sessions条件均满足时，进行自治限流。 - 空：只使用cpu_usage和active_sessions中的一种条件进行限流检测。  **默认取值**：  空。
    * duration  **参数解释**：  触发限流的异常事件持续时长（分钟）。  **约束限制**：  不涉及。  **取值范围**：  2-60。  **默认取值**：  不涉及。
    * startTime  **参数解释**：  限流时间窗起始时间。  **约束限制**：  不涉及。  **取值范围**：  00:00-23:59。  **默认取值**：  不涉及。
    * endTime  **参数解释**：  限流时间窗结束时间。  **约束限制**：  不涉及。  **取值范围**：  00:00-23:59。  **默认取值**：  不涉及。
    * sessionAllow  **参数解释**：  限流期间，允许执行的SQL数量。  **约束限制**：  仅当is_keyword不为true时，该参数生效。  **取值范围**：  0-5000。  **默认取值**：  不涉及。
    * user  **参数解释**：  限流的用户列表。  **约束限制**：  仅当is_keyword不为true时，该参数生效。  **取值范围**：  不涉及。  **默认取值**：  不涉及。
    * db  **参数解释**：  限流的数据库库名列表。  **约束限制**：  仅当is_keyword不为true时，该参数生效。  **取值范围**：  不涉及。  **默认取值**：  不涉及。
    * clearTime  **参数解释**：  每次限流的最大时长（分钟）。  **约束限制**：  不涉及。  **取值范围**：  1-1440。  **默认取值**：  不涉及。
    * isKeyword  **参数解释**：  自治限流是否使用关键字限流。  **约束限制**：  该功能为白名单功能，如果需要使用，请提交工单申请。  **取值范围**：  - true：自治限流使用关键字限流。 - false：自治限流使用非关键字限流。  **默认取值**：  false。
    * maxConcurrency  **参数解释**：  触发自治限流关键字限流时，单条限流规则限制的SQL并发数。  **约束限制**：  仅当is_keyword为true时，该参数生效。  **取值范围**：  0-10000000。  **默认取值**：  不涉及。
    * retainSqlRule  **参数解释**：  是否保留已有SQL限流规则。  使用关键字方式限流会开启SQL限流开关，如果当前SQL限流开关状态为关闭，SQL限流规则将被清理。  **约束限制**：  仅当is_keyword为true时，该参数生效。  **取值范围**：  - true：保留存量限流规则。 - false：不保留存量限流规则。  **默认取值**：  false。
    * killSessionSwitch  **参数解释**：  使用关键字自治限流，触发限流时是否kill满足规则的已有会话。  **约束限制**：  仅当is_keyword为true时，该参数生效。  **取值范围**：  - true：触发限流时kill满足规则的已有会话。 - false：触发限流时不kill满足规则的已有会话。  **默认取值**：  false。
    *
    * @var string[]
    */
    protected static $setters = [
            'cpuUsage' => 'setCpuUsage',
            'activeSessions' => 'setActiveSessions',
            'condition' => 'setCondition',
            'duration' => 'setDuration',
            'startTime' => 'setStartTime',
            'endTime' => 'setEndTime',
            'sessionAllow' => 'setSessionAllow',
            'user' => 'setUser',
            'db' => 'setDb',
            'clearTime' => 'setClearTime',
            'isKeyword' => 'setIsKeyword',
            'maxConcurrency' => 'setMaxConcurrency',
            'retainSqlRule' => 'setRetainSqlRule',
            'killSessionSwitch' => 'setKillSessionSwitch'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * cpuUsage  **参数解释**：  CPU使用率阈值。  **约束限制**：  condition参数为空时，cpu_usage与active_sessions参数只能填入一个。  **取值范围**：  70-100。  **默认取值**：  不涉及。
    * activeSessions  **参数解释**：  活跃会话数阈值。  **约束限制**：  condition参数为空时，cpu_usage与active_sessions参数只能填入一个。  **取值范围**：  1-5000。  **默认取值**：  不涉及。
    * condition  **参数解释**：  进行CPU、活跃会话的复合判断条件。  **约束限制**：  不涉及。  **取值范围**：  - or：cpu_usage和active_sessions条件满足任意一种，进行自治限流。 - and：cpu_usage和active_sessions条件均满足时，进行自治限流。 - 空：只使用cpu_usage和active_sessions中的一种条件进行限流检测。  **默认取值**：  空。
    * duration  **参数解释**：  触发限流的异常事件持续时长（分钟）。  **约束限制**：  不涉及。  **取值范围**：  2-60。  **默认取值**：  不涉及。
    * startTime  **参数解释**：  限流时间窗起始时间。  **约束限制**：  不涉及。  **取值范围**：  00:00-23:59。  **默认取值**：  不涉及。
    * endTime  **参数解释**：  限流时间窗结束时间。  **约束限制**：  不涉及。  **取值范围**：  00:00-23:59。  **默认取值**：  不涉及。
    * sessionAllow  **参数解释**：  限流期间，允许执行的SQL数量。  **约束限制**：  仅当is_keyword不为true时，该参数生效。  **取值范围**：  0-5000。  **默认取值**：  不涉及。
    * user  **参数解释**：  限流的用户列表。  **约束限制**：  仅当is_keyword不为true时，该参数生效。  **取值范围**：  不涉及。  **默认取值**：  不涉及。
    * db  **参数解释**：  限流的数据库库名列表。  **约束限制**：  仅当is_keyword不为true时，该参数生效。  **取值范围**：  不涉及。  **默认取值**：  不涉及。
    * clearTime  **参数解释**：  每次限流的最大时长（分钟）。  **约束限制**：  不涉及。  **取值范围**：  1-1440。  **默认取值**：  不涉及。
    * isKeyword  **参数解释**：  自治限流是否使用关键字限流。  **约束限制**：  该功能为白名单功能，如果需要使用，请提交工单申请。  **取值范围**：  - true：自治限流使用关键字限流。 - false：自治限流使用非关键字限流。  **默认取值**：  false。
    * maxConcurrency  **参数解释**：  触发自治限流关键字限流时，单条限流规则限制的SQL并发数。  **约束限制**：  仅当is_keyword为true时，该参数生效。  **取值范围**：  0-10000000。  **默认取值**：  不涉及。
    * retainSqlRule  **参数解释**：  是否保留已有SQL限流规则。  使用关键字方式限流会开启SQL限流开关，如果当前SQL限流开关状态为关闭，SQL限流规则将被清理。  **约束限制**：  仅当is_keyword为true时，该参数生效。  **取值范围**：  - true：保留存量限流规则。 - false：不保留存量限流规则。  **默认取值**：  false。
    * killSessionSwitch  **参数解释**：  使用关键字自治限流，触发限流时是否kill满足规则的已有会话。  **约束限制**：  仅当is_keyword为true时，该参数生效。  **取值范围**：  - true：触发限流时kill满足规则的已有会话。 - false：触发限流时不kill满足规则的已有会话。  **默认取值**：  false。
    *
    * @var string[]
    */
    protected static $getters = [
            'cpuUsage' => 'getCpuUsage',
            'activeSessions' => 'getActiveSessions',
            'condition' => 'getCondition',
            'duration' => 'getDuration',
            'startTime' => 'getStartTime',
            'endTime' => 'getEndTime',
            'sessionAllow' => 'getSessionAllow',
            'user' => 'getUser',
            'db' => 'getDb',
            'clearTime' => 'getClearTime',
            'isKeyword' => 'getIsKeyword',
            'maxConcurrency' => 'getMaxConcurrency',
            'retainSqlRule' => 'getRetainSqlRule',
            'killSessionSwitch' => 'getKillSessionSwitch'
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
        $this->container['cpuUsage'] = isset($data['cpuUsage']) ? $data['cpuUsage'] : null;
        $this->container['activeSessions'] = isset($data['activeSessions']) ? $data['activeSessions'] : null;
        $this->container['condition'] = isset($data['condition']) ? $data['condition'] : null;
        $this->container['duration'] = isset($data['duration']) ? $data['duration'] : null;
        $this->container['startTime'] = isset($data['startTime']) ? $data['startTime'] : null;
        $this->container['endTime'] = isset($data['endTime']) ? $data['endTime'] : null;
        $this->container['sessionAllow'] = isset($data['sessionAllow']) ? $data['sessionAllow'] : null;
        $this->container['user'] = isset($data['user']) ? $data['user'] : null;
        $this->container['db'] = isset($data['db']) ? $data['db'] : null;
        $this->container['clearTime'] = isset($data['clearTime']) ? $data['clearTime'] : null;
        $this->container['isKeyword'] = isset($data['isKeyword']) ? $data['isKeyword'] : null;
        $this->container['maxConcurrency'] = isset($data['maxConcurrency']) ? $data['maxConcurrency'] : null;
        $this->container['retainSqlRule'] = isset($data['retainSqlRule']) ? $data['retainSqlRule'] : null;
        $this->container['killSessionSwitch'] = isset($data['killSessionSwitch']) ? $data['killSessionSwitch'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
            if (!is_null($this->container['condition']) && (mb_strlen($this->container['condition']) > 255)) {
                $invalidProperties[] = "invalid value for 'condition', the character length must be smaller than or equal to 255.";
            }
            if (!is_null($this->container['condition']) && (mb_strlen($this->container['condition']) < 0)) {
                $invalidProperties[] = "invalid value for 'condition', the character length must be bigger than or equal to 0.";
            }
        if ($this->container['duration'] === null) {
            $invalidProperties[] = "'duration' can't be null";
        }
        if ($this->container['startTime'] === null) {
            $invalidProperties[] = "'startTime' can't be null";
        }
            if ((mb_strlen($this->container['startTime']) > 32)) {
                $invalidProperties[] = "invalid value for 'startTime', the character length must be smaller than or equal to 32.";
            }
            if ((mb_strlen($this->container['startTime']) < 0)) {
                $invalidProperties[] = "invalid value for 'startTime', the character length must be bigger than or equal to 0.";
            }
        if ($this->container['endTime'] === null) {
            $invalidProperties[] = "'endTime' can't be null";
        }
            if ((mb_strlen($this->container['endTime']) > 32)) {
                $invalidProperties[] = "invalid value for 'endTime', the character length must be smaller than or equal to 32.";
            }
            if ((mb_strlen($this->container['endTime']) < 0)) {
                $invalidProperties[] = "invalid value for 'endTime', the character length must be bigger than or equal to 0.";
            }
        if ($this->container['sessionAllow'] === null) {
            $invalidProperties[] = "'sessionAllow' can't be null";
        }
        if ($this->container['clearTime'] === null) {
            $invalidProperties[] = "'clearTime' can't be null";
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
    * Gets cpuUsage
    *  **参数解释**：  CPU使用率阈值。  **约束限制**：  condition参数为空时，cpu_usage与active_sessions参数只能填入一个。  **取值范围**：  70-100。  **默认取值**：  不涉及。
    *
    * @return int|null
    */
    public function getCpuUsage()
    {
        return $this->container['cpuUsage'];
    }

    /**
    * Sets cpuUsage
    *
    * @param int|null $cpuUsage **参数解释**：  CPU使用率阈值。  **约束限制**：  condition参数为空时，cpu_usage与active_sessions参数只能填入一个。  **取值范围**：  70-100。  **默认取值**：  不涉及。
    *
    * @return $this
    */
    public function setCpuUsage($cpuUsage)
    {
        $this->container['cpuUsage'] = $cpuUsage;
        return $this;
    }

    /**
    * Gets activeSessions
    *  **参数解释**：  活跃会话数阈值。  **约束限制**：  condition参数为空时，cpu_usage与active_sessions参数只能填入一个。  **取值范围**：  1-5000。  **默认取值**：  不涉及。
    *
    * @return int|null
    */
    public function getActiveSessions()
    {
        return $this->container['activeSessions'];
    }

    /**
    * Sets activeSessions
    *
    * @param int|null $activeSessions **参数解释**：  活跃会话数阈值。  **约束限制**：  condition参数为空时，cpu_usage与active_sessions参数只能填入一个。  **取值范围**：  1-5000。  **默认取值**：  不涉及。
    *
    * @return $this
    */
    public function setActiveSessions($activeSessions)
    {
        $this->container['activeSessions'] = $activeSessions;
        return $this;
    }

    /**
    * Gets condition
    *  **参数解释**：  进行CPU、活跃会话的复合判断条件。  **约束限制**：  不涉及。  **取值范围**：  - or：cpu_usage和active_sessions条件满足任意一种，进行自治限流。 - and：cpu_usage和active_sessions条件均满足时，进行自治限流。 - 空：只使用cpu_usage和active_sessions中的一种条件进行限流检测。  **默认取值**：  空。
    *
    * @return string|null
    */
    public function getCondition()
    {
        return $this->container['condition'];
    }

    /**
    * Sets condition
    *
    * @param string|null $condition **参数解释**：  进行CPU、活跃会话的复合判断条件。  **约束限制**：  不涉及。  **取值范围**：  - or：cpu_usage和active_sessions条件满足任意一种，进行自治限流。 - and：cpu_usage和active_sessions条件均满足时，进行自治限流。 - 空：只使用cpu_usage和active_sessions中的一种条件进行限流检测。  **默认取值**：  空。
    *
    * @return $this
    */
    public function setCondition($condition)
    {
        $this->container['condition'] = $condition;
        return $this;
    }

    /**
    * Gets duration
    *  **参数解释**：  触发限流的异常事件持续时长（分钟）。  **约束限制**：  不涉及。  **取值范围**：  2-60。  **默认取值**：  不涉及。
    *
    * @return int
    */
    public function getDuration()
    {
        return $this->container['duration'];
    }

    /**
    * Sets duration
    *
    * @param int $duration **参数解释**：  触发限流的异常事件持续时长（分钟）。  **约束限制**：  不涉及。  **取值范围**：  2-60。  **默认取值**：  不涉及。
    *
    * @return $this
    */
    public function setDuration($duration)
    {
        $this->container['duration'] = $duration;
        return $this;
    }

    /**
    * Gets startTime
    *  **参数解释**：  限流时间窗起始时间。  **约束限制**：  不涉及。  **取值范围**：  00:00-23:59。  **默认取值**：  不涉及。
    *
    * @return string
    */
    public function getStartTime()
    {
        return $this->container['startTime'];
    }

    /**
    * Sets startTime
    *
    * @param string $startTime **参数解释**：  限流时间窗起始时间。  **约束限制**：  不涉及。  **取值范围**：  00:00-23:59。  **默认取值**：  不涉及。
    *
    * @return $this
    */
    public function setStartTime($startTime)
    {
        $this->container['startTime'] = $startTime;
        return $this;
    }

    /**
    * Gets endTime
    *  **参数解释**：  限流时间窗结束时间。  **约束限制**：  不涉及。  **取值范围**：  00:00-23:59。  **默认取值**：  不涉及。
    *
    * @return string
    */
    public function getEndTime()
    {
        return $this->container['endTime'];
    }

    /**
    * Sets endTime
    *
    * @param string $endTime **参数解释**：  限流时间窗结束时间。  **约束限制**：  不涉及。  **取值范围**：  00:00-23:59。  **默认取值**：  不涉及。
    *
    * @return $this
    */
    public function setEndTime($endTime)
    {
        $this->container['endTime'] = $endTime;
        return $this;
    }

    /**
    * Gets sessionAllow
    *  **参数解释**：  限流期间，允许执行的SQL数量。  **约束限制**：  仅当is_keyword不为true时，该参数生效。  **取值范围**：  0-5000。  **默认取值**：  不涉及。
    *
    * @return int
    */
    public function getSessionAllow()
    {
        return $this->container['sessionAllow'];
    }

    /**
    * Sets sessionAllow
    *
    * @param int $sessionAllow **参数解释**：  限流期间，允许执行的SQL数量。  **约束限制**：  仅当is_keyword不为true时，该参数生效。  **取值范围**：  0-5000。  **默认取值**：  不涉及。
    *
    * @return $this
    */
    public function setSessionAllow($sessionAllow)
    {
        $this->container['sessionAllow'] = $sessionAllow;
        return $this;
    }

    /**
    * Gets user
    *  **参数解释**：  限流的用户列表。  **约束限制**：  仅当is_keyword不为true时，该参数生效。  **取值范围**：  不涉及。  **默认取值**：  不涉及。
    *
    * @return string[]|null
    */
    public function getUser()
    {
        return $this->container['user'];
    }

    /**
    * Sets user
    *
    * @param string[]|null $user **参数解释**：  限流的用户列表。  **约束限制**：  仅当is_keyword不为true时，该参数生效。  **取值范围**：  不涉及。  **默认取值**：  不涉及。
    *
    * @return $this
    */
    public function setUser($user)
    {
        $this->container['user'] = $user;
        return $this;
    }

    /**
    * Gets db
    *  **参数解释**：  限流的数据库库名列表。  **约束限制**：  仅当is_keyword不为true时，该参数生效。  **取值范围**：  不涉及。  **默认取值**：  不涉及。
    *
    * @return string[]|null
    */
    public function getDb()
    {
        return $this->container['db'];
    }

    /**
    * Sets db
    *
    * @param string[]|null $db **参数解释**：  限流的数据库库名列表。  **约束限制**：  仅当is_keyword不为true时，该参数生效。  **取值范围**：  不涉及。  **默认取值**：  不涉及。
    *
    * @return $this
    */
    public function setDb($db)
    {
        $this->container['db'] = $db;
        return $this;
    }

    /**
    * Gets clearTime
    *  **参数解释**：  每次限流的最大时长（分钟）。  **约束限制**：  不涉及。  **取值范围**：  1-1440。  **默认取值**：  不涉及。
    *
    * @return int
    */
    public function getClearTime()
    {
        return $this->container['clearTime'];
    }

    /**
    * Sets clearTime
    *
    * @param int $clearTime **参数解释**：  每次限流的最大时长（分钟）。  **约束限制**：  不涉及。  **取值范围**：  1-1440。  **默认取值**：  不涉及。
    *
    * @return $this
    */
    public function setClearTime($clearTime)
    {
        $this->container['clearTime'] = $clearTime;
        return $this;
    }

    /**
    * Gets isKeyword
    *  **参数解释**：  自治限流是否使用关键字限流。  **约束限制**：  该功能为白名单功能，如果需要使用，请提交工单申请。  **取值范围**：  - true：自治限流使用关键字限流。 - false：自治限流使用非关键字限流。  **默认取值**：  false。
    *
    * @return bool|null
    */
    public function getIsKeyword()
    {
        return $this->container['isKeyword'];
    }

    /**
    * Sets isKeyword
    *
    * @param bool|null $isKeyword **参数解释**：  自治限流是否使用关键字限流。  **约束限制**：  该功能为白名单功能，如果需要使用，请提交工单申请。  **取值范围**：  - true：自治限流使用关键字限流。 - false：自治限流使用非关键字限流。  **默认取值**：  false。
    *
    * @return $this
    */
    public function setIsKeyword($isKeyword)
    {
        $this->container['isKeyword'] = $isKeyword;
        return $this;
    }

    /**
    * Gets maxConcurrency
    *  **参数解释**：  触发自治限流关键字限流时，单条限流规则限制的SQL并发数。  **约束限制**：  仅当is_keyword为true时，该参数生效。  **取值范围**：  0-10000000。  **默认取值**：  不涉及。
    *
    * @return int|null
    */
    public function getMaxConcurrency()
    {
        return $this->container['maxConcurrency'];
    }

    /**
    * Sets maxConcurrency
    *
    * @param int|null $maxConcurrency **参数解释**：  触发自治限流关键字限流时，单条限流规则限制的SQL并发数。  **约束限制**：  仅当is_keyword为true时，该参数生效。  **取值范围**：  0-10000000。  **默认取值**：  不涉及。
    *
    * @return $this
    */
    public function setMaxConcurrency($maxConcurrency)
    {
        $this->container['maxConcurrency'] = $maxConcurrency;
        return $this;
    }

    /**
    * Gets retainSqlRule
    *  **参数解释**：  是否保留已有SQL限流规则。  使用关键字方式限流会开启SQL限流开关，如果当前SQL限流开关状态为关闭，SQL限流规则将被清理。  **约束限制**：  仅当is_keyword为true时，该参数生效。  **取值范围**：  - true：保留存量限流规则。 - false：不保留存量限流规则。  **默认取值**：  false。
    *
    * @return bool|null
    */
    public function getRetainSqlRule()
    {
        return $this->container['retainSqlRule'];
    }

    /**
    * Sets retainSqlRule
    *
    * @param bool|null $retainSqlRule **参数解释**：  是否保留已有SQL限流规则。  使用关键字方式限流会开启SQL限流开关，如果当前SQL限流开关状态为关闭，SQL限流规则将被清理。  **约束限制**：  仅当is_keyword为true时，该参数生效。  **取值范围**：  - true：保留存量限流规则。 - false：不保留存量限流规则。  **默认取值**：  false。
    *
    * @return $this
    */
    public function setRetainSqlRule($retainSqlRule)
    {
        $this->container['retainSqlRule'] = $retainSqlRule;
        return $this;
    }

    /**
    * Gets killSessionSwitch
    *  **参数解释**：  使用关键字自治限流，触发限流时是否kill满足规则的已有会话。  **约束限制**：  仅当is_keyword为true时，该参数生效。  **取值范围**：  - true：触发限流时kill满足规则的已有会话。 - false：触发限流时不kill满足规则的已有会话。  **默认取值**：  false。
    *
    * @return bool|null
    */
    public function getKillSessionSwitch()
    {
        return $this->container['killSessionSwitch'];
    }

    /**
    * Sets killSessionSwitch
    *
    * @param bool|null $killSessionSwitch **参数解释**：  使用关键字自治限流，触发限流时是否kill满足规则的已有会话。  **约束限制**：  仅当is_keyword为true时，该参数生效。  **取值范围**：  - true：触发限流时kill满足规则的已有会话。 - false：触发限流时不kill满足规则的已有会话。  **默认取值**：  false。
    *
    * @return $this
    */
    public function setKillSessionSwitch($killSessionSwitch)
    {
        $this->container['killSessionSwitch'] = $killSessionSwitch;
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

