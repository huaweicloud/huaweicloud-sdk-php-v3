<?php

namespace HuaweiCloud\SDK\Elb\V3\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class CreateCertificatePrivateKeyEchoRequestBody implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'CreateCertificatePrivateKeyEchoRequestBody';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * privateKeyEcho  **参数解释**： ELB证书的私钥回显开关。  **约束限制**： 不涉及  **取值范围**： - true：开启回显，证书的列表、详情、创建和更新接口响应字段将会显示私钥内容。 - false：关闭回显，证书的所有接口响应不显示私钥内容，使用脱敏内容（*****）代替。  **默认取值**： 不涉及
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'privateKeyEcho' => 'bool'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * privateKeyEcho  **参数解释**： ELB证书的私钥回显开关。  **约束限制**： 不涉及  **取值范围**： - true：开启回显，证书的列表、详情、创建和更新接口响应字段将会显示私钥内容。 - false：关闭回显，证书的所有接口响应不显示私钥内容，使用脱敏内容（*****）代替。  **默认取值**： 不涉及
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'privateKeyEcho' => null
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
    * privateKeyEcho  **参数解释**： ELB证书的私钥回显开关。  **约束限制**： 不涉及  **取值范围**： - true：开启回显，证书的列表、详情、创建和更新接口响应字段将会显示私钥内容。 - false：关闭回显，证书的所有接口响应不显示私钥内容，使用脱敏内容（*****）代替。  **默认取值**： 不涉及
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'privateKeyEcho' => 'private_key_echo'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * privateKeyEcho  **参数解释**： ELB证书的私钥回显开关。  **约束限制**： 不涉及  **取值范围**： - true：开启回显，证书的列表、详情、创建和更新接口响应字段将会显示私钥内容。 - false：关闭回显，证书的所有接口响应不显示私钥内容，使用脱敏内容（*****）代替。  **默认取值**： 不涉及
    *
    * @var string[]
    */
    protected static $setters = [
            'privateKeyEcho' => 'setPrivateKeyEcho'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * privateKeyEcho  **参数解释**： ELB证书的私钥回显开关。  **约束限制**： 不涉及  **取值范围**： - true：开启回显，证书的列表、详情、创建和更新接口响应字段将会显示私钥内容。 - false：关闭回显，证书的所有接口响应不显示私钥内容，使用脱敏内容（*****）代替。  **默认取值**： 不涉及
    *
    * @var string[]
    */
    protected static $getters = [
            'privateKeyEcho' => 'getPrivateKeyEcho'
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
        $this->container['privateKeyEcho'] = isset($data['privateKeyEcho']) ? $data['privateKeyEcho'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['privateKeyEcho'] === null) {
            $invalidProperties[] = "'privateKeyEcho' can't be null";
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
    * Gets privateKeyEcho
    *  **参数解释**： ELB证书的私钥回显开关。  **约束限制**： 不涉及  **取值范围**： - true：开启回显，证书的列表、详情、创建和更新接口响应字段将会显示私钥内容。 - false：关闭回显，证书的所有接口响应不显示私钥内容，使用脱敏内容（*****）代替。  **默认取值**： 不涉及
    *
    * @return bool
    */
    public function getPrivateKeyEcho()
    {
        return $this->container['privateKeyEcho'];
    }

    /**
    * Sets privateKeyEcho
    *
    * @param bool $privateKeyEcho **参数解释**： ELB证书的私钥回显开关。  **约束限制**： 不涉及  **取值范围**： - true：开启回显，证书的列表、详情、创建和更新接口响应字段将会显示私钥内容。 - false：关闭回显，证书的所有接口响应不显示私钥内容，使用脱敏内容（*****）代替。  **默认取值**： 不涉及
    *
    * @return $this
    */
    public function setPrivateKeyEcho($privateKeyEcho)
    {
        $this->container['privateKeyEcho'] = $privateKeyEcho;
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

