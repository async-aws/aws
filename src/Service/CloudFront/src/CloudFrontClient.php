<?php

namespace AsyncAws\CloudFront;

use AsyncAws\CloudFront\Exception\AccessDeniedException;
use AsyncAws\CloudFront\Exception\BatchTooLargeException;
use AsyncAws\CloudFront\Exception\InconsistentQuantitiesException;
use AsyncAws\CloudFront\Exception\InvalidArgumentException;
use AsyncAws\CloudFront\Exception\MissingBodyException;
use AsyncAws\CloudFront\Exception\NoSuchDistributionException;
use AsyncAws\CloudFront\Exception\TooManyInvalidationsInProgressException;
use AsyncAws\CloudFront\Input\CreateInvalidationRequest;
use AsyncAws\CloudFront\Result\CreateInvalidationResult;
use AsyncAws\CloudFront\ValueObject\InvalidationBatch;
use AsyncAws\Core\AbstractApi;
use AsyncAws\Core\AwsError\AwsErrorFactoryInterface;
use AsyncAws\Core\AwsError\XmlAwsErrorFactory;
use AsyncAws\Core\Exception\UnsupportedRegion;
use AsyncAws\Core\RequestContext;

class CloudFrontClient extends AbstractApi
{
    /**
     * Create a new invalidation. For more information, see Invalidating files [^1] in the *Amazon CloudFront Developer
     * Guide*.
     *
     * [^1]: https://docs.aws.amazon.com/AmazonCloudFront/latest/DeveloperGuide/Invalidation.html
     *
     * @see https://docs.aws.amazon.com/cloudfront/latest/APIReference/API_CreateInvalidation.html
     * @see https://docs.aws.amazon.com/aws-sdk-php/v3/api/api-cloudfront-2020-05-31.html#createinvalidation
     *
     * @param array{
     *   DistributionId: string,
     *   InvalidationBatch: InvalidationBatch|array,
     *   '@region'?: string|null,
     * }|CreateInvalidationRequest $input
     *
     * @throws AccessDeniedException
     * @throws BatchTooLargeException
     * @throws InconsistentQuantitiesException
     * @throws InvalidArgumentException
     * @throws MissingBodyException
     * @throws NoSuchDistributionException
     * @throws TooManyInvalidationsInProgressException
     */
    public function createInvalidation($input): CreateInvalidationResult
    {
        $input = CreateInvalidationRequest::create($input);
        $response = $this->getResponse($input->request(), new RequestContext(['operation' => 'CreateInvalidation', 'region' => $input->getRegion(), 'exceptionMapping' => [
            'AccessDenied' => AccessDeniedException::class,
            'BatchTooLarge' => BatchTooLargeException::class,
            'InconsistentQuantities' => InconsistentQuantitiesException::class,
            'InvalidArgument' => InvalidArgumentException::class,
            'MissingBody' => MissingBodyException::class,
            'NoSuchDistribution' => NoSuchDistributionException::class,
            'TooManyInvalidationsInProgress' => TooManyInvalidationsInProgressException::class,
        ]]));

        return new CreateInvalidationResult($response);
    }

    protected function getAwsErrorFactory(): AwsErrorFactoryInterface
    {
        return new XmlAwsErrorFactory();
    }

    protected function getEndpointMetadata(?string $region): array
    {
        if (null === $region) {
            return [
                'endpoint' => 'https://cloudfront.amazonaws.com',
                'signRegion' => 'us-east-1',
                'signService' => 'cloudfront',
                'signVersions' => ['v4'],
            ];
        }

        switch ($region) {
            case 'aws-global-fips':
            case 'fips-aws-global':
                return [
                    'endpoint' => 'https://cloudfront-fips.amazonaws.com',
                    'signRegion' => 'us-east-1',
                    'signService' => 'cloudfront',
                    'signVersions' => ['v4'],
                ];
            case 'aws-us-gov-global-fips':
            case 'fips-aws-us-gov-global':
                return [
                    'endpoint' => 'https://cloudfront-fips.amazonaws.com',
                    'signRegion' => 'us-gov-west-1',
                    'signService' => 'cloudfront',
                    'signVersions' => ['v4'],
                ];
        }

        if (str_starts_with($region, 'fips-') || str_ends_with($region, '-fips')) {
            throw new UnsupportedRegion(\sprintf('The region "%s" is not supported by "CloudFront".', $region));
        }
        if ('aws-cn-global' === $region || str_starts_with($region, 'cn-')) {
            return [
                'endpoint' => 'https://cloudfront.cn-northwest-1.amazonaws.com.cn',
                'signRegion' => 'cn-northwest-1',
                'signService' => 'cloudfront',
                'signVersions' => ['v4'],
            ];
        }
        if ('aws-eusc-global' === $region || str_starts_with($region, 'eusc-')) {
            return [
                'endpoint' => 'https://cloudfront.amazonaws.eu',
                'signRegion' => 'eusc-de-east-1',
                'signService' => 'cloudfront',
                'signVersions' => ['v4'],
            ];
        }
        if ('aws-iso-global' === $region || str_starts_with($region, 'us-iso-')) {
            return [
                'endpoint' => 'https://cloudfront.c2s.ic.gov',
                'signRegion' => 'us-iso-east-1',
                'signService' => 'cloudfront',
                'signVersions' => ['v4'],
            ];
        }
        if ('aws-iso-b-global' === $region || str_starts_with($region, 'us-isob-')) {
            return [
                'endpoint' => 'https://cloudfront.sc2s.sgov.gov',
                'signRegion' => 'us-isob-east-1',
                'signService' => 'cloudfront',
                'signVersions' => ['v4'],
            ];
        }
        if ('aws-iso-e-global' === $region || str_starts_with($region, 'eu-isoe-')) {
            return [
                'endpoint' => 'https://cloudfront.cloud.adc-e.uk',
                'signRegion' => 'eu-isoe-west-1',
                'signService' => 'cloudfront',
                'signVersions' => ['v4'],
            ];
        }
        if ('aws-iso-f-global' === $region || str_starts_with($region, 'us-isof-')) {
            return [
                'endpoint' => 'https://cloudfront.csp.hci.ic.gov',
                'signRegion' => 'us-isof-south-1',
                'signService' => 'cloudfront',
                'signVersions' => ['v4'],
            ];
        }
        if ('aws-us-gov-global' === $region || str_starts_with($region, 'us-gov-')) {
            return [
                'endpoint' => 'https://cloudfront.amazonaws.com',
                'signRegion' => 'us-gov-west-1',
                'signService' => 'cloudfront',
                'signVersions' => ['v4'],
            ];
        }

        return [
            'endpoint' => 'https://cloudfront.amazonaws.com',
            'signRegion' => 'us-east-1',
            'signService' => 'cloudfront',
            'signVersions' => ['v4'],
        ];
    }
}
