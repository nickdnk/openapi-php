<?php


namespace nickdnk\OpenAPI\Types;

use JetBrains\PhpStorm\Pure;

class AnInteger extends Base
{

    const string FORMAT_INT_32 = 'int32';
    const string FORMAT_INT_64 = 'int64';

    private ?int $minValue = null, $maxValue = null;

    #[Pure]
    final public static function get(): self
    {

        return new self();
    }

    final public function withMinimum(int $minValue): self
    {

        $this->minValue = $minValue;

        return $this;

    }

    final public function withMaximum(int $maxValue): self
    {

        $this->maxValue = $maxValue;

        return $this;

    }

    #[\Override]
    public function withExample(mixed $example): static
    {

        $this->example = $example === null ? Base::DEFAULT_NULL : $example;

        return $this;
    }

    #[\Override]
    public function jsonSerialize(): array
    {

        $return = parent::jsonSerialize();

        $return['type'] = 'integer';

        if ($this->minValue !== null) {
            $return['minimum'] = $this->minValue;
        }

        if ($this->maxValue !== null) {
            $return['maximum'] = $this->maxValue;
        }

        return $return;

    }
}