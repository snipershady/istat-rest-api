<?php

declare(strict_types=1);

namespace Istatrestapi\Tests\Unit\Query;

use InvalidArgumentException;
use Istatrestapi\Query\ArtefactReference;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(ArtefactReference::class)]
final class ArtefactReferenceTest extends TestCase
{
    public function testDefaultsToLatestVersion(): void
    {
        $reference = new ArtefactReference('IT1', 'CL_ITTER107');

        self::assertSame('latest', $reference->version);
        self::assertSame('IT1,CL_ITTER107', $reference->toFlowRef());
        self::assertSame('IT1/CL_ITTER107/latest', $reference->toPath());
    }

    public function testParsesUrn(): void
    {
        $reference = ArtefactReference::fromUrn('urn:sdmx:org.sdmx.infomodel.codelist.Codelist=IT1:CL_ITTER107(1.0)');

        self::assertSame('IT1', $reference->agencyId);
        self::assertSame('CL_ITTER107', $reference->id);
        self::assertSame('1.0', $reference->version);
    }

    public function testRejectsMalformedUrn(): void
    {
        $this->expectException(InvalidArgumentException::class);

        ArtefactReference::fromUrn('urn:sdmx:CL_ITTER107');
    }

    /**
     * @return iterable<string, array{string, string, string}>
     */
    public static function invalidProvider(): iterable
    {
        yield 'agency' => ['1IT', 'X', '1.0'];
        yield 'id con slash' => ['IT1', 'A/B', '1.0'];
        yield 'id vuoto' => ['IT1', '', '1.0'];
        yield 'versione' => ['IT1', 'X', 'v1'];
    }

    #[DataProvider('invalidProvider')]
    public function testRejectsInvalidParts(string $agency, string $id, string $version): void
    {
        $this->expectException(InvalidArgumentException::class);

        new ArtefactReference($agency, $id, $version);
    }

    public function testAcceptsNestedAgencyAndAllVersion(): void
    {
        $reference = new ArtefactReference('SDMX.ESTAT', '22_289_DF_DCIS_POPRES1_1', 'all');

        self::assertSame('SDMX.ESTAT,22_289_DF_DCIS_POPRES1_1,all', $reference->toFlowRef());
    }
}
