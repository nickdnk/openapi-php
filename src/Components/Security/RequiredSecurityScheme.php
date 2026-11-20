<?php


namespace nickdnk\OpenAPI\Components\Security;

use JetBrains\PhpStorm\Pure;

readonly class RequiredSecurityScheme

{

    /** @var string[]|null */
    private ?array $scopes;
    private string $title;

    #[Pure]
    private function __construct(string $title, ?array $scopes)
    {

        $this->title = $title;
        $this->scopes = $scopes;
    }

    /**
     * Returns a requirement for an OAuth SecurityScheme.
     *
     * The scopes should be a simple string array of the required scopes, such as ['scope1', 'scope2...] etc.
     *
     * @param string[] $scopes
     */
    #[Pure]
    public static function forOAuth(string $title, array $scopes): self
    {

        return new self($title, $scopes);
    }

    /**
     * Returns a requirement for a non-OAuth SecurityScheme.
     */
    #[Pure]
    public static function forAny(string $title): self
    {

        return new self($title, null);
    }

    #[Pure]
    public function getTitle(): string
    {

        return $this->title;
    }

    /**
     * @return string[]|null
     */
    #[Pure]
    public function getScopes(): ?array
    {

        return $this->scopes;
    }

    /**
     * Builds one Security Requirement Object: a map of scheme title to its flat list of required scopes (empty for
     * non-OAuth schemes). An array of requirements is an AND-combination and yields a single map holding all of them.
     *
     * @param RequiredSecurityScheme|RequiredSecurityScheme[] $requirement
     *
     * @return array<string, string[]>
     *
     * @internal
     */
    public static function toRequirementObject(RequiredSecurityScheme|array $requirement): array
    {

        $schemes = $requirement instanceof RequiredSecurityScheme ? [$requirement] : $requirement;

        $object = [];

        foreach ($schemes as $scheme) {

            $object[$scheme->getTitle()] = $scheme->getScopes() !== null ? array_values($scheme->getScopes()) : [];

        }

        return $object;
    }

}
