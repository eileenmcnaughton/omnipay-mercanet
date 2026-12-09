<?php

namespace Omnipay\Mercanet\Message;

use Omnipay\Common\Message\RequestInterface;

/**
 * Mercanet notification response.
 */
class OffsiteNotifyResponse implements \Omnipay\Common\Message\NotificationInterface
{

    use OffsiteNotificationTrait;

    /**
     * @var \Omnipay\Common\Message\RequestInterface
     */
    protected $request;

    /**
     * @var array
     */
    protected $data;

    public function __construct(RequestInterface $request, $data)
    {
        $this->request = $request;
        $this->data = $data;
    }

    /**
     * Get data.
     *
     * @return array
     */
    public function getData()
    {
        return $this->data;
    }

    /**
     * Was the transaction successful?
     *
     * @return string Transaction status, one of {@see STATUS_COMPLETED}, {@see #STATUS_PENDING},
     * or {@see #STATUS_FAILED}.
     */
    public function getTransactionStatus()
    {
        // @todo
    }

    /**
     * Construct the response body.
     *
     * @return string
     */
    public function getResponseBody()
    {
        return "Success<p>";
    }

    /**
     * Confirm
     *
     * Notify Mercanet you received the payment details and wish to confirm the payment.
     *
     * @return string
     */
    public function confirm()
    {
        echo $this->getResponseBody();
        return $this->getResponseBody();
    }
}
