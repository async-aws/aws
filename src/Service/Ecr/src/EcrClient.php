<?php

namespace AsyncAws\Ecr;

use AsyncAws\Core\AbstractApi;
use AsyncAws\Core\AwsError\AwsErrorFactoryInterface;
use AsyncAws\Core\AwsError\JsonRpcAwsErrorFactory;
use AsyncAws\Core\RequestContext;
use AsyncAws\Ecr\Exception\InvalidParameterException;
use AsyncAws\Ecr\Exception\ServerException;
use AsyncAws\Ecr\Input\GetAuthorizationTokenRequest;
use AsyncAws\Ecr\Result\GetAuthorizationTokenResponse;

class EcrClient extends AbstractApi
{
    /**
     * Retrieves an authorization token. An authorization token represents your IAM authentication credentials and can be
     * used to access any Amazon ECR registry that your IAM principal has access to. The authorization token is valid for 12
     * hours.
     *
     * The `authorizationToken` returned is a base64 encoded string that can be decoded and used in a `docker login` command
     * to authenticate to a registry. The CLI offers an `get-login-password` command that simplifies the login process. For
     * more information, see Registry authentication [^1] in the *Amazon Elastic Container Registry User Guide*.
     *
     * [^1]: https://docs.aws.amazon.com/AmazonECR/latest/userguide/Registries.html#registry_auth
     *
     * @see https://docs.aws.amazon.com/AmazonECR/latest/APIReference/API_GetAuthorizationToken.html
     * @see https://docs.aws.amazon.com/aws-sdk-php/v3/api/api-api.ecr-2015-09-21.html#getauthorizationtoken
     *
     * @param array{
     *   registryIds?: string[]|null,
     *   '@region'?: string|null,
     * }|GetAuthorizationTokenRequest $input
     *
     * @throws InvalidParameterException
     * @throws ServerException
     */
    public function getAuthorizationToken($input = []): GetAuthorizationTokenResponse
    {
        $input = GetAuthorizationTokenRequest::create($input);
        $response = $this->getResponse($input->request(), new RequestContext(['operation' => 'GetAuthorizationToken', 'region' => $input->getRegion(), 'exceptionMapping' => [
            'InvalidParameterException' => InvalidParameterException::class,
            'ServerException' => ServerException::class,
        ]]));

        return new GetAuthorizationTokenResponse($response);
    }

    protected function getAwsErrorFactory(): AwsErrorFactoryInterface
    {
        return new JsonRpcAwsErrorFactory();
    }

    protected function getServiceCode(): string
    {
        return 'api.ecr';
    }

    protected function getSignatureScopeName(): string
    {
        return 'ecr';
    }
}
