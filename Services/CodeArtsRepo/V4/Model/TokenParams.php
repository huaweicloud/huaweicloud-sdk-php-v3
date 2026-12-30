<?php

namespace HuaweiCloud\SDK\CodeArtsRepo\V4\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class TokenParams implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'TokenParams';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * name  **参数解释：** 令牌名称。 **取值范围：** 字符串长度不少于1，不超过1000。
    * duration  **参数解释：** 令牌有效时长，单位为秒，会从当前时间开始计算。 **取值范围：** [900s, 86400s]，如果不传时默认86400。
    * scopes  **参数解释：** 令牌权限点。 **取值范围：** [download, push]。不传该参数时会默认同时赋值download、push，且该参数当前只支持同时传download、push。
    * description  **参数解释：** 令牌的描述。 **取值范围：** 字符串长度不少于1，不超过1000。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'name' => 'string',
            'duration' => 'int',
            'scopes' => 'string[]',
            'description' => 'string'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * name  **参数解释：** 令牌名称。 **取值范围：** 字符串长度不少于1，不超过1000。
    * duration  **参数解释：** 令牌有效时长，单位为秒，会从当前时间开始计算。 **取值范围：** [900s, 86400s]，如果不传时默认86400。
    * scopes  **参数解释：** 令牌权限点。 **取值范围：** [download, push]。不传该参数时会默认同时赋值download、push，且该参数当前只支持同时传download、push。
    * description  **参数解释：** 令牌的描述。 **取值范围：** 字符串长度不少于1，不超过1000。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'name' => null,
        'duration' => 'int32',
        'scopes' => null,
        'description' => null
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
    * name  **参数解释：** 令牌名称。 **取值范围：** 字符串长度不少于1，不超过1000。
    * duration  **参数解释：** 令牌有效时长，单位为秒，会从当前时间开始计算。 **取值范围：** [900s, 86400s]，如果不传时默认86400。
    * scopes  **参数解释：** 令牌权限点。 **取值范围：** [download, push]。不传该参数时会默认同时赋值download、push，且该参数当前只支持同时传download、push。
    * description  **参数解释：** 令牌的描述。 **取值范围：** 字符串长度不少于1，不超过1000。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'name' => 'name',
            'duration' => 'duration',
            'scopes' => 'scopes',
            'description' => 'description'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * name  **参数解释：** 令牌名称。 **取值范围：** 字符串长度不少于1，不超过1000。
    * duration  **参数解释：** 令牌有效时长，单位为秒，会从当前时间开始计算。 **取值范围：** [900s, 86400s]，如果不传时默认86400。
    * scopes  **参数解释：** 令牌权限点。 **取值范围：** [download, push]。不传该参数时会默认同时赋值download、push，且该参数当前只支持同时传download、push。
    * description  **参数解释：** 令牌的描述。 **取值范围：** 字符串长度不少于1，不超过1000。
    *
    * @var string[]
    */
    protected static $setters = [
            'name' => 'setName',
            'duration' => 'setDuration',
            'scopes' => 'setScopes',
            'description' => 'setDescription'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * name  **参数解释：** 令牌名称。 **取值范围：** 字符串长度不少于1，不超过1000。
    * duration  **参数解释：** 令牌有效时长，单位为秒，会从当前时间开始计算。 **取值范围：** [900s, 86400s]，如果不传时默认86400。
    * scopes  **参数解释：** 令牌权限点。 **取值范围：** [download, push]。不传该参数时会默认同时赋值download、push，且该参数当前只支持同时传download、push。
    * description  **参数解释：** 令牌的描述。 **取值范围：** 字符串长度不少于1，不超过1000。
    *
    * @var string[]
    */
    protected static $getters = [
            'name' => 'getName',
            'duration' => 'getDuration',
            'scopes' => 'getScopes',
            'description' => 'getDescription'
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
        $this->container['duration'] = isset($data['duration']) ? $data['duration'] : null;
        $this->container['scopes'] = isset($data['scopes']) ? $data['scopes'] : null;
        $this->container['description'] = isset($data['description']) ? $data['description'] : null;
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
            if ((mb_strlen($this->container['name']) > 1000)) {
                $invalidProperties[] = "invalid value for 'name', the character length must be smaller than or equal to 1000.";
            }
            if ((mb_strlen($this->container['name']) < 1)) {
                $invalidProperties[] = "invalid value for 'name', the character length must be bigger than or equal to 1.";
            }
            if (!is_null($this->container['duration']) && ($this->container['duration'] > 2147483647)) {
                $invalidProperties[] = "invalid value for 'duration', must be smaller than or equal to 2147483647.";
            }
            if (!is_null($this->container['duration']) && ($this->container['duration'] < 1)) {
                $invalidProperties[] = "invalid value for 'duration', must be bigger than or equal to 1.";
            }
            if (!is_null($this->container['description']) && (mb_strlen($this->container['description']) > 1000)) {
                $invalidProperties[] = "invalid value for 'description', the character length must be smaller than or equal to 1000.";
            }
            if (!is_null($this->container['description']) && (mb_strlen($this->container['description']) < 1)) {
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
    * Gets name
    *  **参数解释：** 令牌名称。 **取值范围：** 字符串长度不少于1，不超过1000。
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
    * @param string $name **参数解释：** 令牌名称。 **取值范围：** 字符串长度不少于1，不超过1000。
    *
    * @return $this
    */
    public function setName($name)
    {
        $this->container['name'] = $name;
        return $this;
    }

    /**
    * Gets duration
    *  **参数解释：** 令牌有效时长，单位为秒，会从当前时间开始计算。 **取值范围：** [900s, 86400s]，如果不传时默认86400。
    *
    * @return int|null
    */
    public function getDuration()
    {
        return $this->container['duration'];
    }

    /**
    * Sets duration
    *
    * @param int|null $duration **参数解释：** 令牌有效时长，单位为秒，会从当前时间开始计算。 **取值范围：** [900s, 86400s]，如果不传时默认86400。
    *
    * @return $this
    */
    public function setDuration($duration)
    {
        $this->container['duration'] = $duration;
        return $this;
    }

    /**
    * Gets scopes
    *  **参数解释：** 令牌权限点。 **取值范围：** [download, push]。不传该参数时会默认同时赋值download、push，且该参数当前只支持同时传download、push。
    *
    * @return string[]|null
    */
    public function getScopes()
    {
        return $this->container['scopes'];
    }

    /**
    * Sets scopes
    *
    * @param string[]|null $scopes **参数解释：** 令牌权限点。 **取值范围：** [download, push]。不传该参数时会默认同时赋值download、push，且该参数当前只支持同时传download、push。
    *
    * @return $this
    */
    public function setScopes($scopes)
    {
        $this->container['scopes'] = $scopes;
        return $this;
    }

    /**
    * Gets description
    *  **参数解释：** 令牌的描述。 **取值范围：** 字符串长度不少于1，不超过1000。
    *
    * @return string|null
    */
    public function getDescription()
    {
        return $this->container['description'];
    }

    /**
    * Sets description
    *
    * @param string|null $description **参数解释：** 令牌的描述。 **取值范围：** 字符串长度不少于1，不超过1000。
    *
    * @return $this
    */
    public function setDescription($description)
    {
        $this->container['description'] = $description;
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

