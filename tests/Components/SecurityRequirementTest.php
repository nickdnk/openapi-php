<?php


namespace nickdnk\OpenAPI\Tests\Components;

use nickdnk\OpenAPI\Components\Endpoint;
use nickdnk\OpenAPI\Components\Info;
use nickdnk\OpenAPI\Components\OpenAPI;
use nickdnk\OpenAPI\Components\Response;
use nickdnk\OpenAPI\Components\Security\RequiredSecurityScheme;
use PHPUnit\Framework\TestCase;


class SecurityRequirementTest extends TestCase
{

    private static function endpointSecurity(Endpoint $endpoint): string
    {

        return json_encode($endpoint->jsonSerialize()['security']);
    }

    private static function rootSecurity(OpenAPI $openAPI): string
    {

        return json_encode($openAPI->jsonSerialize()['security']);
    }

    private static function endpoint(): Endpoint
    {

        return Endpoint::get('Secured', 'A secured endpoint.')->withResponses(Response::success());
    }

    private static function root(): OpenAPI
    {

        return new OpenAPI('3.0.3', new Info('Test', '1.0.0'), []);
    }

    public function testEndpointSingleOAuthRequirement()
    {

        $this->assertSame(
            '[{"OAuth2":["read","write"]}]',
            self::endpointSecurity(
                self::endpoint()->withRequiredSecuritySchemes(RequiredSecurityScheme::forOAuth('OAuth2', ['read', 'write']))
            )
        );

    }

    public function testEndpointAndCombinationOAuthWithApiKey()
    {

        $this->assertSame(
            '[{"OAuth2":["read"],"Venue":[]}]',
            self::endpointSecurity(
                self::endpoint()->withRequiredSecuritySchemes(
                    [RequiredSecurityScheme::forOAuth('OAuth2', ['read']), RequiredSecurityScheme::forAny('Venue')]
                )
            )
        );

    }

    public function testEndpointAlternativeRequirements()
    {

        $this->assertSame(
            '[{"OAuth2":["read"],"Venue":[]},{"ApiKey":[]},{"OAuth2":["admin"]}]',
            self::endpointSecurity(
                self::endpoint()
                    ->withRequiredSecuritySchemes(
                        [RequiredSecurityScheme::forOAuth('OAuth2', ['read']), RequiredSecurityScheme::forAny('Venue')]
                    )
                    ->withRequiredSecuritySchemes(RequiredSecurityScheme::forAny('ApiKey'))
                    ->withRequiredSecuritySchemes([RequiredSecurityScheme::forOAuth('OAuth2', ['admin'])])
            )
        );

    }

    public function testEndpointEmptyRequirementRemovesSecurity()
    {

        $this->assertSame('[]', self::endpointSecurity(self::endpoint()->withRequiredSecuritySchemes([])));

    }

    public function testEndpointEmptyRequirementBesideOthersMakesSecurityOptional()
    {

        $this->assertSame(
            '[{"Basic":[]},{}]',
            self::endpointSecurity(
                self::endpoint()
                    ->withRequiredSecuritySchemes(RequiredSecurityScheme::forAny('Basic'))
                    ->withRequiredSecuritySchemes([])
            )
        );

    }

    public function testRootSingleOAuthRequirement()
    {

        $openAPI = self::root();
        $openAPI->addRequiredSecuritySchemes(RequiredSecurityScheme::forOAuth('OAuth2', ['read']));

        $this->assertSame('[{"OAuth2":["read"]}]', self::rootSecurity($openAPI));

    }

    public function testRootAndCombinationOAuthWithApiKey()
    {

        $openAPI = self::root();
        $openAPI->addRequiredSecuritySchemes(
            [RequiredSecurityScheme::forOAuth('OAuth2', ['read', 'write']), RequiredSecurityScheme::forAny('Venue')]
        );

        $this->assertSame('[{"OAuth2":["read","write"],"Venue":[]}]', self::rootSecurity($openAPI));

    }

    public function testRootAlternativeRequirements()
    {

        $openAPI = new OpenAPI(
            '3.0.3', new Info('Test', '1.0.0'), [], null, [RequiredSecurityScheme::forAny('ApiKey')]
        );
        $openAPI->addRequiredSecuritySchemes(
            [RequiredSecurityScheme::forOAuth('OAuth2', ['read']), RequiredSecurityScheme::forAny('Venue')]
        );
        $openAPI->addRequiredSecuritySchemes(RequiredSecurityScheme::forOAuth('OAuth2', ['admin']));

        $this->assertSame(
            '[{"ApiKey":[]},{"OAuth2":["read"],"Venue":[]},{"OAuth2":["admin"]}]',
            self::rootSecurity($openAPI)
        );

    }

}
