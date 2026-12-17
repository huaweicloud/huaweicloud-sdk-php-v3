<?php

namespace HuaweiCloud\SDK\Ces\V2\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class NotificationConfig implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'NotificationConfig';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * notificationActionTypes  **参数解释**： 通知支持的动作类型配置（alarm：触发，ok：恢复）。 **约束限制**： 列表元素取值只能是alarm和ok。 **取值范围**： 列表长度为1到2。 **默认取值**： 不涉及。
    * validateStartTime  **参数解释**： 通知生效开始时间。 **约束限制**： 必须为时间值格式（00:00-23:59）。 **取值范围**： 时间范围为00:00到23:59。 **默认取值**： 不涉及。
    * validateEndTime  **参数解释**： 通知生效截止时间。 **约束限制**： 必须为时间值格式（00:00-23:59）。 **取值范围**： 时间范围为00:00到23:59。 **默认取值**： 不涉及。
    * effectiveTimezone  **参数解释**： 生效时间时区定义。 **约束限制**： 必须为时区格式。 **取值范围**： 不涉及。 **默认取值**： 不涉及。
    * notificationActions  **参数解释**： 通知终端列表。 **约束限制**： 不涉及。 **取值范围**： 列表对象数量为1到20。 **默认取值**： 不涉及。
    * notificationTemplateInfo  notificationTemplateInfo
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'notificationActionTypes' => 'string[]',
            'validateStartTime' => 'string',
            'validateEndTime' => 'string',
            'effectiveTimezone' => 'string',
            'notificationActions' => '\HuaweiCloud\SDK\Ces\V2\Model\NotificationAction[]',
            'notificationTemplateInfo' => '\HuaweiCloud\SDK\Ces\V2\Model\NotificationTemplateInfo'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * notificationActionTypes  **参数解释**： 通知支持的动作类型配置（alarm：触发，ok：恢复）。 **约束限制**： 列表元素取值只能是alarm和ok。 **取值范围**： 列表长度为1到2。 **默认取值**： 不涉及。
    * validateStartTime  **参数解释**： 通知生效开始时间。 **约束限制**： 必须为时间值格式（00:00-23:59）。 **取值范围**： 时间范围为00:00到23:59。 **默认取值**： 不涉及。
    * validateEndTime  **参数解释**： 通知生效截止时间。 **约束限制**： 必须为时间值格式（00:00-23:59）。 **取值范围**： 时间范围为00:00到23:59。 **默认取值**： 不涉及。
    * effectiveTimezone  **参数解释**： 生效时间时区定义。 **约束限制**： 必须为时区格式。 **取值范围**： 不涉及。 **默认取值**： 不涉及。
    * notificationActions  **参数解释**： 通知终端列表。 **约束限制**： 不涉及。 **取值范围**： 列表对象数量为1到20。 **默认取值**： 不涉及。
    * notificationTemplateInfo  notificationTemplateInfo
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'notificationActionTypes' => null,
        'validateStartTime' => null,
        'validateEndTime' => null,
        'effectiveTimezone' => null,
        'notificationActions' => null,
        'notificationTemplateInfo' => null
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
    * notificationActionTypes  **参数解释**： 通知支持的动作类型配置（alarm：触发，ok：恢复）。 **约束限制**： 列表元素取值只能是alarm和ok。 **取值范围**： 列表长度为1到2。 **默认取值**： 不涉及。
    * validateStartTime  **参数解释**： 通知生效开始时间。 **约束限制**： 必须为时间值格式（00:00-23:59）。 **取值范围**： 时间范围为00:00到23:59。 **默认取值**： 不涉及。
    * validateEndTime  **参数解释**： 通知生效截止时间。 **约束限制**： 必须为时间值格式（00:00-23:59）。 **取值范围**： 时间范围为00:00到23:59。 **默认取值**： 不涉及。
    * effectiveTimezone  **参数解释**： 生效时间时区定义。 **约束限制**： 必须为时区格式。 **取值范围**： 不涉及。 **默认取值**： 不涉及。
    * notificationActions  **参数解释**： 通知终端列表。 **约束限制**： 不涉及。 **取值范围**： 列表对象数量为1到20。 **默认取值**： 不涉及。
    * notificationTemplateInfo  notificationTemplateInfo
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'notificationActionTypes' => 'notification_action_types',
            'validateStartTime' => 'validate_start_time',
            'validateEndTime' => 'validate_end_time',
            'effectiveTimezone' => 'effective_timezone',
            'notificationActions' => 'notification_actions',
            'notificationTemplateInfo' => 'notification_template_info'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * notificationActionTypes  **参数解释**： 通知支持的动作类型配置（alarm：触发，ok：恢复）。 **约束限制**： 列表元素取值只能是alarm和ok。 **取值范围**： 列表长度为1到2。 **默认取值**： 不涉及。
    * validateStartTime  **参数解释**： 通知生效开始时间。 **约束限制**： 必须为时间值格式（00:00-23:59）。 **取值范围**： 时间范围为00:00到23:59。 **默认取值**： 不涉及。
    * validateEndTime  **参数解释**： 通知生效截止时间。 **约束限制**： 必须为时间值格式（00:00-23:59）。 **取值范围**： 时间范围为00:00到23:59。 **默认取值**： 不涉及。
    * effectiveTimezone  **参数解释**： 生效时间时区定义。 **约束限制**： 必须为时区格式。 **取值范围**： 不涉及。 **默认取值**： 不涉及。
    * notificationActions  **参数解释**： 通知终端列表。 **约束限制**： 不涉及。 **取值范围**： 列表对象数量为1到20。 **默认取值**： 不涉及。
    * notificationTemplateInfo  notificationTemplateInfo
    *
    * @var string[]
    */
    protected static $setters = [
            'notificationActionTypes' => 'setNotificationActionTypes',
            'validateStartTime' => 'setValidateStartTime',
            'validateEndTime' => 'setValidateEndTime',
            'effectiveTimezone' => 'setEffectiveTimezone',
            'notificationActions' => 'setNotificationActions',
            'notificationTemplateInfo' => 'setNotificationTemplateInfo'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * notificationActionTypes  **参数解释**： 通知支持的动作类型配置（alarm：触发，ok：恢复）。 **约束限制**： 列表元素取值只能是alarm和ok。 **取值范围**： 列表长度为1到2。 **默认取值**： 不涉及。
    * validateStartTime  **参数解释**： 通知生效开始时间。 **约束限制**： 必须为时间值格式（00:00-23:59）。 **取值范围**： 时间范围为00:00到23:59。 **默认取值**： 不涉及。
    * validateEndTime  **参数解释**： 通知生效截止时间。 **约束限制**： 必须为时间值格式（00:00-23:59）。 **取值范围**： 时间范围为00:00到23:59。 **默认取值**： 不涉及。
    * effectiveTimezone  **参数解释**： 生效时间时区定义。 **约束限制**： 必须为时区格式。 **取值范围**： 不涉及。 **默认取值**： 不涉及。
    * notificationActions  **参数解释**： 通知终端列表。 **约束限制**： 不涉及。 **取值范围**： 列表对象数量为1到20。 **默认取值**： 不涉及。
    * notificationTemplateInfo  notificationTemplateInfo
    *
    * @var string[]
    */
    protected static $getters = [
            'notificationActionTypes' => 'getNotificationActionTypes',
            'validateStartTime' => 'getValidateStartTime',
            'validateEndTime' => 'getValidateEndTime',
            'effectiveTimezone' => 'getEffectiveTimezone',
            'notificationActions' => 'getNotificationActions',
            'notificationTemplateInfo' => 'getNotificationTemplateInfo'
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
    const NOTIFICATION_ACTION_TYPES_ALARM = 'alarm';
    const NOTIFICATION_ACTION_TYPES_OK = 'ok';
    

    /**
    * Gets allowable values of the enum
    *
    * @return string[]
    */
    public function getNotificationActionTypesAllowableValues()
    {
        return [
            self::NOTIFICATION_ACTION_TYPES_ALARM,
            self::NOTIFICATION_ACTION_TYPES_OK,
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
        $this->container['notificationActionTypes'] = isset($data['notificationActionTypes']) ? $data['notificationActionTypes'] : null;
        $this->container['validateStartTime'] = isset($data['validateStartTime']) ? $data['validateStartTime'] : null;
        $this->container['validateEndTime'] = isset($data['validateEndTime']) ? $data['validateEndTime'] : null;
        $this->container['effectiveTimezone'] = isset($data['effectiveTimezone']) ? $data['effectiveTimezone'] : null;
        $this->container['notificationActions'] = isset($data['notificationActions']) ? $data['notificationActions'] : null;
        $this->container['notificationTemplateInfo'] = isset($data['notificationTemplateInfo']) ? $data['notificationTemplateInfo'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
            if (!is_null($this->container['validateStartTime']) && !preg_match("/^(0[0-9]|1[0-9]|2[0-3]):[0-5][0-9]$/", $this->container['validateStartTime'])) {
                $invalidProperties[] = "invalid value for 'validateStartTime', must be conform to the pattern /^(0[0-9]|1[0-9]|2[0-3]):[0-5][0-9]$/.";
            }
            if (!is_null($this->container['validateEndTime']) && !preg_match("/^(0[0-9]|1[0-9]|2[0-3]):[0-5][0-9]$/", $this->container['validateEndTime'])) {
                $invalidProperties[] = "invalid value for 'validateEndTime', must be conform to the pattern /^(0[0-9]|1[0-9]|2[0-3]):[0-5][0-9]$/.";
            }
            if (!is_null($this->container['effectiveTimezone']) && (mb_strlen($this->container['effectiveTimezone']) > 16)) {
                $invalidProperties[] = "invalid value for 'effectiveTimezone', the character length must be smaller than or equal to 16.";
            }
            if (!is_null($this->container['effectiveTimezone']) && (mb_strlen($this->container['effectiveTimezone']) < 1)) {
                $invalidProperties[] = "invalid value for 'effectiveTimezone', the character length must be bigger than or equal to 1.";
            }
            if (!is_null($this->container['effectiveTimezone']) && !preg_match("/^(GMT[+-](0|0[1-9]|1[0-2]):00)$/", $this->container['effectiveTimezone'])) {
                $invalidProperties[] = "invalid value for 'effectiveTimezone', must be conform to the pattern /^(GMT[+-](0|0[1-9]|1[0-2]):00)$/.";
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
    * Gets notificationActionTypes
    *  **参数解释**： 通知支持的动作类型配置（alarm：触发，ok：恢复）。 **约束限制**： 列表元素取值只能是alarm和ok。 **取值范围**： 列表长度为1到2。 **默认取值**： 不涉及。
    *
    * @return string[]|null
    */
    public function getNotificationActionTypes()
    {
        return $this->container['notificationActionTypes'];
    }

    /**
    * Sets notificationActionTypes
    *
    * @param string[]|null $notificationActionTypes **参数解释**： 通知支持的动作类型配置（alarm：触发，ok：恢复）。 **约束限制**： 列表元素取值只能是alarm和ok。 **取值范围**： 列表长度为1到2。 **默认取值**： 不涉及。
    *
    * @return $this
    */
    public function setNotificationActionTypes($notificationActionTypes)
    {
        $this->container['notificationActionTypes'] = $notificationActionTypes;
        return $this;
    }

    /**
    * Gets validateStartTime
    *  **参数解释**： 通知生效开始时间。 **约束限制**： 必须为时间值格式（00:00-23:59）。 **取值范围**： 时间范围为00:00到23:59。 **默认取值**： 不涉及。
    *
    * @return string|null
    */
    public function getValidateStartTime()
    {
        return $this->container['validateStartTime'];
    }

    /**
    * Sets validateStartTime
    *
    * @param string|null $validateStartTime **参数解释**： 通知生效开始时间。 **约束限制**： 必须为时间值格式（00:00-23:59）。 **取值范围**： 时间范围为00:00到23:59。 **默认取值**： 不涉及。
    *
    * @return $this
    */
    public function setValidateStartTime($validateStartTime)
    {
        $this->container['validateStartTime'] = $validateStartTime;
        return $this;
    }

    /**
    * Gets validateEndTime
    *  **参数解释**： 通知生效截止时间。 **约束限制**： 必须为时间值格式（00:00-23:59）。 **取值范围**： 时间范围为00:00到23:59。 **默认取值**： 不涉及。
    *
    * @return string|null
    */
    public function getValidateEndTime()
    {
        return $this->container['validateEndTime'];
    }

    /**
    * Sets validateEndTime
    *
    * @param string|null $validateEndTime **参数解释**： 通知生效截止时间。 **约束限制**： 必须为时间值格式（00:00-23:59）。 **取值范围**： 时间范围为00:00到23:59。 **默认取值**： 不涉及。
    *
    * @return $this
    */
    public function setValidateEndTime($validateEndTime)
    {
        $this->container['validateEndTime'] = $validateEndTime;
        return $this;
    }

    /**
    * Gets effectiveTimezone
    *  **参数解释**： 生效时间时区定义。 **约束限制**： 必须为时区格式。 **取值范围**： 不涉及。 **默认取值**： 不涉及。
    *
    * @return string|null
    */
    public function getEffectiveTimezone()
    {
        return $this->container['effectiveTimezone'];
    }

    /**
    * Sets effectiveTimezone
    *
    * @param string|null $effectiveTimezone **参数解释**： 生效时间时区定义。 **约束限制**： 必须为时区格式。 **取值范围**： 不涉及。 **默认取值**： 不涉及。
    *
    * @return $this
    */
    public function setEffectiveTimezone($effectiveTimezone)
    {
        $this->container['effectiveTimezone'] = $effectiveTimezone;
        return $this;
    }

    /**
    * Gets notificationActions
    *  **参数解释**： 通知终端列表。 **约束限制**： 不涉及。 **取值范围**： 列表对象数量为1到20。 **默认取值**： 不涉及。
    *
    * @return \HuaweiCloud\SDK\Ces\V2\Model\NotificationAction[]|null
    */
    public function getNotificationActions()
    {
        return $this->container['notificationActions'];
    }

    /**
    * Sets notificationActions
    *
    * @param \HuaweiCloud\SDK\Ces\V2\Model\NotificationAction[]|null $notificationActions **参数解释**： 通知终端列表。 **约束限制**： 不涉及。 **取值范围**： 列表对象数量为1到20。 **默认取值**： 不涉及。
    *
    * @return $this
    */
    public function setNotificationActions($notificationActions)
    {
        $this->container['notificationActions'] = $notificationActions;
        return $this;
    }

    /**
    * Gets notificationTemplateInfo
    *  notificationTemplateInfo
    *
    * @return \HuaweiCloud\SDK\Ces\V2\Model\NotificationTemplateInfo|null
    */
    public function getNotificationTemplateInfo()
    {
        return $this->container['notificationTemplateInfo'];
    }

    /**
    * Sets notificationTemplateInfo
    *
    * @param \HuaweiCloud\SDK\Ces\V2\Model\NotificationTemplateInfo|null $notificationTemplateInfo notificationTemplateInfo
    *
    * @return $this
    */
    public function setNotificationTemplateInfo($notificationTemplateInfo)
    {
        $this->container['notificationTemplateInfo'] = $notificationTemplateInfo;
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

