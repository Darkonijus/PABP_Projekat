<?php

interface CrudInterfejs
{
    public function create(array $podaci): bool;
    public function read(?int $id = null): array;
    public function update(int $id, array $podaci): bool;
    public function delete(int $id): bool;
}
