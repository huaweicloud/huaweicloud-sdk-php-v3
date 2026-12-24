<?php

namespace HuaweiCloud\SDK\Cce\V3\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class ClusterSpecOidcProvider implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'ClusterSpec_oidcProvider';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * oidcProviderEnabled  **参数解释：** 是否开启集群的OIDC Provider功能。 **约束限制：** 不涉及 **取值范围：** - true: 已开启 - false: 未开启 **默认取值：** 不涉及
    * oidcProviderUrl  **参数解释：** OIDC Provider的访问地址。 **约束限制：** 不涉及 **取值范围：** 不涉及 **默认取值：** 不涉及
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'oidcProviderEnabled' => 'bool',
            'oidcProviderUrl' => 'string'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * oidcProviderEnabled  **参数解释：** 是否开启集群的OIDC Provider功能。 **约束限制：** 不涉及 **取值范围：** - true: 已开启 - false: 未开启 **默认取值：** 不涉及
    * oidcProviderUrl  **参数解释：** OIDC Provider的访问地址。 **约束限制：** 不涉及 **取值范围：** 不涉及 **默认取值：** 不涉及
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'oidcProviderEnabled' => null,
        'oidcProviderUrl' => null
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
    * oidcProviderEnabled  **参数解释：** 是否开启集群的OIDC Provider功能。 **约束限制：** 不涉及 **取值范围：** - true: 已开启 - false: 未开启 **默认取值：** 不涉及
    * oidcProviderUrl  **参数解释：** OIDC Provider的访问地址。 **约束限制：** 不涉及 **取值范围：** 不涉及 **默认取值：** 不涉及
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'oidcProviderEnabled' => 'oidcProviderEnabled',
            'oidcProviderUrl' => 'oidcProviderUrl'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * oidcProviderEnabled  **参数解释：** 是否开启集群的OIDC Provider功能。 **约束限制：** 不涉及 **取值范围：** - true: 已开启 - false: 未开启 **默认取值：** 不涉及
    * oidcProviderUrl  **参数解释：** OIDC Provider的访问地址。 **约束限制：** 不涉及 **取值范围：** 不涉及 **默认取值：** 不涉及
    *
    * @var string[]
    */
    protected static $setters = [
            'oidcProviderEnabled' => 'setOidcProviderEnabled',
            'oidcProviderUrl' => 'setOidcProviderUrl'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * oidcProviderEnabled  **参数解释：** 是否开启集群的OIDC Provider功能。 **约束限制：** 不涉及 **取值范围：** - true: 已开启 - false: 未开启 **默认取值：** 不涉及
    * oidcProviderUrl  **参数解释：** OIDC Provider的访问地址。 **约束限制：** 不涉及 **取值范围：** 不涉及 **默认取值：** 不涉及
    *
    * @var string[]
    */
    protected static $getters = [
            'oidcProviderEnabled' => 'getOidcProviderEnabled',
            'oidcProviderUrl' => 'getOidcProviderUrl'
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
        $this->container['oidcProviderEnabled'] = isset($data['oidcProviderEnabled']) ? $data['oidcProviderEnabled'] : null;
        $this->container['oidcProviderUrl'] = isset($data['oidcProviderUrl']) ? $data['oidcProviderUrl'] : null;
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
    * Gets oidcProviderEnabled
    *  **参数解释：** 是否开启集群的OIDC Provider功能。 **约束限制：** 不涉及 **取值范围：** - true: 已开启 - false: 未开启 **默认取值：** 不涉及
    *
    * @return bool|null
    */
    public function getOidcProviderEnabled()
    {
        return $this->container['oidcProviderEnabled'];
    }

    /**
    * Sets oidcProviderEnabled
    *
    * @param bool|null $oidcProviderEnabled **参数解释：** 是否开启集群的OIDC Provider功能。 **约束限制：** 不涉及 **取值范围：** - true: 已开启 - false: 未开启 **默认取值：** 不涉及
    *
    * @return $this
    */
    public function setOidcProviderEnabled($oidcProviderEnabled)
    {
        $this->container['oidcProviderEnabled'] = $oidcProviderEnabled;
        return $this;
    }

    /**
    * Gets oidcProviderUrl
    *  **参数解释：** OIDC Provider的访问地址。 **约束限制：** 不涉及 **取值范围：** 不涉及 **默认取值：** 不涉及
    *
    * @return string|null
    */
    public function getOidcProviderUrl()
    {
        return $this->container['oidcProviderUrl'];
    }

    /**
    * Sets oidcProviderUrl
    *
    * @param string|null $oidcProviderUrl **参数解释：** OIDC Provider的访问地址。 **约束限制：** 不涉及 **取值范围：** 不涉及 **默认取值：** 不涉及
    *
    * @return $this
    */
    public function setOidcProviderUrl($oidcProviderUrl)
    {
        $this->container['oidcProviderUrl'] = $oidcProviderUrl;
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

