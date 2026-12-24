<?php

namespace HuaweiCloud\SDK\Ecs\V2\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class Event implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'Event';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * type  事件类型
    * state  事件状态
    * notBefore  事件计划执行开始时间
    * notAfter  事件计划执行完成时间
    * notBeforeDeadline  事件计划执行开始时间deadline
    * description  事件描述
    * executeOptions  executeOptions
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'type' => 'string',
            'state' => 'string',
            'notBefore' => 'string',
            'notAfter' => 'string',
            'notBeforeDeadline' => 'string',
            'description' => 'string',
            'executeOptions' => '\HuaweiCloud\SDK\Ecs\V2\Model\EventExecuteOptions'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * type  事件类型
    * state  事件状态
    * notBefore  事件计划执行开始时间
    * notAfter  事件计划执行完成时间
    * notBeforeDeadline  事件计划执行开始时间deadline
    * description  事件描述
    * executeOptions  executeOptions
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'type' => null,
        'state' => null,
        'notBefore' => null,
        'notAfter' => null,
        'notBeforeDeadline' => null,
        'description' => null,
        'executeOptions' => null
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
    * type  事件类型
    * state  事件状态
    * notBefore  事件计划执行开始时间
    * notAfter  事件计划执行完成时间
    * notBeforeDeadline  事件计划执行开始时间deadline
    * description  事件描述
    * executeOptions  executeOptions
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'type' => 'type',
            'state' => 'state',
            'notBefore' => 'not_before',
            'notAfter' => 'not_after',
            'notBeforeDeadline' => 'not_before_deadline',
            'description' => 'description',
            'executeOptions' => 'execute_options'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * type  事件类型
    * state  事件状态
    * notBefore  事件计划执行开始时间
    * notAfter  事件计划执行完成时间
    * notBeforeDeadline  事件计划执行开始时间deadline
    * description  事件描述
    * executeOptions  executeOptions
    *
    * @var string[]
    */
    protected static $setters = [
            'type' => 'setType',
            'state' => 'setState',
            'notBefore' => 'setNotBefore',
            'notAfter' => 'setNotAfter',
            'notBeforeDeadline' => 'setNotBeforeDeadline',
            'description' => 'setDescription',
            'executeOptions' => 'setExecuteOptions'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * type  事件类型
    * state  事件状态
    * notBefore  事件计划执行开始时间
    * notAfter  事件计划执行完成时间
    * notBeforeDeadline  事件计划执行开始时间deadline
    * description  事件描述
    * executeOptions  executeOptions
    *
    * @var string[]
    */
    protected static $getters = [
            'type' => 'getType',
            'state' => 'getState',
            'notBefore' => 'getNotBefore',
            'notAfter' => 'getNotAfter',
            'notBeforeDeadline' => 'getNotBeforeDeadline',
            'description' => 'getDescription',
            'executeOptions' => 'getExecuteOptions'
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
    const TYPE_INSTANCE_REBOOT = 'instance-reboot';
    const TYPE_INSTANCE_STOP = 'instance-stop';
    const TYPE_INSTANCE_MIGRATE = 'instance-migrate';
    const TYPE_INSTANCE_REDEPLOY = 'instance-redeploy';
    const TYPE_INSTANCE_RESIZE = 'instance-resize';
    const TYPE_LOCALDISK_RECOVERY = 'localdisk-recovery';
    const TYPE_SYSTEM_MAINTENANCE = 'system-maintenance';
    const TYPE_INSTANCE_LIVEMIGRATE = 'instance-livemigrate';
    const TYPE_INSTANCE_EVACUATE = 'instance-evacuate';
    const TYPE_SYSTEM_REBOOT = 'system-reboot';
    const STATE_INQUIRING = 'inquiring';
    const STATE_SCHEDULED = 'scheduled';
    const STATE_EXECUTING = 'executing';
    const STATE_COMPLETED = 'completed';
    const STATE_FAILED = 'failed';
    const STATE_CANCELED = 'canceled';
    

    /**
    * Gets allowable values of the enum
    *
    * @return string[]
    */
    public function getTypeAllowableValues()
    {
        return [
            self::TYPE_INSTANCE_REBOOT,
            self::TYPE_INSTANCE_STOP,
            self::TYPE_INSTANCE_MIGRATE,
            self::TYPE_INSTANCE_REDEPLOY,
            self::TYPE_INSTANCE_RESIZE,
            self::TYPE_LOCALDISK_RECOVERY,
            self::TYPE_SYSTEM_MAINTENANCE,
            self::TYPE_INSTANCE_LIVEMIGRATE,
            self::TYPE_INSTANCE_EVACUATE,
            self::TYPE_SYSTEM_REBOOT,
        ];
    }

    /**
    * Gets allowable values of the enum
    *
    * @return string[]
    */
    public function getStateAllowableValues()
    {
        return [
            self::STATE_INQUIRING,
            self::STATE_SCHEDULED,
            self::STATE_EXECUTING,
            self::STATE_COMPLETED,
            self::STATE_FAILED,
            self::STATE_CANCELED,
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
        $this->container['type'] = isset($data['type']) ? $data['type'] : null;
        $this->container['state'] = isset($data['state']) ? $data['state'] : null;
        $this->container['notBefore'] = isset($data['notBefore']) ? $data['notBefore'] : null;
        $this->container['notAfter'] = isset($data['notAfter']) ? $data['notAfter'] : null;
        $this->container['notBeforeDeadline'] = isset($data['notBeforeDeadline']) ? $data['notBeforeDeadline'] : null;
        $this->container['description'] = isset($data['description']) ? $data['description'] : null;
        $this->container['executeOptions'] = isset($data['executeOptions']) ? $data['executeOptions'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['type'] === null) {
            $invalidProperties[] = "'type' can't be null";
        }
            $allowedValues = $this->getTypeAllowableValues();
                if (!is_null($this->container['type']) && !in_array($this->container['type'], $allowedValues, true)) {
                $invalidProperties[] = sprintf(
                "invalid value for 'type', must be one of '%s'",
                implode("', '", $allowedValues)
                );
            }

        if ($this->container['state'] === null) {
            $invalidProperties[] = "'state' can't be null";
        }
            $allowedValues = $this->getStateAllowableValues();
                if (!is_null($this->container['state']) && !in_array($this->container['state'], $allowedValues, true)) {
                $invalidProperties[] = sprintf(
                "invalid value for 'state', must be one of '%s'",
                implode("', '", $allowedValues)
                );
            }

        if ($this->container['description'] === null) {
            $invalidProperties[] = "'description' can't be null";
        }
            if ((mb_strlen($this->container['description']) > 256)) {
                $invalidProperties[] = "invalid value for 'description', the character length must be smaller than or equal to 256.";
            }
            if ((mb_strlen($this->container['description']) < 1)) {
                $invalidProperties[] = "invalid value for 'description', the character length must be bigger than or equal to 1.";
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
    * Gets type
    *  事件类型
    *
    * @return string
    */
    public function getType()
    {
        return $this->container['type'];
    }

    /**
    * Sets type
    *
    * @param string $type 事件类型
    *
    * @return $this
    */
    public function setType($type)
    {
        $this->container['type'] = $type;
        return $this;
    }

    /**
    * Gets state
    *  事件状态
    *
    * @return string
    */
    public function getState()
    {
        return $this->container['state'];
    }

    /**
    * Sets state
    *
    * @param string $state 事件状态
    *
    * @return $this
    */
    public function setState($state)
    {
        $this->container['state'] = $state;
        return $this;
    }

    /**
    * Gets notBefore
    *  事件计划执行开始时间
    *
    * @return string|null
    */
    public function getNotBefore()
    {
        return $this->container['notBefore'];
    }

    /**
    * Sets notBefore
    *
    * @param string|null $notBefore 事件计划执行开始时间
    *
    * @return $this
    */
    public function setNotBefore($notBefore)
    {
        $this->container['notBefore'] = $notBefore;
        return $this;
    }

    /**
    * Gets notAfter
    *  事件计划执行完成时间
    *
    * @return string|null
    */
    public function getNotAfter()
    {
        return $this->container['notAfter'];
    }

    /**
    * Sets notAfter
    *
    * @param string|null $notAfter 事件计划执行完成时间
    *
    * @return $this
    */
    public function setNotAfter($notAfter)
    {
        $this->container['notAfter'] = $notAfter;
        return $this;
    }

    /**
    * Gets notBeforeDeadline
    *  事件计划执行开始时间deadline
    *
    * @return string|null
    */
    public function getNotBeforeDeadline()
    {
        return $this->container['notBeforeDeadline'];
    }

    /**
    * Sets notBeforeDeadline
    *
    * @param string|null $notBeforeDeadline 事件计划执行开始时间deadline
    *
    * @return $this
    */
    public function setNotBeforeDeadline($notBeforeDeadline)
    {
        $this->container['notBeforeDeadline'] = $notBeforeDeadline;
        return $this;
    }

    /**
    * Gets description
    *  事件描述
    *
    * @return string
    */
    public function getDescription()
    {
        return $this->container['description'];
    }

    /**
    * Sets description
    *
    * @param string $description 事件描述
    *
    * @return $this
    */
    public function setDescription($description)
    {
        $this->container['description'] = $description;
        return $this;
    }

    /**
    * Gets executeOptions
    *  executeOptions
    *
    * @return \HuaweiCloud\SDK\Ecs\V2\Model\EventExecuteOptions|null
    */
    public function getExecuteOptions()
    {
        return $this->container['executeOptions'];
    }

    /**
    * Sets executeOptions
    *
    * @param \HuaweiCloud\SDK\Ecs\V2\Model\EventExecuteOptions|null $executeOptions executeOptions
    *
    * @return $this
    */
    public function setExecuteOptions($executeOptions)
    {
        $this->container['executeOptions'] = $executeOptions;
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

