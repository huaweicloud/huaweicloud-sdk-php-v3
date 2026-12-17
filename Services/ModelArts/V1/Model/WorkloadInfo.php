<?php

namespace HuaweiCloud\SDK\ModelArts\V1\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class WorkloadInfo implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'WorkloadInfo';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * allocated  allocated
    * queue  queue
    * runningResource  runningResource
    * timestamp  UTC时间，格式yyyy-MM-dd'T'HH:mm:ss'Z'。
    * window  统计间隔，1s表示1秒，1m表示一分钟，1h为一小时。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'allocated' => '\HuaweiCloud\SDK\ModelArts\V1\Model\WorkloadStatisticsInfo',
            'queue' => '\HuaweiCloud\SDK\ModelArts\V1\Model\WorkloadStatisticsInfo',
            'runningResource' => '\HuaweiCloud\SDK\ModelArts\V1\Model\RunningResource',
            'timestamp' => 'string',
            'window' => 'string'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * allocated  allocated
    * queue  queue
    * runningResource  runningResource
    * timestamp  UTC时间，格式yyyy-MM-dd'T'HH:mm:ss'Z'。
    * window  统计间隔，1s表示1秒，1m表示一分钟，1h为一小时。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'allocated' => null,
        'queue' => null,
        'runningResource' => null,
        'timestamp' => null,
        'window' => null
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
    * allocated  allocated
    * queue  queue
    * runningResource  runningResource
    * timestamp  UTC时间，格式yyyy-MM-dd'T'HH:mm:ss'Z'。
    * window  统计间隔，1s表示1秒，1m表示一分钟，1h为一小时。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'allocated' => 'allocated',
            'queue' => 'queue',
            'runningResource' => 'runningResource',
            'timestamp' => 'timestamp',
            'window' => 'window'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * allocated  allocated
    * queue  queue
    * runningResource  runningResource
    * timestamp  UTC时间，格式yyyy-MM-dd'T'HH:mm:ss'Z'。
    * window  统计间隔，1s表示1秒，1m表示一分钟，1h为一小时。
    *
    * @var string[]
    */
    protected static $setters = [
            'allocated' => 'setAllocated',
            'queue' => 'setQueue',
            'runningResource' => 'setRunningResource',
            'timestamp' => 'setTimestamp',
            'window' => 'setWindow'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * allocated  allocated
    * queue  queue
    * runningResource  runningResource
    * timestamp  UTC时间，格式yyyy-MM-dd'T'HH:mm:ss'Z'。
    * window  统计间隔，1s表示1秒，1m表示一分钟，1h为一小时。
    *
    * @var string[]
    */
    protected static $getters = [
            'allocated' => 'getAllocated',
            'queue' => 'getQueue',
            'runningResource' => 'getRunningResource',
            'timestamp' => 'getTimestamp',
            'window' => 'getWindow'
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
        $this->container['allocated'] = isset($data['allocated']) ? $data['allocated'] : null;
        $this->container['queue'] = isset($data['queue']) ? $data['queue'] : null;
        $this->container['runningResource'] = isset($data['runningResource']) ? $data['runningResource'] : null;
        $this->container['timestamp'] = isset($data['timestamp']) ? $data['timestamp'] : null;
        $this->container['window'] = isset($data['window']) ? $data['window'] : null;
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
    * Gets allocated
    *  allocated
    *
    * @return \HuaweiCloud\SDK\ModelArts\V1\Model\WorkloadStatisticsInfo|null
    */
    public function getAllocated()
    {
        return $this->container['allocated'];
    }

    /**
    * Sets allocated
    *
    * @param \HuaweiCloud\SDK\ModelArts\V1\Model\WorkloadStatisticsInfo|null $allocated allocated
    *
    * @return $this
    */
    public function setAllocated($allocated)
    {
        $this->container['allocated'] = $allocated;
        return $this;
    }

    /**
    * Gets queue
    *  queue
    *
    * @return \HuaweiCloud\SDK\ModelArts\V1\Model\WorkloadStatisticsInfo|null
    */
    public function getQueue()
    {
        return $this->container['queue'];
    }

    /**
    * Sets queue
    *
    * @param \HuaweiCloud\SDK\ModelArts\V1\Model\WorkloadStatisticsInfo|null $queue queue
    *
    * @return $this
    */
    public function setQueue($queue)
    {
        $this->container['queue'] = $queue;
        return $this;
    }

    /**
    * Gets runningResource
    *  runningResource
    *
    * @return \HuaweiCloud\SDK\ModelArts\V1\Model\RunningResource|null
    */
    public function getRunningResource()
    {
        return $this->container['runningResource'];
    }

    /**
    * Sets runningResource
    *
    * @param \HuaweiCloud\SDK\ModelArts\V1\Model\RunningResource|null $runningResource runningResource
    *
    * @return $this
    */
    public function setRunningResource($runningResource)
    {
        $this->container['runningResource'] = $runningResource;
        return $this;
    }

    /**
    * Gets timestamp
    *  UTC时间，格式yyyy-MM-dd'T'HH:mm:ss'Z'。
    *
    * @return string|null
    */
    public function getTimestamp()
    {
        return $this->container['timestamp'];
    }

    /**
    * Sets timestamp
    *
    * @param string|null $timestamp UTC时间，格式yyyy-MM-dd'T'HH:mm:ss'Z'。
    *
    * @return $this
    */
    public function setTimestamp($timestamp)
    {
        $this->container['timestamp'] = $timestamp;
        return $this;
    }

    /**
    * Gets window
    *  统计间隔，1s表示1秒，1m表示一分钟，1h为一小时。
    *
    * @return string|null
    */
    public function getWindow()
    {
        return $this->container['window'];
    }

    /**
    * Sets window
    *
    * @param string|null $window 统计间隔，1s表示1秒，1m表示一分钟，1h为一小时。
    *
    * @return $this
    */
    public function setWindow($window)
    {
        $this->container['window'] = $window;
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

