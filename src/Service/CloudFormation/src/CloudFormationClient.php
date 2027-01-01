<?php

namespace AsyncAws\CloudFormation;

use AsyncAws\CloudFormation\Input\DescribeStackDriftDetectionStatusInput;
use AsyncAws\CloudFormation\Input\DescribeStackEventsInput;
use AsyncAws\CloudFormation\Input\DescribeStacksInput;
use AsyncAws\CloudFormation\Input\ListExportsInput;
use AsyncAws\CloudFormation\Result\DescribeStackDriftDetectionStatusOutput;
use AsyncAws\CloudFormation\Result\DescribeStackEventsOutput;
use AsyncAws\CloudFormation\Result\DescribeStacksOutput;
use AsyncAws\CloudFormation\Result\ListExportsOutput;
use AsyncAws\CloudFormation\ValueObject\Stack;
use AsyncAws\Core\AbstractApi;
use AsyncAws\Core\AwsError\AwsErrorFactoryInterface;
use AsyncAws\Core\AwsError\XmlAwsErrorFactory;
use AsyncAws\Core\RequestContext;

class CloudFormationClient extends AbstractApi
{
    /**
     * Returns information about a stack drift detection operation. A stack drift detection operation detects whether a
     * stack's actual configuration differs, or has *drifted*, from its expected configuration, as defined in the stack
     * template and any values specified as template parameters. A stack is considered to have drifted if one or more of its
     * resources have drifted. For more information about stack and resource drift, see Detect unmanaged configuration
     * changes to stacks and resources with drift detection [^1].
     *
     * Use DetectStackDrift to initiate a stack drift detection operation. `DetectStackDrift` returns a
     * `StackDriftDetectionId` you can use to monitor the progress of the operation using
     * `DescribeStackDriftDetectionStatus`. Once the drift detection operation has completed, use
     * DescribeStackResourceDrifts to return drift information about the stack and its resources.
     *
     * [^1]: https://docs.aws.amazon.com/AWSCloudFormation/latest/UserGuide/using-cfn-stack-drift.html
     *
     * @see https://docs.aws.amazon.com/AWSCloudFormation/latest/APIReference/API_DescribeStackDriftDetectionStatus.html
     * @see https://docs.aws.amazon.com/aws-sdk-php/v3/api/api-cloudformation-2010-05-15.html#describestackdriftdetectionstatus
     *
     * @param array{
     *   StackDriftDetectionId: string,
     *   '@region'?: string|null,
     * }|DescribeStackDriftDetectionStatusInput $input
     */
    public function describeStackDriftDetectionStatus($input): DescribeStackDriftDetectionStatusOutput
    {
        $input = DescribeStackDriftDetectionStatusInput::create($input);
        $response = $this->getResponse($input->request(), new RequestContext(['operation' => 'DescribeStackDriftDetectionStatus', 'region' => $input->getRegion()]));

        return new DescribeStackDriftDetectionStatusOutput($response);
    }

    /**
     * Returns all stack related events for a specified stack in reverse chronological order. For more information about a
     * stack's event history, see Understand CloudFormation stack creation events [^1] in the *CloudFormation User Guide*.
     *
     * > You can list events for stacks that have failed to create or have been deleted by specifying the unique stack
     * > identifier (stack ID).
     *
     * [^1]: https://docs.aws.amazon.com/AWSCloudFormation/latest/UserGuide/stack-resource-configuration-complete.html
     *
     * @see https://docs.aws.amazon.com/AWSCloudFormation/latest/APIReference/API_DescribeStackEvents.html
     * @see https://docs.aws.amazon.com/aws-sdk-php/v3/api/api-cloudformation-2010-05-15.html#describestackevents
     *
     * @param array{
     *   StackName: string,
     *   NextToken?: string|null,
     *   '@region'?: string|null,
     * }|DescribeStackEventsInput $input
     */
    public function describeStackEvents($input): DescribeStackEventsOutput
    {
        $input = DescribeStackEventsInput::create($input);
        $response = $this->getResponse($input->request(), new RequestContext(['operation' => 'DescribeStackEvents', 'region' => $input->getRegion()]));

        return new DescribeStackEventsOutput($response, $this, $input);
    }

    /**
     * Returns the description for the specified stack; if no stack name was specified, then it returns the description for
     * all the stacks created. For more information about a stack's event history, see Understand CloudFormation stack
     * creation events [^1] in the *CloudFormation User Guide*.
     *
     * > If the stack doesn't exist, a `ValidationError` is returned.
     *
     * [^1]: https://docs.aws.amazon.com/AWSCloudFormation/latest/UserGuide/stack-resource-configuration-complete.html
     *
     * @see https://docs.aws.amazon.com/AWSCloudFormation/latest/APIReference/API_DescribeStacks.html
     * @see https://docs.aws.amazon.com/aws-sdk-php/v3/api/api-cloudformation-2010-05-15.html#describestacks
     *
     * @param array{
     *   StackName?: string|null,
     *   NextToken?: string|null,
     *   '@region'?: string|null,
     * }|DescribeStacksInput $input
     */
    public function describeStacks($input = []): DescribeStacksOutput
    {
        $input = DescribeStacksInput::create($input);
        $response = $this->getResponse($input->request(), new RequestContext(['operation' => 'DescribeStacks', 'region' => $input->getRegion()]));

        return new DescribeStacksOutput($response, $this, $input);
    }

    /**
     * Lists all exported output values in the account and Region in which you call this action. Use this action to see the
     * exported output values that you can import into other stacks. To import values, use the Fn::ImportValue [^1]
     * function.
     *
     * For more information, see Get exported outputs from a deployed CloudFormation stack [^2].
     *
     * [^1]: https://docs.aws.amazon.com/AWSCloudFormation/latest/TemplateReference/intrinsic-function-reference-importvalue.html
     * [^2]: https://docs.aws.amazon.com/AWSCloudFormation/latest/UserGuide/using-cfn-stack-exports.html
     *
     * @see https://docs.aws.amazon.com/AWSCloudFormation/latest/APIReference/API_ListExports.html
     * @see https://docs.aws.amazon.com/aws-sdk-php/v3/api/api-cloudformation-2010-05-15.html#listexports
     *
     * @param array{
     *   NextToken?: string|null,
     *   '@region'?: string|null,
     * }|ListExportsInput $input
     */
    public function listExports($input = []): ListExportsOutput
    {
        $input = ListExportsInput::create($input);
        $response = $this->getResponse($input->request(), new RequestContext(['operation' => 'ListExports', 'region' => $input->getRegion()]));

        return new ListExportsOutput($response, $this, $input);
    }

    protected function getAwsErrorFactory(): AwsErrorFactoryInterface
    {
        return new XmlAwsErrorFactory();
    }

    protected function getFipsServiceCode(string $region): string
    {
        if (str_starts_with($region, 'us-gov-')) {
            return 'cloudformation';
        }

        return parent::getFipsServiceCode($region);
    }

    protected function getServiceCode(): string
    {
        return 'cloudformation';
    }
}
