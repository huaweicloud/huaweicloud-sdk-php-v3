<?php

namespace HuaweiCloud\SDK\Ces\V2\Model;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

        class NoDataProcessingMode
{
    /**
     * Possible values of this enum
     */
    const NO_ACTION = 'NO_ACTION';
    const SEND_NO_DATA_ALARM = 'SEND_NO_DATA_ALARM';
    const RECOVER_ALARM = 'RECOVER_ALARM';
    
    /**
     * Gets allowable values of the enum
     * @return string[]
     */
    public static function getAllowableEnumValues()
    {
        return [
            self::NO_ACTION,
            self::SEND_NO_DATA_ALARM,
            self::RECOVER_ALARM,
        ];
    }
}

