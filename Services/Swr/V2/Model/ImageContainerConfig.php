<?php

namespace HuaweiCloud\SDK\Swr\V2\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class ImageContainerConfig implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'ImageContainerConfig';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * hostname  容器的主机名
    * domainname  容器的域名
    * user  容器内运行进程的用户
    * attachStdin  是否绑定标准输入
    * attachStdout  是否绑定标准输出
    * attachStderr  是否绑定标准错误输出
    * tty  是否分配伪终端
    * openStdin  是否保持标准输入开启
    * stdinOnce  是否在客户端断开连接后关闭标准输入
    * env  容器的环境变量列表
    * cmd  容器的启动命令
    * image  容器引用的镜像摘要
    * volumes  容器挂载的卷配置
    * workingDir  容器的工作目录
    * entrypoint  容器的入口命令
    * onBuild  镜像被作为基础镜像构建时触发的命令
    * labels  容器的标签
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'hostname' => 'string',
            'domainname' => 'string',
            'user' => 'string',
            'attachStdin' => 'bool',
            'attachStdout' => 'bool',
            'attachStderr' => 'bool',
            'tty' => 'bool',
            'openStdin' => 'bool',
            'stdinOnce' => 'bool',
            'env' => 'string[]',
            'cmd' => 'string[]',
            'image' => 'string',
            'volumes' => 'object',
            'workingDir' => 'string',
            'entrypoint' => 'string[]',
            'onBuild' => 'string[]',
            'labels' => 'object'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * hostname  容器的主机名
    * domainname  容器的域名
    * user  容器内运行进程的用户
    * attachStdin  是否绑定标准输入
    * attachStdout  是否绑定标准输出
    * attachStderr  是否绑定标准错误输出
    * tty  是否分配伪终端
    * openStdin  是否保持标准输入开启
    * stdinOnce  是否在客户端断开连接后关闭标准输入
    * env  容器的环境变量列表
    * cmd  容器的启动命令
    * image  容器引用的镜像摘要
    * volumes  容器挂载的卷配置
    * workingDir  容器的工作目录
    * entrypoint  容器的入口命令
    * onBuild  镜像被作为基础镜像构建时触发的命令
    * labels  容器的标签
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'hostname' => null,
        'domainname' => null,
        'user' => null,
        'attachStdin' => null,
        'attachStdout' => null,
        'attachStderr' => null,
        'tty' => null,
        'openStdin' => null,
        'stdinOnce' => null,
        'env' => null,
        'cmd' => null,
        'image' => null,
        'volumes' => null,
        'workingDir' => null,
        'entrypoint' => null,
        'onBuild' => null,
        'labels' => null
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
    * hostname  容器的主机名
    * domainname  容器的域名
    * user  容器内运行进程的用户
    * attachStdin  是否绑定标准输入
    * attachStdout  是否绑定标准输出
    * attachStderr  是否绑定标准错误输出
    * tty  是否分配伪终端
    * openStdin  是否保持标准输入开启
    * stdinOnce  是否在客户端断开连接后关闭标准输入
    * env  容器的环境变量列表
    * cmd  容器的启动命令
    * image  容器引用的镜像摘要
    * volumes  容器挂载的卷配置
    * workingDir  容器的工作目录
    * entrypoint  容器的入口命令
    * onBuild  镜像被作为基础镜像构建时触发的命令
    * labels  容器的标签
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'hostname' => 'Hostname',
            'domainname' => 'Domainname',
            'user' => 'User',
            'attachStdin' => 'AttachStdin',
            'attachStdout' => 'AttachStdout',
            'attachStderr' => 'AttachStderr',
            'tty' => 'Tty',
            'openStdin' => 'OpenStdin',
            'stdinOnce' => 'StdinOnce',
            'env' => 'Env',
            'cmd' => 'Cmd',
            'image' => 'Image',
            'volumes' => 'Volumes',
            'workingDir' => 'WorkingDir',
            'entrypoint' => 'Entrypoint',
            'onBuild' => 'OnBuild',
            'labels' => 'Labels'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * hostname  容器的主机名
    * domainname  容器的域名
    * user  容器内运行进程的用户
    * attachStdin  是否绑定标准输入
    * attachStdout  是否绑定标准输出
    * attachStderr  是否绑定标准错误输出
    * tty  是否分配伪终端
    * openStdin  是否保持标准输入开启
    * stdinOnce  是否在客户端断开连接后关闭标准输入
    * env  容器的环境变量列表
    * cmd  容器的启动命令
    * image  容器引用的镜像摘要
    * volumes  容器挂载的卷配置
    * workingDir  容器的工作目录
    * entrypoint  容器的入口命令
    * onBuild  镜像被作为基础镜像构建时触发的命令
    * labels  容器的标签
    *
    * @var string[]
    */
    protected static $setters = [
            'hostname' => 'setHostname',
            'domainname' => 'setDomainname',
            'user' => 'setUser',
            'attachStdin' => 'setAttachStdin',
            'attachStdout' => 'setAttachStdout',
            'attachStderr' => 'setAttachStderr',
            'tty' => 'setTty',
            'openStdin' => 'setOpenStdin',
            'stdinOnce' => 'setStdinOnce',
            'env' => 'setEnv',
            'cmd' => 'setCmd',
            'image' => 'setImage',
            'volumes' => 'setVolumes',
            'workingDir' => 'setWorkingDir',
            'entrypoint' => 'setEntrypoint',
            'onBuild' => 'setOnBuild',
            'labels' => 'setLabels'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * hostname  容器的主机名
    * domainname  容器的域名
    * user  容器内运行进程的用户
    * attachStdin  是否绑定标准输入
    * attachStdout  是否绑定标准输出
    * attachStderr  是否绑定标准错误输出
    * tty  是否分配伪终端
    * openStdin  是否保持标准输入开启
    * stdinOnce  是否在客户端断开连接后关闭标准输入
    * env  容器的环境变量列表
    * cmd  容器的启动命令
    * image  容器引用的镜像摘要
    * volumes  容器挂载的卷配置
    * workingDir  容器的工作目录
    * entrypoint  容器的入口命令
    * onBuild  镜像被作为基础镜像构建时触发的命令
    * labels  容器的标签
    *
    * @var string[]
    */
    protected static $getters = [
            'hostname' => 'getHostname',
            'domainname' => 'getDomainname',
            'user' => 'getUser',
            'attachStdin' => 'getAttachStdin',
            'attachStdout' => 'getAttachStdout',
            'attachStderr' => 'getAttachStderr',
            'tty' => 'getTty',
            'openStdin' => 'getOpenStdin',
            'stdinOnce' => 'getStdinOnce',
            'env' => 'getEnv',
            'cmd' => 'getCmd',
            'image' => 'getImage',
            'volumes' => 'getVolumes',
            'workingDir' => 'getWorkingDir',
            'entrypoint' => 'getEntrypoint',
            'onBuild' => 'getOnBuild',
            'labels' => 'getLabels'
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
        $this->container['hostname'] = isset($data['hostname']) ? $data['hostname'] : null;
        $this->container['domainname'] = isset($data['domainname']) ? $data['domainname'] : null;
        $this->container['user'] = isset($data['user']) ? $data['user'] : null;
        $this->container['attachStdin'] = isset($data['attachStdin']) ? $data['attachStdin'] : null;
        $this->container['attachStdout'] = isset($data['attachStdout']) ? $data['attachStdout'] : null;
        $this->container['attachStderr'] = isset($data['attachStderr']) ? $data['attachStderr'] : null;
        $this->container['tty'] = isset($data['tty']) ? $data['tty'] : null;
        $this->container['openStdin'] = isset($data['openStdin']) ? $data['openStdin'] : null;
        $this->container['stdinOnce'] = isset($data['stdinOnce']) ? $data['stdinOnce'] : null;
        $this->container['env'] = isset($data['env']) ? $data['env'] : null;
        $this->container['cmd'] = isset($data['cmd']) ? $data['cmd'] : null;
        $this->container['image'] = isset($data['image']) ? $data['image'] : null;
        $this->container['volumes'] = isset($data['volumes']) ? $data['volumes'] : null;
        $this->container['workingDir'] = isset($data['workingDir']) ? $data['workingDir'] : null;
        $this->container['entrypoint'] = isset($data['entrypoint']) ? $data['entrypoint'] : null;
        $this->container['onBuild'] = isset($data['onBuild']) ? $data['onBuild'] : null;
        $this->container['labels'] = isset($data['labels']) ? $data['labels'] : null;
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
    * Gets hostname
    *  容器的主机名
    *
    * @return string|null
    */
    public function getHostname()
    {
        return $this->container['hostname'];
    }

    /**
    * Sets hostname
    *
    * @param string|null $hostname 容器的主机名
    *
    * @return $this
    */
    public function setHostname($hostname)
    {
        $this->container['hostname'] = $hostname;
        return $this;
    }

    /**
    * Gets domainname
    *  容器的域名
    *
    * @return string|null
    */
    public function getDomainname()
    {
        return $this->container['domainname'];
    }

    /**
    * Sets domainname
    *
    * @param string|null $domainname 容器的域名
    *
    * @return $this
    */
    public function setDomainname($domainname)
    {
        $this->container['domainname'] = $domainname;
        return $this;
    }

    /**
    * Gets user
    *  容器内运行进程的用户
    *
    * @return string|null
    */
    public function getUser()
    {
        return $this->container['user'];
    }

    /**
    * Sets user
    *
    * @param string|null $user 容器内运行进程的用户
    *
    * @return $this
    */
    public function setUser($user)
    {
        $this->container['user'] = $user;
        return $this;
    }

    /**
    * Gets attachStdin
    *  是否绑定标准输入
    *
    * @return bool|null
    */
    public function getAttachStdin()
    {
        return $this->container['attachStdin'];
    }

    /**
    * Sets attachStdin
    *
    * @param bool|null $attachStdin 是否绑定标准输入
    *
    * @return $this
    */
    public function setAttachStdin($attachStdin)
    {
        $this->container['attachStdin'] = $attachStdin;
        return $this;
    }

    /**
    * Gets attachStdout
    *  是否绑定标准输出
    *
    * @return bool|null
    */
    public function getAttachStdout()
    {
        return $this->container['attachStdout'];
    }

    /**
    * Sets attachStdout
    *
    * @param bool|null $attachStdout 是否绑定标准输出
    *
    * @return $this
    */
    public function setAttachStdout($attachStdout)
    {
        $this->container['attachStdout'] = $attachStdout;
        return $this;
    }

    /**
    * Gets attachStderr
    *  是否绑定标准错误输出
    *
    * @return bool|null
    */
    public function getAttachStderr()
    {
        return $this->container['attachStderr'];
    }

    /**
    * Sets attachStderr
    *
    * @param bool|null $attachStderr 是否绑定标准错误输出
    *
    * @return $this
    */
    public function setAttachStderr($attachStderr)
    {
        $this->container['attachStderr'] = $attachStderr;
        return $this;
    }

    /**
    * Gets tty
    *  是否分配伪终端
    *
    * @return bool|null
    */
    public function getTty()
    {
        return $this->container['tty'];
    }

    /**
    * Sets tty
    *
    * @param bool|null $tty 是否分配伪终端
    *
    * @return $this
    */
    public function setTty($tty)
    {
        $this->container['tty'] = $tty;
        return $this;
    }

    /**
    * Gets openStdin
    *  是否保持标准输入开启
    *
    * @return bool|null
    */
    public function getOpenStdin()
    {
        return $this->container['openStdin'];
    }

    /**
    * Sets openStdin
    *
    * @param bool|null $openStdin 是否保持标准输入开启
    *
    * @return $this
    */
    public function setOpenStdin($openStdin)
    {
        $this->container['openStdin'] = $openStdin;
        return $this;
    }

    /**
    * Gets stdinOnce
    *  是否在客户端断开连接后关闭标准输入
    *
    * @return bool|null
    */
    public function getStdinOnce()
    {
        return $this->container['stdinOnce'];
    }

    /**
    * Sets stdinOnce
    *
    * @param bool|null $stdinOnce 是否在客户端断开连接后关闭标准输入
    *
    * @return $this
    */
    public function setStdinOnce($stdinOnce)
    {
        $this->container['stdinOnce'] = $stdinOnce;
        return $this;
    }

    /**
    * Gets env
    *  容器的环境变量列表
    *
    * @return string[]|null
    */
    public function getEnv()
    {
        return $this->container['env'];
    }

    /**
    * Sets env
    *
    * @param string[]|null $env 容器的环境变量列表
    *
    * @return $this
    */
    public function setEnv($env)
    {
        $this->container['env'] = $env;
        return $this;
    }

    /**
    * Gets cmd
    *  容器的启动命令
    *
    * @return string[]|null
    */
    public function getCmd()
    {
        return $this->container['cmd'];
    }

    /**
    * Sets cmd
    *
    * @param string[]|null $cmd 容器的启动命令
    *
    * @return $this
    */
    public function setCmd($cmd)
    {
        $this->container['cmd'] = $cmd;
        return $this;
    }

    /**
    * Gets image
    *  容器引用的镜像摘要
    *
    * @return string|null
    */
    public function getImage()
    {
        return $this->container['image'];
    }

    /**
    * Sets image
    *
    * @param string|null $image 容器引用的镜像摘要
    *
    * @return $this
    */
    public function setImage($image)
    {
        $this->container['image'] = $image;
        return $this;
    }

    /**
    * Gets volumes
    *  容器挂载的卷配置
    *
    * @return object|null
    */
    public function getVolumes()
    {
        return $this->container['volumes'];
    }

    /**
    * Sets volumes
    *
    * @param object|null $volumes 容器挂载的卷配置
    *
    * @return $this
    */
    public function setVolumes($volumes)
    {
        $this->container['volumes'] = $volumes;
        return $this;
    }

    /**
    * Gets workingDir
    *  容器的工作目录
    *
    * @return string|null
    */
    public function getWorkingDir()
    {
        return $this->container['workingDir'];
    }

    /**
    * Sets workingDir
    *
    * @param string|null $workingDir 容器的工作目录
    *
    * @return $this
    */
    public function setWorkingDir($workingDir)
    {
        $this->container['workingDir'] = $workingDir;
        return $this;
    }

    /**
    * Gets entrypoint
    *  容器的入口命令
    *
    * @return string[]|null
    */
    public function getEntrypoint()
    {
        return $this->container['entrypoint'];
    }

    /**
    * Sets entrypoint
    *
    * @param string[]|null $entrypoint 容器的入口命令
    *
    * @return $this
    */
    public function setEntrypoint($entrypoint)
    {
        $this->container['entrypoint'] = $entrypoint;
        return $this;
    }

    /**
    * Gets onBuild
    *  镜像被作为基础镜像构建时触发的命令
    *
    * @return string[]|null
    */
    public function getOnBuild()
    {
        return $this->container['onBuild'];
    }

    /**
    * Sets onBuild
    *
    * @param string[]|null $onBuild 镜像被作为基础镜像构建时触发的命令
    *
    * @return $this
    */
    public function setOnBuild($onBuild)
    {
        $this->container['onBuild'] = $onBuild;
        return $this;
    }

    /**
    * Gets labels
    *  容器的标签
    *
    * @return object|null
    */
    public function getLabels()
    {
        return $this->container['labels'];
    }

    /**
    * Sets labels
    *
    * @param object|null $labels 容器的标签
    *
    * @return $this
    */
    public function setLabels($labels)
    {
        $this->container['labels'] = $labels;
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

