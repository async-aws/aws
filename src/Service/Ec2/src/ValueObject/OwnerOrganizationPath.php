<?php

namespace AsyncAws\Ec2\ValueObject;

/**
 * The organization path of the account that owns an AMI, as it was when the AMI was created.
 */
final class OwnerOrganizationPath
{
    /**
     * The organization path, in the format of the `aws:PrincipalOrgPaths` condition key. The path starts with the
     * organization ID and the root ID, followed by the organizational units (OUs) from the root down to the account's
     * parent, for example `o-123/r-xxx/ou-def/ou-abc/`.
     *
     * @var string|null
     */
    private $path;

    /**
     * @param array{
     *   Path?: string|null,
     * } $input
     */
    public function __construct(array $input)
    {
        $this->path = $input['Path'] ?? null;
    }

    /**
     * @param array{
     *   Path?: string|null,
     * }|OwnerOrganizationPath $input
     */
    public static function create($input): self
    {
        return $input instanceof self ? $input : new self($input);
    }

    public function getPath(): ?string
    {
        return $this->path;
    }
}
