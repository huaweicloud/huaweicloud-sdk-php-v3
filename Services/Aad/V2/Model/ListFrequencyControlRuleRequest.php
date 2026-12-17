<?php

namespace HuaweiCloud\SDK\Aad\V2\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class ListFrequencyControlRuleRequest implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'ListFrequencyControlRuleRequest';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * domainName  域名
    * overseasType  防护区域，默认0。 - 0：大陆。 - 1：海外。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'domainName' => 'string',
            'overseasType' => 'int'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * domainName  域名
    * overseasType  防护区域，默认0。 - 0：大陆。 - 1：海外。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'domainName' => null,
        'overseasType' => 'int32'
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
    * domainName  域名
    * overseasType  防护区域，默认0。 - 0：大陆。 - 1：海外。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'domainName' => 'domain_name',
            'overseasType' => 'overseas_type'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * domainName  域名
    * overseasType  防护区域，默认0。 - 0：大陆。 - 1：海外。
    *
    * @var string[]
    */
    protected static $setters = [
            'domainName' => 'setDomainName',
            'overseasType' => 'setOverseasType'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * domainName  域名
    * overseasType  防护区域，默认0。 - 0：大陆。 - 1：海外。
    *
    * @var string[]
    */
    protected static $getters = [
            'domainName' => 'getDomainName',
            'overseasType' => 'getOverseasType'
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
    const OVERSEAS_TYPE_1 = 1;
    const OVERSEAS_TYPE_0 = 0;
    

    /**
    * Gets allowable values of the enum
    *
    * @return string[]
    */
    public function getOverseasTypeAllowableValues()
    {
        return [
            self::OVERSEAS_TYPE_1,
            self::OVERSEAS_TYPE_0,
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
        $this->container['domainName'] = isset($data['domainName']) ? $data['domainName'] : null;
        $this->container['overseasType'] = isset($data['overseasType']) ? $data['overseasType'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
            $allowedValues = $this->getOverseasTypeAllowableValues();
                if (!is_null($this->container['overseasType']) && !in_array($this->container['overseasType'], $allowedValues, true)) {
                $invalidProperties[] = sprintf(
                "invalid value for 'overseasType', must be one of '%s'",
                implode("', '", $allowedValues)
                );
            }

            if (!is_null($this->container['overseasType']) && ($this->container['overseasType'] > 1)) {
                $invalidProperties[] = "invalid value for 'overseasType', must be smaller than or equal to 1.";
            }
            if (!is_null($this->container['overseasType']) && ($this->container['overseasType'] < 1)) {
                $invalidProperties[] = "invalid value for 'overseasType', must be bigger than or equal to 1.";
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
    * Gets domainName
    *  域名
    *
    * @return string|null
    */
    public function getDomainName()
    {
        return $this->container['domainName'];
    }

    /**
    * Sets domainName
    *
    * @param string|null $domainName 域名
    *
    * @return $this
    */
    public function setDomainName($domainName)
    {
        $this->container['domainName'] = $domainName;
        return $this;
    }

    /**
    * Gets overseasType
    *  防护区域，默认0。 - 0：大陆。 - 1：海外。
    *
    * @return int|null
    */
    public function getOverseasType()
    {
        return $this->container['overseasType'];
    }

    /**
    * Sets overseasType
    *
    * @param int|null $overseasType 防护区域，默认0。 - 0：大陆。 - 1：海外。
    *
    * @return $this
    */
    public function setOverseasType($overseasType)
    {
        $this->container['overseasType'] = $overseasType;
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

