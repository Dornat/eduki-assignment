<?php
declare(strict_types=1);

namespace LMP\HttpClient;

use \InvalidArgumentException;
use GuzzleHttp\Psr7\BufferStream;
use Psr\Http\Message\StreamInterface;

class FileBufferStream implements StreamInterface
{
    protected BufferStream $stream;

    protected array $metadata;

    public function __construct(string $content, array $metadata)
    {
        if (!isset($metadata['uri'])) {
            throw new InvalidArgumentException('Metadata for FileBufferStream must contain uri');
        }
        $this->stream = new BufferStream();
        $this->stream->write($content);
        $this->metadata = $metadata;
    }

    public function __toString()
    {
        return $this->stream->__toString();
    }

    public function close()
    {
        $this->stream->close();
    }

    public function detach()
    {
        return $this->stream->detach();
    }

    public function getSize()
    {
        return $this->stream->getSize();
    }

    public function tell()
    {
        return $this->stream->tell();
    }

    public function eof()
    {
        return $this->stream->eof();
    }

    public function isSeekable()
    {
        return $this->stream->isSeekable();
    }

    public function seek($offset, $whence = \SEEK_SET)
    {
        $this->stream->seek($offset, $whence);
    }

    public function rewind()
    {
        $this->stream->rewind();
    }

    public function isWritable()
    {
        return $this->stream->isWritable();
    }

    public function write($string)
    {
        return $this->stream->write($string);
    }

    public function isReadable()
    {
        return $this->stream->isReadable();
    }

    public function read($length)
    {
        return $this->stream->read($length);
    }

    public function getContents()
    {
        return $this->stream->getContents();
    }

    public function getMetadata($key = null)
    {
        if (null === $key) {
            return $this->metadata;
        }

        return $this->metadata[$key] ?? $this->stream->getMetadata($key);
    }
}
