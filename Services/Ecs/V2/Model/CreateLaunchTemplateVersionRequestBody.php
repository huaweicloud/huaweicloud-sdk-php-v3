<?php

namespace HuaweiCloud\SDK\Ecs\V2\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class CreateLaunchTemplateVersionRequestBody implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'CreateLaunchTemplateVersionRequestBody';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * launchTemplateId  启动模板id
    * launchTemplateVersion  launchTemplateVersion
    * dryRun  预检，只校验权限等初级信息。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'launchTemplateId' => 'string',
            'launchTemplateVersion' => '\HuaweiCloud\SDK\Ecs\V2\Model\CreateLaunchTemplateVersionRequestBodyLaunchTemplateVersion',
            'dryRun' => 'bool'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * launchTemplateId  启动模板id
    * launchTemplateVersion  launchTemplateVersion
    * dryRun  预检，只校验权限等初级信息。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'launchTemplateId' => null,
        'launchTemplateVersion' => null,
        'dryRun' => null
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
    * launchTemplateId  启动模板id
    * launchTemplateVersion  launchTemplateVersion
    * dryRun  预检，只校验权限等初级信息。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'launchTemplateId' => 'launch_template_id',
            'launchTemplateVersion' => 'launch_template_version',
            'dryRun' => 'dry_run'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * launchTemplateId  启动模板id
    * launchTemplateVersion  launchTemplateVersion
    * dryRun  预检，只校验权限等初级信息。
    *
    * @var string[]
    */
    protected static $setters = [
            'launchTemplateId' => 'setLaunchTemplateId',
            'launchTemplateVersion' => 'setLaunchTemplateVersion',
            'dryRun' => 'setDryRun'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * launchTemplateId  启动模板id
    * launchTemplateVersion  launchTemplateVersion
    * dryRun  预检，只校验权限等初级信息。
    *
    * @var string[]
    */
    protected static $getters = [
            'launchTemplateId' => 'getLaunchTemplateId',
            'launchTemplateVersion' => 'getLaunchTemplateVersion',
            'dryRun' => 'getDryRun'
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
        $this->container['launchTemplateId'] = isset($data['launchTemplateId']) ? $data['launchTemplateId'] : null;
        $this->container['launchTemplateVersion'] = isset($data['launchTemplateVersion']) ? $data['launchTemplateVersion'] : null;
        $this->container['dryRun'] = isset($data['dryRun']) ? $data['dryRun'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['launchTemplateId'] === null) {
            $invalidProperties[] = "'launchTemplateId' can't be null";
        }
        if ($this->container['launchTemplateVersion'] === null) {
            $invalidProperties[] = "'launchTemplateVersion' can't be null";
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
    * Gets launchTemplateId
    *  启动模板id
    *
    * @return string
    */
    public function getLaunchTemplateId()
    {
        return $this->container['launchTemplateId'];
    }

    /**
    * Sets launchTemplateId
    *
    * @param string $launchTemplateId 启动模板id
    *
    * @return $this
    */
    public function setLaunchTemplateId($launchTemplateId)
    {
        $this->container['launchTemplateId'] = $launchTemplateId;
        return $this;
    }

    /**
    * Gets launchTemplateVersion
    *  launchTemplateVersion
    *
    * @return \HuaweiCloud\SDK\Ecs\V2\Model\CreateLaunchTemplateVersionRequestBodyLaunchTemplateVersion
    */
    public function getLaunchTemplateVersion()
    {
        return $this->container['launchTemplateVersion'];
    }

    /**
    * Sets launchTemplateVersion
    *
    * @param \HuaweiCloud\SDK\Ecs\V2\Model\CreateLaunchTemplateVersionRequestBodyLaunchTemplateVersion $launchTemplateVersion launchTemplateVersion
    *
    * @return $this
    */
    public function setLaunchTemplateVersion($launchTemplateVersion)
    {
        $this->container['launchTemplateVersion'] = $launchTemplateVersion;
        return $this;
    }

    /**
    * Gets dryRun
    *  预检，只校验权限等初级信息。
    *
    * @return bool|null
    */
    public function getDryRun()
    {
        return $this->container['dryRun'];
    }

    /**
    * Sets dryRun
    *
    * @param bool|null $dryRun 预检，只校验权限等初级信息。
    *
    * @return $this
    */
    public function setDryRun($dryRun)
    {
        $this->container['dryRun'] = $dryRun;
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

