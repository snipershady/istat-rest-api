<?php

declare(strict_types=1);

namespace Istatrestapi\Tests\Unit\Model;

use Istatrestapi\Model\Annotated;
use Istatrestapi\Model\Annotation;
use Istatrestapi\Model\Dataflow;
use Istatrestapi\Query\ArtefactReference;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Dataflow::class)]
#[UsesClass(Annotated::class)]
#[CoversClass(Annotation::class)]
#[UsesClass(ArtefactReference::class)]
final class DataflowTest extends TestCase
{
    public function testAnnotationsHelpers(): void
    {
        $dataflow = new Dataflow(
            new ArtefactReference('IT1', '22_289'),
            'Popolazione',
            ['it' => 'Popolazione', 'en' => 'Population'],
            null,
            [
                new Annotation('LAST_UPDATE', 'LAST_UPDATE', '2026-03-31T08:03:43.724Z', null),
                new Annotation('METADATA_URL', 'METADATA_URL', null, 'https://example.org/meta'),
            ],
        );

        self::assertSame('22_289', $dataflow->id());
        self::assertSame('Population', $dataflow->nameIn('en'));
        self::assertSame('Popolazione', $dataflow->nameIn('fr'));
        self::assertSame('2026-03-31T08:03:43+00:00', $dataflow->lastUpdate()?->format(\DATE_ATOM));
        self::assertSame('https://example.org/meta', $dataflow->metadataUrl());
    }

    public function testMissingOrInvalidLastUpdate(): void
    {
        $reference = new ArtefactReference('IT1', 'X');

        self::assertNull(new Dataflow($reference, 'x', [], null)->lastUpdate());
        self::assertNull(new Dataflow($reference, 'x', [], null)->metadataUrl());
        self::assertNull(new Dataflow($reference, 'x', [], null, [new Annotation(null, 'LAST_UPDATE', 'not a date', null)])->lastUpdate());
    }
}
