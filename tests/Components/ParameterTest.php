<?php


namespace nickdnk\OpenAPI\Tests\Components;

use nickdnk\OpenAPI\Components\Parameter;
use nickdnk\OpenAPI\Types\AString;
use PHPUnit\Framework\TestCase;


class ParameterTest extends TestCase
{

    public function testQuery()
    {

        $this->assertSame(
            '{"name":"q","in":"query","description":"Search term.","schema":{"type":"string"}}',
            json_encode(Parameter::query('q', 'Search term.', AString::get()))
        );

    }

    public function testPathIsAlwaysRequired()
    {

        $this->assertSame(
            '{"name":"id","in":"path","description":"Resource id.","schema":{"type":"string"},"required":true}',
            json_encode(Parameter::path('id', 'Resource id.', AString::get()))
        );

    }

    public function testHeader()
    {

        $this->assertSame(
            '{"name":"X-Venue-Id","in":"header","description":"The venue to act on.","schema":{"type":"string"}}',
            json_encode(Parameter::header('X-Venue-Id', 'The venue to act on.', AString::get()))
        );

    }

    public function testRequiredHeader()
    {

        $this->assertSame(
            '{"name":"X-Venue-Id","in":"header","description":"The venue to act on.","schema":{"type":"string"},"required":true}',
            json_encode(Parameter::header('X-Venue-Id', 'The venue to act on.', AString::get(), true))
        );

    }

    public function testCookie()
    {

        $this->assertSame(
            '{"name":"session","in":"cookie","description":"Session cookie.","schema":{"type":"string"},"required":true}',
            json_encode(Parameter::cookie('session', 'Session cookie.', AString::get(), true))
        );

    }

}
