<?php
namespace App\Contracts;

interface EngineInterface
{
    public function getCode(): string;
    public function getHealth(): array;
    public function ping(): array;
    public function isEnabled(): bool;
}
