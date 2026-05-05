<?php
declare(strict_types=1);

abstract class MiddlewareBasic
{
    abstract public function handle(Request $request): void;
}