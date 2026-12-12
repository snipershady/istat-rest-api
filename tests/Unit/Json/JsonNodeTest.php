<?php

declare(strict_types=1);

namespace Istatrestapi\Tests\Unit\Json;

use Istatrestapi\Exception\ResponseParseException;
use Istatrestapi\Json\JsonNode;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(JsonNode::class)]
#[CoversClass(ResponseParseException::class)]
final class JsonNodeTest extends TestCase
{
    public function testReadsTypedValues(): void
    {
        $node = JsonNode::decode('{"s":"x","i":3,"f":1.5,"b":true,"n":null,"l":[1,2],"o":{"it":"Ciao","en":"Hi"},"e":[]}');

        self::assertSame('$', $node->path);
        self::assertSame('x', $node->string('s'));
        self::assertSame('3', $node->string('i'));
        self::assertSame('1.5', $node->string('f'));
        self::assertSame(3, $node->get('i')->asInt());
        self::assertTrue($node->get('b')->asBool());
        self::assertFalse($node->has('n'));
        self::assertFalse($node->has('missing'));
        self::assertNull($node->optional('n'));
        self::assertNull($node->optionalString('missing'));
        self::assertSame('x', $node->optionalString('s'));
        self::assertSame(['it' => 'Ciao', 'en' => 'Hi'], $node->localized('o'));
        self::assertSame([], $node->localized('missing'));
        self::assertSame([], $node->list('missing'));
        self::assertSame([], $node->get('e')->items());
        self::assertSame('$.l[1]', $node->list('l')[1]->path);
        self::assertSame('$.o.en', $node->get('o')->entries()[1][1]->path);
        self::assertSame('en', $node->get('o')->entries()[1][0]);
    }

    public function testNumericKeysStayStringsAndObjectsStayObjects(): void
    {
        $node = JsonNode::decode('{"0":"a","1":"b","0:1":"c"}');

        self::assertSame(['0', '1', '0:1'], array_map(static fn (array $entry): string => $entry[0], $node->entries()));
        self::assertSame('a', $node->string('0'));
    }

    public function testDecodesNullRoot(): void
    {
        $node = JsonNode::decode('null');

        self::assertTrue($node->isNull());
        self::assertFalse($node->has('x'));
    }

    public function testEmptyBodyHasDedicatedMessage(): void
    {
        $this->expectException(ResponseParseException::class);
        $this->expectExceptionMessage('risposta vuota');

        JsonNode::decode(" \n");
    }

    public function testInvalidJson(): void
    {
        $this->expectException(ResponseParseException::class);
        $this->expectExceptionMessage('JSON valido');

        JsonNode::decode('{');
    }

    /**
     * @return iterable<string, array{callable(JsonNode): mixed, string}>
     */
    public static function mismatchProvider(): iterable
    {
        yield 'get mancante' => [static fn (JsonNode $n): JsonNode => $n->get('missing'), '$.missing'];
        yield 'stringa' => [static fn (JsonNode $n): string => $n->string('l'), '$.l'];
        yield 'intero' => [static fn (JsonNode $n): int => $n->get('s')->asInt(), '$.s'];
        yield 'booleano' => [static fn (JsonNode $n): bool => $n->get('s')->asBool(), '$.s'];
        yield 'lista da oggetto' => [static fn (JsonNode $n): array => $n->get('o')->items(), '$.o'];
        yield 'chiave su lista' => [static fn (JsonNode $n): JsonNode => $n->get('l')->get('0'), '$.l.0'];
        yield 'lista da scalare' => [static fn (JsonNode $n): array => $n->get('s')->items(), '$.s'];
        yield 'oggetto da lista' => [static fn (JsonNode $n): array => $n->get('l')->entries(), '$.l'];
        yield 'oggetto da scalare' => [static fn (JsonNode $n): array => $n->get('s')->entries(), '$.s'];
    }

    /**
     * @param callable(JsonNode): mixed $access
     */
    #[DataProvider('mismatchProvider')]
    public function testTypeMismatchReportsPath(callable $access, string $path): void
    {
        $node = JsonNode::decode('{"s":"x","l":[1],"o":{"a":1}}');

        $this->expectException(ResponseParseException::class);
        $this->expectExceptionMessage('"'.$path.'"');

        $access($node);
    }
}
