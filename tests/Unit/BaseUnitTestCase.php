<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase as PHPUnitTestCase;

/**
 * Testes unitários puros (sem Application Laravel).
 *
 * Convenção: para cada classe em app/, crie um teste em tests/Unit espelhando o caminho,
 * ex.: app/Services/FooService.php → tests/Unit/Services/FooServiceTest.php
 */
abstract class BaseUnitTestCase extends PHPUnitTestCase
{
}
