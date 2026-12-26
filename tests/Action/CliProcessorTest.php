<?php
/*
 * Fusio - Self-Hosted API Management for Builders.
 * For the current version and information visit <https://www.fusio-project.org/>
 *
 * Copyright (c) Christoph Kappestein <christoph.kappestein@gmail.com>
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *     http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */

namespace Fusio\Adapter\Cli\Tests\Action;

use Fusio\Adapter\Cli\Action\CliProcessor;
use Fusio\Engine\RequestInterface;
use PHPUnit\Framework\TestCase;

/**
 * CliProcessorTest
 *
 * @author  Christoph Kappestein <christoph.kappestein@gmail.com>
 * @license http://www.apache.org/licenses/LICENSE-2.0
 * @link    https://fusio-project.org
 */
class CliProcessorTest extends TestCase
{
    public function testRequestArgumentsArePrefixed(): void
    {
        $env = $this->getEnvVariables(['foo' => 'bar', 'path' => 'baz', 'my-list' => ['a', 'b']], null);

        $this->assertSame(['PARAM_FOO' => 'bar', 'PARAM_PATH' => 'baz', 'PARAM_MY_LIST' => 'a, b'], $env);
    }

    public function testConfiguredVariablesAreNotPrefixed(): void
    {
        $env = $this->getEnvVariables(['path' => 'request'], 'PATH=config');

        $this->assertSame(['PARAM_PATH' => 'request', 'PATH' => 'config'], $env);
    }

    /**
     * @param array<string, mixed> $arguments
     * @return array<string, scalar>
     */
    private function getEnvVariables(array $arguments, ?string $userEnv): array
    {
        $request = $this->createStub(RequestInterface::class);
        $request->method('getArguments')->willReturn($arguments);

        $action = (new \ReflectionClass(CliProcessor::class))->newInstanceWithoutConstructor();

        /** @var array<string, scalar> $result */
        $result = (new \ReflectionMethod($action, 'getEnvVariables'))->invoke($action, $request, $userEnv);

        return $result;
    }
}
