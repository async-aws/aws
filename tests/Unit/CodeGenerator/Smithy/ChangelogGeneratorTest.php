<?php

declare(strict_types=1);

namespace AsyncAws\Test\Unit\CodeGenerator\Smithy;

use AsyncAws\CodeGenerator\Smithy\ChangelogGenerator;
use PHPUnit\Framework\TestCase;

class ChangelogGeneratorTest extends TestCase
{
    public function testSameModel(): void
    {
        self::assertSame([], $this->generate([], []));
    }

    public function testMemberAddedToManyShapes(): void
    {
        $old = $new = ['Input' => []];
        for ($i = 1; $i <= 12; ++$i) {
            $shape = \sprintf('Shape%02d', $i);
            $old['Input'][$shape] = $new['Input'][$shape] = ['target' => 'demo#' . $shape];
            $old[$shape] = [];
            $new[$shape] = ['VersionId' => ['target' => 'smithy.api#String']];
        }

        self::assertSame(['### Added' => ['Added `VersionId` to `Shape01`, `Shape02`, `Shape03` and 9 more']], $this->generate($old, $new));
    }

    public function testSeveralMembersOfTheSameShape(): void
    {
        $string = ['target' => 'smithy.api#String'];

        self::assertSame(
            ['### Added' => ['Added `A`, `B` and `C` to `Input`'], '### Removed' => ['Removed `Old` from `Input`']],
            $this->generate(['Input' => ['Old' => $string]], ['Input' => ['A' => $string, 'B' => $string, 'C' => $string]])
        );
    }

    public function testNewShape(): void
    {
        self::assertSame(
            ['### Added' => ['Added `Config` to `Input`']],
            $this->generate(['Input' => []], ['Input' => ['Config' => ['target' => 'demo#Config']], 'Config' => ['Name' => ['target' => 'smithy.api#String']]])
        );
    }

    public function testOtherOperation(): void
    {
        self::assertSame([], $this->generate(['Input' => [], 'Other' => []], ['Input' => [], 'Other' => ['Name' => ['target' => 'smithy.api#String']]]));
    }

    public function testMemberChanges(): void
    {
        $member = static fn (string $type, array $traits = []): array => ['target' => 'smithy.api#' . $type, 'traits' => $traits];

        self::assertSame(
            ['### BC-BREAK' => ['Changed type of `Input.Size`', 'Made `Input.Name` required'], '### Added' => ['Deprecated `Input.Legacy`']],
            $this->generate(
                ['Input' => ['Size' => $member('String'), 'Name' => $member('String'), 'Legacy' => $member('String')]],
                ['Input' => ['Size' => $member('Integer'), 'Name' => $member('String', ['smithy.api#required' => []]), 'Legacy' => $member('String', ['smithy.api#deprecated' => []])]]
            )
        );
    }

    public function testRequiredMemberOfInput(): void
    {
        self::assertSame(
            ['### BC-BREAK' => ['Added required `Name` to `Input`']],
            $this->generate(['Input' => []], ['Input' => ['Name' => ['target' => 'smithy.api#String', 'traits' => ['smithy.api#required' => []]]]])
        );
    }

    public function testRequiredIdempotencyToken(): void
    {
        self::assertSame(
            ['### Added' => ['Added `Token` to `Input`']],
            $this->generate(['Input' => []], ['Input' => ['Token' => ['target' => 'smithy.api#String', 'traits' => ['smithy.api#required' => [], 'smithy.api#idempotencyToken' => []]]]])
        );
    }

    public function testRequiredMembersOfOutput(): void
    {
        $required = ['target' => 'smithy.api#String', 'traits' => ['smithy.api#required' => []]];
        $old = $this->getModel(['Input' => [], 'Output' => ['Name' => ['target' => 'smithy.api#String']]]);
        $new = $this->getModel(['Input' => [], 'Output' => ['Name' => $required, 'Id' => $required]]);
        $old['shapes']['demo#Run']['output'] = $new['shapes']['demo#Run']['output'] = ['target' => 'demo#Output'];

        self::assertSame(
            ['### Added' => ['Added `Id` to `Output`', 'Made `Output.Name` always present']],
            (new ChangelogGenerator())->generate($old, $new, ['Run'])
        );
    }

    public function testPatchedMember(): void
    {
        $old = $this->getModel(['Input' => ['Size' => ['target' => 'smithy.api#Integer']]]);
        $new = $this->getModel(['Input' => ['Size' => ['target' => 'smithy.api#Boolean']]]);
        $patches = ['source' => [['op' => 'replace', 'path' => '/shapes/Input/members/Size/shape', 'value' => 'Name'], ['op' => 'add', 'path' => '/shapes/Name', 'value' => ['type' => 'string']]]];

        self::assertSame(['### BC-BREAK' => ['Changed type of `Input.Size`']], (new ChangelogGenerator())->generate($old, $new, ['Run']));
        self::assertSame([], (new ChangelogGenerator())->generate($old, $new, ['Run'], $patches));
    }

    public function testSameTypeInPhp(): void
    {
        self::assertSame([], $this->generate(['Input' => ['Size' => ['target' => 'smithy.api#Integer']]], ['Input' => ['Size' => ['target' => 'smithy.api#Long']]]));
    }

    public function testEnumsAndErrors(): void
    {
        $old = $this->getModel(['Input' => ['Color' => ['target' => 'demo#Color']], 'Gone' => []]);
        $new = $this->getModel(['Input' => ['Color' => ['target' => 'demo#Color']], 'Gone' => []]);
        $unit = ['target' => 'smithy.api#Unit'];
        $old['shapes']['demo#Color'] = ['type' => 'enum', 'members' => ['RED' => $unit]];
        $new['shapes']['demo#Color'] = ['type' => 'enum', 'members' => ['RED' => $unit, 'BLUE' => $unit, 'GREEN' => $unit]];
        $new['shapes']['demo#Run']['errors'] = [['target' => 'demo#Gone']];

        self::assertSame(
            ['### Added' => ['Added `BLUE` and `GREEN` to enum `Color`', 'Added exception `Gone` to `Run`']],
            (new ChangelogGenerator())->generate($old, $new, ['Run'])
        );
        self::assertSame(
            ['### Removed' => ['Removed `BLUE` and `GREEN` from enum `Color`', 'Removed exception `Gone` from `Run`']],
            (new ChangelogGenerator())->generate($new, $old, ['Run'])
        );
    }

    public function testParentOfException(): void
    {
        $old = $this->getModel(['Input' => [], 'InternalException' => [], 'OtherException' => []]);
        $old['shapes']['demo#Run']['errors'] = [['target' => 'demo#InternalException'], ['target' => 'demo#OtherException']];
        $old['shapes']['demo#InternalException']['traits'] = ['smithy.api#error' => 'server', 'smithy.api#httpError' => 500];
        $old['shapes']['demo#OtherException']['traits'] = ['smithy.api#error' => 'client', 'smithy.api#httpError' => 400];
        // error details are ignored without CBOR
        $new = $old;
        $new['shapes']['demo#Demo']['traits']['smithy.protocols#rpcv2Cbor'] = [];

        self::assertSame(['### Added' => ['Changed parent class of `InternalException` to `ServerException`']], (new ChangelogGenerator())->generate($old, $new, ['Run']));
    }

    public function testEndpoints(): void
    {
        $old = $new = $this->getModel(['Input' => []]);
        $new['shapes']['demo#Demo']['traits']['smithy.rules#endpointRuleSet']['rules'][0]['endpoint']['url'] = 'https://new.{Region}.api.aws';

        self::assertSame(['### Added' => ['Updated endpoints']], (new ChangelogGenerator())->generate($old, $new, ['Run']));
    }

    public function testMaxLines(): void
    {
        $old = $new = ['Input' => []];
        for ($i = 0; $i < 10; ++$i) {
            $old['Input']['Shape' . $i] = $new['Input']['Shape' . $i] = ['target' => 'demo#Shape' . $i];
            $old['Shape' . $i] = [];
            $new['Shape' . $i] = ['Member' . $i => ['target' => 'smithy.api#String']];
        }

        $lines = $this->generate($old, $new)['### Added'];

        self::assertCount(8, $lines);
        self::assertSame('3 other changes', $lines[7]);
    }

    /**
     * @param array<string, array<string, mixed>> $old members of the structures
     * @param array<string, array<string, mixed>> $new members of the structures
     *
     * @return array<string, string[]>
     */
    private function generate(array $old, array $new): array
    {
        $empty = ['Input' => []];

        return (new ChangelogGenerator())->generate($this->getModel($old + $empty), $this->getModel($new + $empty), ['Run']);
    }

    private function getModel(array $structures): array
    {
        $shapes = [
            'demo#Demo' => ['type' => 'service', 'version' => '2020-01-01', 'traits' => [
                'aws.api#service' => ['sdkId' => 'Demo', 'arnNamespace' => 'demo'],
                'aws.protocols#awsJson1_0' => [],
                'smithy.rules#endpointRuleSet' => [
                    'parameters' => ['Region' => ['type' => 'string']],
                    'rules' => [['type' => 'endpoint', 'conditions' => [], 'endpoint' => ['url' => 'https://demo.{Region}.amazonaws.com']]],
                ],
            ]],
            'demo#Run' => ['type' => 'operation', 'input' => ['target' => 'demo#Input']],
        ];
        foreach ($structures as $name => $members) {
            $shapes['demo#' . $name] = ['type' => 'structure', 'members' => $members];
        }

        return ['smithy' => '2.0', 'shapes' => $shapes];
    }
}
