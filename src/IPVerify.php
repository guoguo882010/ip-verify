<?php
namespace RSHDSDK\IPVerify;

use Exception;

class IPVerify
{
    const URL = "%s/index/index/findIP?ip=%s";

    /**
     * @var string
     */
    protected $ip;

    /**
     * @var string
     */
    protected $domain;

    /**
     * @param string $ip
     * @throws Exception
     */
    public function __construct(string $ip)
    {
        $this->ip = $ip;

        $this->domain = getenv('RSHD_IP_VERIFY_URL');

        if (!$this->domain) {
            throw new \InvalidArgumentException('未设置环境变量 RSHD_IP_VERIFY_URL');
        }

        $this->checkIP();
    }

    /**
     * @param string $ip
     * @return bool
     * @throws Exception
     */
    public static function check(string $ip)
    {
        $v = new self($ip);
        return $v->verify();
    }

    /**
     * @return bool
     */
    public function verify()
    {
        $url = sprintf(self::URL, $this->domain, $this->ip);

        $json = json_decode(file_get_contents($url), true);

        if ($json == null) {
            return false;
        }

        if ($json['statusCode'] == 200) {
            return true;
        }

        return false;
    }

    /**
     * @return void
     * @throws Exception
     */
    protected function checkIP()
    {
        if (empty($this->ip)) {
            throw new Exception('ip 不能为空');
        }

        if (!$this->validateIPv4()) {
            throw new Exception('ip 地址格式错误');
        }
    }

    /**
     * @return bool
     */
    protected function validateIPv4()
    {
        return filter_var($this->ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) !== false;
    }
}