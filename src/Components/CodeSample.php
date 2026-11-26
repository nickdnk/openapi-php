<?php


namespace nickdnk\OpenAPI\Components;

use JetBrains\PhpStorm\Pure;
use JsonSerializable;

/**
 * A code sample of an operation, as the `x-codeSamples` extension that Redoc and other renderers show in a tab per
 * language.
 */
readonly class CodeSample implements JsonSerializable
{

    /**
     * @param string      $lang   The language, which picks the syntax highlighting (e.g. `curl`, `PHP`, `Python`).
     * @param string      $source The code.
     * @param string|null $label  The tab's label, when other than `$lang`; samples sharing a language need one each.
     */
    #[Pure]
    public function __construct(
        private string $lang,
        private string $source,
        private ?string $label = null
    )
    {

    }

    #[\Override]
    public function jsonSerialize(): array
    {

        $return = ['lang' => $this->lang];

        if ($this->label !== null) {
            $return['label'] = $this->label;
        }

        $return['source'] = $this->source;

        return $return;
    }
}
