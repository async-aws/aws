<?php

namespace AsyncAws\EventBridge;

use AsyncAws\Core\AbstractApi;
use AsyncAws\Core\AwsError\AwsErrorFactoryInterface;
use AsyncAws\Core\AwsError\JsonRpcAwsErrorFactory;
use AsyncAws\Core\RequestContext;
use AsyncAws\EventBridge\Exception\InternalException;
use AsyncAws\EventBridge\Input\PutEventsRequest;
use AsyncAws\EventBridge\Result\PutEventsResponse;
use AsyncAws\EventBridge\ValueObject\PutEventsRequestEntry;

class EventBridgeClient extends AbstractApi
{
    /**
     * Sends custom events to Amazon EventBridge so that they can be matched to rules.
     *
     * You can batch multiple event entries into one request for efficiency. However, the total entry size must be less than
     * 1MB. You can calculate the entry size before you send the events. For more information, see Calculating PutEvents
     * event entry size [^1] in the **Amazon EventBridge User Guide**.
     *
     * PutEvents accepts the data in JSON format. For the JSON number (integer) data type, the constraints are: a minimum
     * value of -9,223,372,036,854,775,808 and a maximum value of 9,223,372,036,854,775,807.
     *
     * > PutEvents will only process nested JSON up to 1000 levels deep.
     *
     * [^1]: https://docs.aws.amazon.com/eventbridge/latest/userguide/eb-putevents.html#eb-putevent-size
     *
     * @see https://docs.aws.amazon.com/eventbridge/latest/APIReference/API_PutEvents.html
     * @see https://docs.aws.amazon.com/aws-sdk-php/v3/api/api-events-2015-10-07.html#putevents
     *
     * @param array{
     *   Entries: array<PutEventsRequestEntry|array>,
     *   EndpointId?: string|null,
     *   '@region'?: string|null,
     * }|PutEventsRequest $input
     *
     * @throws InternalException
     */
    public function putEvents($input): PutEventsResponse
    {
        $input = PutEventsRequest::create($input);
        $response = $this->getResponse($input->request(), new RequestContext(['operation' => 'PutEvents', 'region' => $input->getRegion(), 'exceptionMapping' => [
            'InternalException' => InternalException::class,
        ]]));

        return new PutEventsResponse($response);
    }

    protected function getAwsErrorFactory(): AwsErrorFactoryInterface
    {
        return new JsonRpcAwsErrorFactory();
    }

    protected function getFipsServiceCode(string $region): string
    {
        if ('us-gov-east-1' === $region || 'us-gov-west-1' === $region) {
            return 'events';
        }

        return parent::getFipsServiceCode($region);
    }

    protected function getServiceCode(): string
    {
        return 'events';
    }
}
