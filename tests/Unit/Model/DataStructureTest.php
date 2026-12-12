<?php

declare(strict_types=1);

namespace Istatrestapi\Tests\Unit\Model;

use InvalidArgumentException;
use Istatrestapi\Model\Component;
use Istatrestapi\Model\DataStructure;
use Istatrestapi\Query\ArtefactReference;
use Istatrestapi\Query\DataKey;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(DataStructure::class)]
#[CoversClass(Component::class)]
#[UsesClass(ArtefactReference::class)]
#[UsesClass(DataKey::class)]
final class DataStructureTest extends TestCase
{
    public function testKeyForBuildsOrderedKeyWithWildcards(): void
    {
        $key = $this->structure()->keyFor(['REF_AREA' => ['IT', 'ITC1'], 'FREQ' => 'A']);

        self::assertSame('A.IT+ITC1.', $key->toString());
    }

    public function testKeyForRejectsUnknownDimensions(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('NOPE');

        $this->structure()->keyFor(['NOPE' => 'x']);
    }

    public function testDimensionLookup(): void
    {
        self::assertSame(1, $this->structure()->dimension('REF_AREA')?->position);
        self::assertNull($this->structure()->dimension('X'));
    }

    public function testComponentWithPositionKeepsOtherFields(): void
    {
        $component = new Component('REF_AREA', 2, new ArtefactReference('IT1', 'CL_ITTER107'), 'urn:concept', 'Mandatory');
        $moved = $component->withPosition(1);

        self::assertSame(1, $moved->position);
        self::assertSame(2, $component->position);
        self::assertSame('REF_AREA', $moved->id);
        self::assertSame('CL_ITTER107', $moved->codelist?->id);
        self::assertSame('urn:concept', $moved->conceptUrn);
        self::assertSame('Mandatory', $moved->assignmentStatus);
    }

    private function structure(): DataStructure
    {
        return new DataStructure(
            new ArtefactReference('IT1', 'DSD'),
            'DSD',
            [],
            [new Component('FREQ', 0), new Component('REF_AREA', 1), new Component('SEX', 2)],
            new Component('TIME_PERIOD', 3),
            [],
            'OBS_VALUE',
        );
    }
}
