<?php

namespace Honeybadger\Tests;

use PHPUnit\Framework\TestCase;
use Honeybadger\Tests\Fixtures\FiltersDataFixture;

class FiltersDataTest extends TestCase
{
    /** @test */
    public function it_will_filter_data()
    {
        $this->assertEquals(
            '[FILTERED]',
            (new FiltersDataFixture(['foo' => 'bar']))
                ->filterKeys(['foo'])
                ->data()['foo']
        );
    }

    /** @test */
    public function it_will_not_filter_index_arrays()
    {
        $this->assertEquals(
            ['bar' => ['baz']],
            (new FiltersDataFixture(['bar' => ['baz']]))
                ->filterKeys(['foo'])
                ->data()
        );
    }

    /** @test */
    public function it_will_not_filter_scalar_values_of_index_arrays()
    {
        $this->assertEquals(
            ['bar' => ['password', 'baz'], 'qux' => [0, 1]],
            (new FiltersDataFixture(['bar' => ['password', 'baz'], 'qux' => [0, 1]]))
                ->filterKeys(['password', '0'])
                ->data()
        );
    }

    /** @test */
    public function it_will_filter_associative_arrays_inside_index_arrays()
    {
        $filteredData = (new FiltersDataFixture([
            'users' => [
                ['name' => 'a', 'password' => 'secret'],
                ['name' => 'b', 'password' => 'hunter2'],
            ],
        ]))
            ->filterKeys(['password'])
            ->data();

        $this->assertEquals([
            'users' => [
                ['name' => 'a', 'password' => '[FILTERED]'],
                ['name' => 'b', 'password' => '[FILTERED]'],
            ],
        ], $filteredData);
    }

    /** @test */
    public function it_will_filter_digit_only_keys_of_associative_arrays()
    {
        $data = json_decode('{"fields":{"label":"a","42":"sample"}}', true);

        $this->assertEquals(
            ['fields' => ['label' => 'a', 42 => '[FILTERED]']],
            (new FiltersDataFixture($data))
                ->filterKeys(['42'])
                ->data()
        );
    }

    /** @test */
    public function it_will_filter_data_recursivly()
    {
        $filteredData = (new FiltersDataFixture(['foo' => ['bar' => 'baz']]))
            ->filterKeys(['bar'])
            ->data();

        $this->assertEquals(['foo' => ['bar' => '[FILTERED]']], $filteredData);
    }
}
