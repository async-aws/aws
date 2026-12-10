<?php

namespace AsyncAws\Ec2\ValueObject;

/**
 * Reserved for future use.
 */
final class VolumePlacement
{
    /**
     * Reserved for future use.
     *
     * @var string|null
     */
    private $groupId;

    /**
     * Reserved for future use.
     *
     * @var int|null
     */
    private $partitionNumber;

    /**
     * @param array{
     *   GroupId?: string|null,
     *   PartitionNumber?: int|null,
     * } $input
     */
    public function __construct(array $input)
    {
        $this->groupId = $input['GroupId'] ?? null;
        $this->partitionNumber = $input['PartitionNumber'] ?? null;
    }

    /**
     * @param array{
     *   GroupId?: string|null,
     *   PartitionNumber?: int|null,
     * }|VolumePlacement $input
     */
    public static function create($input): self
    {
        return $input instanceof self ? $input : new self($input);
    }

    public function getGroupId(): ?string
    {
        return $this->groupId;
    }

    public function getPartitionNumber(): ?int
    {
        return $this->partitionNumber;
    }
}
