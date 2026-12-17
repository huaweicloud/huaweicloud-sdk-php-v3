<?php

namespace HuaweiCloud\SDK\Ces\V2\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class NotificationDetail implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'NotificationDetail';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * notificationEnabled  **参数解释**： 告警通知开关。 **约束限制**： 不涉及。 **取值范围**： - true：启用 - false：不启用 **默认取值**： 不涉及。
    * notificationManner  **参数解释**： 通知方式。 **约束限制**： 不涉及。 **取值范围**： - NOTIFICATION_POLICY：通知策略 - NOTIFICATION_GROUP：联系组 - TOPIC_SUBSCRIPTION：主题订阅 **默认取值**： 不涉及。
    * notificationPolicyIds  **参数解释**： 通知策略ID列表。 **约束限制**： 当通知方式为通知策略时（NOTIFICATION_POLICY），该字段不能为空。 **取值范围**： 列表长度为0到20。 **默认取值**： 不涉及。
    * notificationGroupConfig  notificationGroupConfig
    * topicSubscriptionConfig  topicSubscriptionConfig
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'notificationEnabled' => 'bool',
            'notificationManner' => 'string',
            'notificationPolicyIds' => 'string[]',
            'notificationGroupConfig' => '\HuaweiCloud\SDK\Ces\V2\Model\NotificationConfig',
            'topicSubscriptionConfig' => '\HuaweiCloud\SDK\Ces\V2\Model\NotificationConfig'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * notificationEnabled  **参数解释**： 告警通知开关。 **约束限制**： 不涉及。 **取值范围**： - true：启用 - false：不启用 **默认取值**： 不涉及。
    * notificationManner  **参数解释**： 通知方式。 **约束限制**： 不涉及。 **取值范围**： - NOTIFICATION_POLICY：通知策略 - NOTIFICATION_GROUP：联系组 - TOPIC_SUBSCRIPTION：主题订阅 **默认取值**： 不涉及。
    * notificationPolicyIds  **参数解释**： 通知策略ID列表。 **约束限制**： 当通知方式为通知策略时（NOTIFICATION_POLICY），该字段不能为空。 **取值范围**： 列表长度为0到20。 **默认取值**： 不涉及。
    * notificationGroupConfig  notificationGroupConfig
    * topicSubscriptionConfig  topicSubscriptionConfig
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'notificationEnabled' => null,
        'notificationManner' => null,
        'notificationPolicyIds' => null,
        'notificationGroupConfig' => null,
        'topicSubscriptionConfig' => null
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
    * notificationEnabled  **参数解释**： 告警通知开关。 **约束限制**： 不涉及。 **取值范围**： - true：启用 - false：不启用 **默认取值**： 不涉及。
    * notificationManner  **参数解释**： 通知方式。 **约束限制**： 不涉及。 **取值范围**： - NOTIFICATION_POLICY：通知策略 - NOTIFICATION_GROUP：联系组 - TOPIC_SUBSCRIPTION：主题订阅 **默认取值**： 不涉及。
    * notificationPolicyIds  **参数解释**： 通知策略ID列表。 **约束限制**： 当通知方式为通知策略时（NOTIFICATION_POLICY），该字段不能为空。 **取值范围**： 列表长度为0到20。 **默认取值**： 不涉及。
    * notificationGroupConfig  notificationGroupConfig
    * topicSubscriptionConfig  topicSubscriptionConfig
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'notificationEnabled' => 'notification_enabled',
            'notificationManner' => 'notification_manner',
            'notificationPolicyIds' => 'notification_policy_ids',
            'notificationGroupConfig' => 'notification_group_config',
            'topicSubscriptionConfig' => 'topic_subscription_config'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * notificationEnabled  **参数解释**： 告警通知开关。 **约束限制**： 不涉及。 **取值范围**： - true：启用 - false：不启用 **默认取值**： 不涉及。
    * notificationManner  **参数解释**： 通知方式。 **约束限制**： 不涉及。 **取值范围**： - NOTIFICATION_POLICY：通知策略 - NOTIFICATION_GROUP：联系组 - TOPIC_SUBSCRIPTION：主题订阅 **默认取值**： 不涉及。
    * notificationPolicyIds  **参数解释**： 通知策略ID列表。 **约束限制**： 当通知方式为通知策略时（NOTIFICATION_POLICY），该字段不能为空。 **取值范围**： 列表长度为0到20。 **默认取值**： 不涉及。
    * notificationGroupConfig  notificationGroupConfig
    * topicSubscriptionConfig  topicSubscriptionConfig
    *
    * @var string[]
    */
    protected static $setters = [
            'notificationEnabled' => 'setNotificationEnabled',
            'notificationManner' => 'setNotificationManner',
            'notificationPolicyIds' => 'setNotificationPolicyIds',
            'notificationGroupConfig' => 'setNotificationGroupConfig',
            'topicSubscriptionConfig' => 'setTopicSubscriptionConfig'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * notificationEnabled  **参数解释**： 告警通知开关。 **约束限制**： 不涉及。 **取值范围**： - true：启用 - false：不启用 **默认取值**： 不涉及。
    * notificationManner  **参数解释**： 通知方式。 **约束限制**： 不涉及。 **取值范围**： - NOTIFICATION_POLICY：通知策略 - NOTIFICATION_GROUP：联系组 - TOPIC_SUBSCRIPTION：主题订阅 **默认取值**： 不涉及。
    * notificationPolicyIds  **参数解释**： 通知策略ID列表。 **约束限制**： 当通知方式为通知策略时（NOTIFICATION_POLICY），该字段不能为空。 **取值范围**： 列表长度为0到20。 **默认取值**： 不涉及。
    * notificationGroupConfig  notificationGroupConfig
    * topicSubscriptionConfig  topicSubscriptionConfig
    *
    * @var string[]
    */
    protected static $getters = [
            'notificationEnabled' => 'getNotificationEnabled',
            'notificationManner' => 'getNotificationManner',
            'notificationPolicyIds' => 'getNotificationPolicyIds',
            'notificationGroupConfig' => 'getNotificationGroupConfig',
            'topicSubscriptionConfig' => 'getTopicSubscriptionConfig'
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
    const NOTIFICATION_MANNER_NOTIFICATION_POLICY = 'NOTIFICATION_POLICY';
    const NOTIFICATION_MANNER_NOTIFICATION_GROUP = 'NOTIFICATION_GROUP';
    const NOTIFICATION_MANNER_TOPIC_SUBSCRIPTION = 'TOPIC_SUBSCRIPTION';
    

    /**
    * Gets allowable values of the enum
    *
    * @return string[]
    */
    public function getNotificationMannerAllowableValues()
    {
        return [
            self::NOTIFICATION_MANNER_NOTIFICATION_POLICY,
            self::NOTIFICATION_MANNER_NOTIFICATION_GROUP,
            self::NOTIFICATION_MANNER_TOPIC_SUBSCRIPTION,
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
        $this->container['notificationEnabled'] = isset($data['notificationEnabled']) ? $data['notificationEnabled'] : null;
        $this->container['notificationManner'] = isset($data['notificationManner']) ? $data['notificationManner'] : null;
        $this->container['notificationPolicyIds'] = isset($data['notificationPolicyIds']) ? $data['notificationPolicyIds'] : null;
        $this->container['notificationGroupConfig'] = isset($data['notificationGroupConfig']) ? $data['notificationGroupConfig'] : null;
        $this->container['topicSubscriptionConfig'] = isset($data['topicSubscriptionConfig']) ? $data['topicSubscriptionConfig'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['notificationEnabled'] === null) {
            $invalidProperties[] = "'notificationEnabled' can't be null";
        }
            $allowedValues = $this->getNotificationMannerAllowableValues();
                if (!is_null($this->container['notificationManner']) && !in_array($this->container['notificationManner'], $allowedValues, true)) {
                $invalidProperties[] = sprintf(
                "invalid value for 'notificationManner', must be one of '%s'",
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
    * Gets notificationEnabled
    *  **参数解释**： 告警通知开关。 **约束限制**： 不涉及。 **取值范围**： - true：启用 - false：不启用 **默认取值**： 不涉及。
    *
    * @return bool
    */
    public function getNotificationEnabled()
    {
        return $this->container['notificationEnabled'];
    }

    /**
    * Sets notificationEnabled
    *
    * @param bool $notificationEnabled **参数解释**： 告警通知开关。 **约束限制**： 不涉及。 **取值范围**： - true：启用 - false：不启用 **默认取值**： 不涉及。
    *
    * @return $this
    */
    public function setNotificationEnabled($notificationEnabled)
    {
        $this->container['notificationEnabled'] = $notificationEnabled;
        return $this;
    }

    /**
    * Gets notificationManner
    *  **参数解释**： 通知方式。 **约束限制**： 不涉及。 **取值范围**： - NOTIFICATION_POLICY：通知策略 - NOTIFICATION_GROUP：联系组 - TOPIC_SUBSCRIPTION：主题订阅 **默认取值**： 不涉及。
    *
    * @return string|null
    */
    public function getNotificationManner()
    {
        return $this->container['notificationManner'];
    }

    /**
    * Sets notificationManner
    *
    * @param string|null $notificationManner **参数解释**： 通知方式。 **约束限制**： 不涉及。 **取值范围**： - NOTIFICATION_POLICY：通知策略 - NOTIFICATION_GROUP：联系组 - TOPIC_SUBSCRIPTION：主题订阅 **默认取值**： 不涉及。
    *
    * @return $this
    */
    public function setNotificationManner($notificationManner)
    {
        $this->container['notificationManner'] = $notificationManner;
        return $this;
    }

    /**
    * Gets notificationPolicyIds
    *  **参数解释**： 通知策略ID列表。 **约束限制**： 当通知方式为通知策略时（NOTIFICATION_POLICY），该字段不能为空。 **取值范围**： 列表长度为0到20。 **默认取值**： 不涉及。
    *
    * @return string[]|null
    */
    public function getNotificationPolicyIds()
    {
        return $this->container['notificationPolicyIds'];
    }

    /**
    * Sets notificationPolicyIds
    *
    * @param string[]|null $notificationPolicyIds **参数解释**： 通知策略ID列表。 **约束限制**： 当通知方式为通知策略时（NOTIFICATION_POLICY），该字段不能为空。 **取值范围**： 列表长度为0到20。 **默认取值**： 不涉及。
    *
    * @return $this
    */
    public function setNotificationPolicyIds($notificationPolicyIds)
    {
        $this->container['notificationPolicyIds'] = $notificationPolicyIds;
        return $this;
    }

    /**
    * Gets notificationGroupConfig
    *  notificationGroupConfig
    *
    * @return \HuaweiCloud\SDK\Ces\V2\Model\NotificationConfig|null
    */
    public function getNotificationGroupConfig()
    {
        return $this->container['notificationGroupConfig'];
    }

    /**
    * Sets notificationGroupConfig
    *
    * @param \HuaweiCloud\SDK\Ces\V2\Model\NotificationConfig|null $notificationGroupConfig notificationGroupConfig
    *
    * @return $this
    */
    public function setNotificationGroupConfig($notificationGroupConfig)
    {
        $this->container['notificationGroupConfig'] = $notificationGroupConfig;
        return $this;
    }

    /**
    * Gets topicSubscriptionConfig
    *  topicSubscriptionConfig
    *
    * @return \HuaweiCloud\SDK\Ces\V2\Model\NotificationConfig|null
    */
    public function getTopicSubscriptionConfig()
    {
        return $this->container['topicSubscriptionConfig'];
    }

    /**
    * Sets topicSubscriptionConfig
    *
    * @param \HuaweiCloud\SDK\Ces\V2\Model\NotificationConfig|null $topicSubscriptionConfig topicSubscriptionConfig
    *
    * @return $this
    */
    public function setTopicSubscriptionConfig($topicSubscriptionConfig)
    {
        $this->container['topicSubscriptionConfig'] = $topicSubscriptionConfig;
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

