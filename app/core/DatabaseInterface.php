<?php 

namespace App\Core;


/**
 * Interface DatabaseInterface
 * Kontrak untuk kelas Database.
 * 
 * @package App\Core
 */
interface DatabaseInterface {
    public function query(string $query): void;
    public function bind(string $param, $value, ?int $type = null): void;
    public function execute(): bool;
    public function resultSet(): array;
    public function singleSet(): mixed;
    public function rowCount(): int;
}
