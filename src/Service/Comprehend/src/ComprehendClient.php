<?php

namespace AsyncAws\Comprehend;

use AsyncAws\Comprehend\Exception\InternalServerException;
use AsyncAws\Comprehend\Exception\InvalidRequestException;
use AsyncAws\Comprehend\Exception\TextSizeLimitExceededException;
use AsyncAws\Comprehend\Input\DetectDominantLanguageRequest;
use AsyncAws\Comprehend\Result\DetectDominantLanguageResponse;
use AsyncAws\Core\AbstractApi;
use AsyncAws\Core\AwsError\AwsErrorFactoryInterface;
use AsyncAws\Core\AwsError\JsonRpcAwsErrorFactory;
use AsyncAws\Core\RequestContext;

class ComprehendClient extends AbstractApi
{
    /**
     * Determines the dominant language of the input text. For a list of languages that Amazon Comprehend can detect, see
     * Amazon Comprehend Supported Languages [^1].
     *
     * [^1]: https://docs.aws.amazon.com/comprehend/latest/dg/how-languages.html
     *
     * @see https://docs.aws.amazon.com/comprehend/latest/dg/API_DetectDominantLanguage.html
     * @see https://docs.aws.amazon.com/aws-sdk-php/v3/api/api-comprehend-2017-11-27.html#detectdominantlanguage
     *
     * @param array{
     *   Text: string,
     *   '@region'?: string|null,
     * }|DetectDominantLanguageRequest $input
     *
     * @throws InternalServerException
     * @throws InvalidRequestException
     * @throws TextSizeLimitExceededException
     */
    public function detectDominantLanguage($input): DetectDominantLanguageResponse
    {
        $input = DetectDominantLanguageRequest::create($input);
        $response = $this->getResponse($input->request(), new RequestContext(['operation' => 'DetectDominantLanguage', 'region' => $input->getRegion(), 'exceptionMapping' => [
            'InternalServerException' => InternalServerException::class,
            'InvalidRequestException' => InvalidRequestException::class,
            'TextSizeLimitExceededException' => TextSizeLimitExceededException::class,
        ]]));

        return new DetectDominantLanguageResponse($response);
    }

    protected function getAwsErrorFactory(): AwsErrorFactoryInterface
    {
        return new JsonRpcAwsErrorFactory();
    }

    protected function getServiceCode(): string
    {
        return 'comprehend';
    }
}
