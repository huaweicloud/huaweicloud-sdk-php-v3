<?php

namespace HuaweiCloud\SDK\Ces\V2\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class ListNotificationPolicyConfigResponse implements ModelInterface, ArrayAccess
{
    use SdkResponse;
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'ListNotificationPolicyConfigResponse';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * alarmActionEnabled  **参数解释**： 是否开启告警通知。 **取值范围**： - true：开启 - false：关闭
    * notificationPolicyIds  **参数解释**： 关联的通知策略ID列表。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'alarmActionEnabled' => 'bool',
            'notificationPolicyIds' => 'string[]'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * alarmActionEnabled  **参数解释**： 是否开启告警通知。 **取值范围**： - true：开启 - false：关闭
    * notificationPolicyIds  **参数解释**： 关联的通知策略ID列表。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'alarmActionEnabled' => null,
        'notificationPolicyIds' => null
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
    * alarmActionEnabled  **参数解释**： 是否开启告警通知。 **取值范围**： - true：开启 - false：关闭
    * notificationPolicyIds  **参数解释**： 关联的通知策略ID列表。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'alarmActionEnabled' => 'alarm_action_enabled',
            'notificationPolicyIds' => 'notification_policy_ids'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * alarmActionEnabled  **参数解释**： 是否开启告警通知。 **取值范围**： - true：开启 - false：关闭
    * notificationPolicyIds  **参数解释**： 关联的通知策略ID列表。
    *
    * @var string[]
    */
    protected static $setters = [
            'alarmActionEnabled' => 'setAlarmActionEnabled',
            'notificationPolicyIds' => 'setNotificationPolicyIds'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * alarmActionEnabled  **参数解释**： 是否开启告警通知。 **取值范围**： - true：开启 - false：关闭
    * notificationPolicyIds  **参数解释**： 关联的通知策略ID列表。
    *
    * @var string[]
    */
    protected static $getters = [
            'alarmActionEnabled' => 'getAlarmActionEnabled',
            'notificationPolicyIds' => 'getNotificationPolicyIds'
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
        $this->container['alarmActionEnabled'] = isset($data['alarmActionEnabled']) ? $data['alarmActionEnabled'] : null;
        $this->container['notificationPolicyIds'] = isset($data['notificationPolicyIds']) ? $data['notificationPolicyIds'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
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
    * Gets alarmActionEnabled
    *  **参数解释**： 是否开启告警通知。 **取值范围**： - true：开启 - false：关闭
    *
    * @return bool|null
    */
    public function getAlarmActionEnabled()
    {
        return $this->container['alarmActionEnabled'];
    }

    /**
    * Sets alarmActionEnabled
    *
    * @param bool|null $alarmActionEnabled **参数解释**： 是否开启告警通知。 **取值范围**： - true：开启 - false：关闭
    *
    * @return $this
    */
    public function setAlarmActionEnabled($alarmActionEnabled)
    {
        $this->container['alarmActionEnabled'] = $alarmActionEnabled;
        return $this;
    }

    /**
    * Gets notificationPolicyIds
    *  **参数解释**： 关联的通知策略ID列表。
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
    * @param string[]|null $notificationPolicyIds **参数解释**： 关联的通知策略ID列表。
    *
    * @return $this
    */
    public function setNotificationPolicyIds($notificationPolicyIds)
    {
        $this->container['notificationPolicyIds'] = $notificationPolicyIds;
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

