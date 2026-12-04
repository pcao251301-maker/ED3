<?php
final class ModuleRecord
{
    public function __construct(private array $values = []) {}
    public function get(string $field): mixed { return $this->values[$field] ?? ''; }
    public function id(): int { return (int)($this->values['id'] ?? 0); }
    public function values(): array { return $this->values; }
}
