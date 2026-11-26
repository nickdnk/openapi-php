<?php


namespace nickdnk\OpenAPI\Components;

use InvalidArgumentException;
use JetBrains\PhpStorm\Pure;
use JsonSerializable;
use nickdnk\OpenAPI\Components\Security\RequiredSecurityScheme;
use nickdnk\OpenAPI\OpenAPIDocument;
use nickdnk\OpenAPI\Types\Base;

class Endpoint implements JsonSerializable
{

    const string GET    = 'get';
    const string POST   = 'post';
    const string PUT    = 'put';
    const string DELETE = 'delete';
    const string PATCH  = 'patch';

    const string CONTENT_TYPE_APPLICATION_JSON                  = 'application/json';
    const string CONTENT_TYPE_APPLICATION_X_WWW_FORM_URLENCODED = 'application/x-www-form-urlencoded';

    /**
     * @var Response[]
     */
    private array $responses;

    /** @var Base[]|null $requestBodies */
    private ?array $requestBodies;

    /**
     * @var Parameter[]|null
     */
    private ?array $parameters;

    /**
     * @var array<RequiredSecurityScheme|RequiredSecurityScheme[]>|null
     */
    private ?array $requiredSecuritySchemes;

    private ?string $tag;
    private readonly string $httpMethod, $summary, $description;
    private bool $deprecated;

    /** @var CodeSample[] */
    private array $codeSamples = [];

    #[Pure]
    private function __construct(string $httpMethod, string $summary, string $description
    )
    {

        $this->requiredSecuritySchemes = null;
        $this->requestBodies = null;
        $this->tag = null;
        $this->summary = $summary;
        $this->description = $description;
        $this->responses = [];
        $this->parameters = null;
        $this->httpMethod = $httpMethod;
        $this->deprecated = false;

    }

    #[Pure]
    final public static function get(string $andSummary, string $description): self
    {

        return new self(
            self::GET, $andSummary, $description
        );
    }

    #[Pure]
    final public static function post(string $andSummary, string $description): self
    {

        return new self(
            self::POST, $andSummary, $description
        );
    }

    #[Pure]
    final public static function put(string $andSummary, string $description): self
    {

        return new self(
            self::PUT, $andSummary, $description
        );
    }

    #[Pure]
    final public static function delete(string $andSummary, string $description): self
    {

        return new self(
            self::DELETE, $andSummary, $description
        );
    }

    #[Pure]
    final public static function patch(string $andSummary, string $description): self
    {

        return new self(
            self::PATCH, $andSummary, $description
        );
    }

    public function deprecated(): self
    {

        $this->deprecated = true;

        return $this;
    }

    public function withResponses(Response ...$response): self
    {

        $this->responses = $response;

        return $this;

    }

    public function withParameters(Parameter ...$parameter): self
    {

        $this->parameters = $parameter;

        return $this;

    }

    /**
     * Code samples of the operation, emitted as the `x-codeSamples` extension, in the order given.
     */
    public function withCodeSamples(CodeSample ...$codeSamples): self
    {

        $this->codeSamples = $codeSamples;

        return $this;

    }

    /**
     * Adds a requirement for a SecurityScheme to an endpoint. If this method is called multiple times for the same
     * endpoint, the schemes will be added as OR requirements. To add multiple schemes to be validated as AND, pass
     * an array of requirements and call the method once instead.
     *
     * To explicitly remove all requirements from an endpoint simply pass an empty array to this method.
     *
     * @param RequiredSecurityScheme[]|RequiredSecurityScheme $securityScheme
     */
    public function withRequiredSecuritySchemes(array|RequiredSecurityScheme $securityScheme): self
    {

        if ($this->requiredSecuritySchemes === null) {
            $this->requiredSecuritySchemes = [];
        }

        $this->requiredSecuritySchemes[] = $securityScheme;

        return $this;

    }

    public function setTag(string $tag): void
    {

        $this->tag = $tag;
    }

    public function withRequestBodyFromDocument(Base $class, string $contentType = self::CONTENT_TYPE_APPLICATION_JSON): self
    {

        if ($this->httpMethod === Endpoint::GET) {
            throw new InvalidArgumentException('Passed request body entity ' . $class::class . ' to GET endpoint.');
        }

        if ($this->requestBodies === null) {
            $this->requestBodies = [];
        }

        if (!isset($this->requestBodies[$contentType])) {
            $this->requestBodies[$contentType] = [];
        }

        $this->requestBodies[$contentType][] = $class;

        return $this;

    }

    public function withRequestBodyFromEntity(string $class, string $contentType = self::CONTENT_TYPE_APPLICATION_JSON): self
    {

        /**
         * @var $class OpenAPIDocument
         */
        return $this->withRequestBodyFromDocument(
            $class::getOpenAPISpec($this->httpMethod),
            $contentType
        );

    }

    #[Pure]
    final public function getHttpMethod(): string
    {

        return $this->httpMethod;
    }

    /**
     * @return Response[]
     */
    #[Pure]
    final public function getResponses(): array
    {

        return $this->responses;
    }

    #[\Override]
    public function jsonSerialize(): array
    {

        $return = [
            'tags'        => [$this->tag],
            'summary'     => $this->summary,
            'operationId' => strtolower(
                    str_replace(
                        ' ',
                        '',
                        $this->tag ?? ''
                    )
                ) . '-' . lcfirst(
                    ucwords(
                        preg_replace(
                            '/[^[A-Za-z]+/',
                            '',
                            $this->summary
                        )
                    )
                ),
            'description' => $this->description,
        ];

        if ($this->deprecated) {
            $return['deprecated'] = true;
        }

        if ($this->requiredSecuritySchemes !== null) {

            $return['security'] = [];

            $hasRequirement = (bool)array_filter(
                $this->requiredSecuritySchemes,
                static fn(array|RequiredSecurityScheme $value): bool => !is_array($value) || $value
            );

            foreach ($this->requiredSecuritySchemes as $value) {

                if (is_array($value) && !$value) {
                    /*
                     * Alone, an empty array means no security: `security: []`. Beside other requirements it is the
                     * empty Security Requirement Object `{}`, which makes them optional.
                     */
                    if ($hasRequirement) {
                        $return['security'][] = new \stdClass();
                    }
                    continue;
                }

                $return['security'][] = RequiredSecurityScheme::toRequirementObject($value);

            }

        }

        /**
         * As some endpoints have more than one response with the same HTTP code, we'll have to loop the responses and map out all the HTTP
         * codes used. Once that's done we can decide if the key (HTTP code) occurs more than once and should have an array of values
         * (responses) or just a single response.
         */
        $responseKeys = [];

        foreach ($this->responses as $response) {

            $responseKeys[$response->getHttpCode()][] = $response;

        }

        foreach ($responseKeys as $httpCode => $responses) {

            /** @var Response[] $responses */

            $objectInHttpCode = [
                'description' => Response::mapHttpCode($httpCode),
            ];

            $schemas = [];

            foreach ($responses as $response) {

                if ($response->getSchema() !== null) {

                    $schemas[] = $response->getSchema();

                }

                if ($response->getHeaders() !== null) {

                    $objectInHttpCode['headers'] = [];

                    foreach ($response->getHeaders() as $header) {

                        /** @var Header $header */
                        $objectInHttpCode['headers'][$header->getHeader()] = $header;

                    }

                }
            }

            if (count($schemas) > 0) {

                $objectInHttpCode['content'] = [
                    'application/json' => [
                        'schema' => count($schemas) > 1 ? ['oneOf' => $schemas] : $schemas[0]
                    ]
                ];

            }

            $return['responses'][(string)$httpCode] = $objectInHttpCode;

        }

        if ($this->requestBodies) {

            $return['requestBody'] = [
                'required' => true,
                'content'  => []
            ];

            $contentTypes = [];
            foreach ($this->requestBodies as $contentType => $requestBodies) {
                if (!isset($contentTypes[$contentType])) {
                    $contentTypes[$contentType] = [];
                }
                foreach ($requestBodies as $requestBody) {
                    $contentTypes[$contentType][] = $requestBody;
                }
            }

            foreach ($contentTypes as $contentType => $bodies) {

                $return['requestBody']['content'][$contentType] = [
                    'schema' => count($bodies) > 1 ? [
                        'oneOf' => $bodies
                    ] : $bodies[0]
                ];

            }

        }

        if ($this->parameters) {

            $return['parameters'] = $this->parameters;

        }

        if ($this->codeSamples) {

            $return['x-codeSamples'] = $this->codeSamples;

        }

        return $return;

    }
}
