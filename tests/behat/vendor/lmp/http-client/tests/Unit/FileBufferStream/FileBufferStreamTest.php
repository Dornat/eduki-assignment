<?php
declare(strict_types=1);

namespace LMP\HttpClient\Tests\Unit\FileBufferStream;

use \InvalidArgumentException;
use \RuntimeException;
use LMP\HttpClient\FileBufferStream;
use PHPUnit\Framework\TestCase;

class FileBufferStreamTest extends TestCase
{
    public function testConstructor(): void
    {
        $stream = new FileBufferStream('content', ['uri' => 'path/to/file']);
        self::assertInstanceOf(FileBufferStream::class, $stream);
    }

    public function testConstructorThrowsExceptionWithoutUri(): void
    {
        self::expectException(InvalidArgumentException::class);
        new FileBufferStream('content', []);
    }

    public function testWriteAndRead(): void
    {
        $initialContent = 'Hello, world!';
        $additionalContent = ' More text';
        $stream = new FileBufferStream($initialContent, ['uri' => 'path/to/file']);

        $stream->write($additionalContent);

        self::assertEquals($initialContent . $additionalContent, (string)$stream);
    }

    public function testMetadata(): void
    {
        $metadata = ['uri' => 'path/to/file'];
        $stream = new FileBufferStream('content', $metadata);

        self::assertEquals($metadata, $stream->getMetadata());
        self::assertEquals('path/to/file', $stream->getMetadata('uri'));
        self::assertNull($stream->getMetadata('nonexistent'));
    }

    public function testStreamMethods(): void
    {
        $content = 'content';
        $stream = new FileBufferStream($content, ['uri' => 'path/to/file']);

        self::assertEquals(\strlen($content), $stream->getSize());
        self::assertEquals($content, (string)$stream);
        self::assertTrue($stream->isWritable());
        self::assertTrue($stream->isReadable());
        self::assertTrue($stream->eof());
    }

    public function testDetach(): void
    {
        $stream = new FileBufferStream('content', ['uri' => 'path/to/file']);
        $stream->detach();

        self::assertEquals('', (string)$stream);
    }

    public function testClose(): void
    {
        $stream = new FileBufferStream('content', ['uri' => 'path/to/file']);
        $stream->close();
        $additionalContent = 'additional content';
        $stream->write($additionalContent);

        self::assertEquals($additionalContent, (string)$stream);
    }

    public function testGetContents(): void
    {
        $content = 'Test content for the stream';
        $stream = new FileBufferStream($content, ['uri' => 'path/to/file']);

        self::assertEquals($content, $stream->getContents());
        self::assertEquals('', $stream->getContents());
    }

    public function testRead(): void
    {
        $content = 'Test content for the stream';
        $stream = new FileBufferStream($content, ['uri' => 'path/to/file']);

        $readLength = 4;
        $readContent = $stream->read($readLength);

        self::assertEquals(\substr($content, 0, $readLength), $readContent);
        self::assertEquals(\substr($content, $readLength), $stream->getContents());
    }

    public function testRewind(): void
    {
        $stream = new FileBufferStream('content', ['uri' => 'path/to/file']);

        self::expectException(RuntimeException::class);
        $stream->rewind();
    }

    public function testSeek(): void
    {
        $stream = new FileBufferStream('content', ['uri' => 'path/to/file']);

        self::expectException(RuntimeException::class);
        $stream->seek(0);
    }

    public function testTell(): void
    {
        $stream = new FileBufferStream('content', ['uri' => 'path/to/file']);

        self::expectException(RuntimeException::class);
        $stream->tell();
    }
}
