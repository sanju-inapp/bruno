<?php

namespace Optimus\Bruno\Tests;

use PHPUnit\Framework\TestCase;
use Optimus\Bruno\EloquentBuilderTrait;
use Optimus\Bruno\LaravelController;

class BasicTest extends TestCase
{
    public function test_eloquent_builder_trait_exists()
    {
        $this->assertTrue(trait_exists(EloquentBuilderTrait::class));
    }

    public function test_laravel_controller_exists()
    {
        $this->assertTrue(class_exists(LaravelController::class));
    }

    public function test_eloquent_builder_trait_has_apply_resource_options_method()
    {
        $reflection = new \ReflectionClass(EloquentBuilderTrait::class);
        $this->assertTrue($reflection->hasMethod('applyResourceOptions'));
    }

    public function test_laravel_controller_has_parse_resource_options_method()
    {
        $reflection = new \ReflectionClass(LaravelController::class);
        $this->assertTrue($reflection->hasMethod('parseResourceOptions'));
    }
}
