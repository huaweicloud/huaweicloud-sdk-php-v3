<?php

namespace HuaweiCloud\SDK\Ces\V2\Model;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

        class CompositeOperator
{
    /**
     * Possible values of this enum
     */
    const _OR = 'OR';
    const _AND = 'AND';
    const _DEFAULT = 'DEFAULT';
    
    /**
     * Gets allowable values of the enum
     * @return string[]
     */
    public static function getAllowableEnumValues()
    {
        return [
            self::_OR,
            self::_AND,
            self::_DEFAULT,
        ];
    }
}

