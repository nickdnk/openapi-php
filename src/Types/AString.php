<?php


namespace nickdnk\OpenAPI\Types;

use JetBrains\PhpStorm\Pure;

class AString extends Base
{

    const string FORMAT_BYTE      = 'byte';
    const string FORMAT_BINARY    = 'binary';
    const string FORMAT_DATE      = 'date';
    const string FORMAT_DATE_TIME = 'date-time';
    const string FORMAT_PASSWORD  = 'password';

    private ?int $maxLength = null, $minLength = null;
    private ?string $pattern = null;

    #[Pure]
    final public static function get(): self
    {

        return new self();
    }

    final public function withMinLength(int $minLength): self
    {

        $this->minLength = $minLength;

        return $this;

    }

    final public function withMaxLength(int $maxLength): self
    {

        $this->maxLength = $maxLength;

        return $this;

    }

    /**
     * @param string|null $example
     */
    #[\Override]
    public function withExample(mixed $example): static
    {

        $this->example = $example === null ? Base::DEFAULT_NULL : $example;

        return $this;
    }

    final public function withPattern(string $pattern): self
    {

        $this->pattern = $pattern;

        return $this;
    }

    #[\Override]
    public function jsonSerialize(): array
    {

        $return = parent::jsonSerialize();

        $return['type'] = 'string';

        if ($this->minLength !== null) {
            $return['minLength'] = $this->minLength;
        }

        if ($this->maxLength !== null) {
            $return['maxLength'] = $this->maxLength;
        }

        if ($this->pattern !== null) {
            $return['pattern'] = $this->pattern;
        }

        return $return;
    }
}