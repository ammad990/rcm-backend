<?php
// GENERATED CODE -- DO NOT EDIT!

namespace DownloadArAging;

/**
 */
class DownloadArAgingServiceClient extends \Grpc\BaseStub {

    /**
     * @param string $hostname hostname
     * @param array $opts channel options
     * @param \Grpc\Channel $channel (optional) re-use channel object
     */
    public function __construct($hostname, $opts, $channel = null) {
        parent::__construct($hostname, $opts, $channel);
    }

    /**
     * @param \DownloadArAging\Request $argument input argument
     * @param array $metadata metadata
     * @param array $options call options
     * @return \Grpc\UnaryCall
     */
    public function SendMessage(\DownloadArAging\Request $argument,
      $metadata = [], $options = []) {
        return $this->_simpleRequest('/downloadArAging.DownloadArAgingService/SendMessage',
        $argument,
        ['\DownloadArAging\Response', 'decode'],
        $metadata, $options);
    }

}
