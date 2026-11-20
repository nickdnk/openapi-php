<?php


namespace nickdnk\OpenAPI\Components;

use JetBrains\PhpStorm\Pure;
use JsonSerializable;
use nickdnk\OpenAPI\Types\Base;

readonly class Header implements JsonSerializable
{

    const string LOCATION = 'Location';

    private string $description, $header;
    private Base $value;

    #[Pure]
    public function __construct(string $header, string $description, Base $value)
    {

        $this->header = $header;
        $this->value = $value;
        $this->description = $description;
    }

    #[Pure]
    public function getHeader(): string
    {

        return $this->header;
    }

    #[\Override]
    public function jsonSerialize(): array
    {

        return [
            'schema'      => $this->value,
            'description' => $this->description
        ];
    }
}