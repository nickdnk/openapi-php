<?php


namespace nickdnk\OpenAPI\Components;

use JetBrains\PhpStorm\Pure;
use JsonSerializable;
use nickdnk\OpenAPI\Types\Base;

class Parameter implements JsonSerializable
{

    const string TYPE_PATH   = 'path';
    const string TYPE_QUERY  = 'query';
    const string TYPE_HEADER = 'header';
    const string TYPE_COOKIE = 'cookie';

    private readonly Base $schema;
    private readonly bool $isRequired;
    private readonly string $description, $type, $name;

    #[Pure]
    private function __construct(string $name, string $type, string $description, bool $isRequired, Base $schema)
    {

        $this->name = $name;
        $this->type = $type;
        $this->description = $description;
        $this->isRequired = $isRequired;
        $this->schema = $schema;
    }

    #[Pure]
    final public static function query(string $name, string $description, Base $schema, bool $isRequired = false): self
    {

        return new self(
            $name, Parameter::TYPE_QUERY, $description, $isRequired, $schema
        );

    }

    #[Pure]
    final public static function path(string $name, string $description, Base $schema): self
    {

        return new self(
            $name, Parameter::TYPE_PATH, $description, true, $schema
        );
    }

    /**
     * A request header parameter. Per the OpenAPI specification, header parameters named Accept, Content-Type or
     * Authorization are ignored by tooling; describe those through the request body or a SecurityScheme instead.
     */
    #[Pure]
    final public static function header(string $name, string $description, Base $schema, bool $isRequired = false): self
    {

        return new self(
            $name, Parameter::TYPE_HEADER, $description, $isRequired, $schema
        );
    }

    #[Pure]
    final public static function cookie(string $name, string $description, Base $schema, bool $isRequired = false): self
    {

        return new self(
            $name, Parameter::TYPE_COOKIE, $description, $isRequired, $schema
        );
    }

    #[\Override]
    public function jsonSerialize(): array
    {

        $return = [
            'name'        => $this->name,
            'in'          => $this->type,
            'description' => $this->description,
            'schema'      => $this->schema
        ];

        if ($this->isRequired) {
            $return['required'] = true;
        }

        return $return;
    }
}
