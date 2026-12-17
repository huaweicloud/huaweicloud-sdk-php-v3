<?php

namespace HuaweiCloud\SDK\Ces\V2\Model;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

        class InheritNotification
{
    /**
     * Possible values of this enum
     */
    const INHERIT = 'inherit';
    const NO_INHERIT = 'no_inherit';
    
    /**
     * Gets allowable values of the enum
     * @return string[]
     */
    public static function getAllowableEnumValues()
    {
        return [
            self::INHERIT,
            self::NO_INHERIT,
        ];
    }
}

