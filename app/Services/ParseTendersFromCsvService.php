<?php

namespace App\Services;

use App\Enums\TenderStatus;
use Carbon\Carbon;
use Exception;
use SplFileObject;

class ParseTendersFromCsvService
{
    private string $file_path;
    private array $errors;

    public function __construct(string $file_path)
    {
        $this->file_path = $file_path;
        $this->errors = [];
    }

    public function parseRows(callable $handler){
        foreach ($this->getRows() as $index => $row){
            try {
                if (!$row) continue;
                $handler($this->validateRowData($row), $index);
            } catch (Exception $e)
            {
                $this->errors[] = "Строка $index: ".  $e->getMessage();
            }
        }
    }
    private function getRows(): iterable
    {
        $file = new SplFileObject($this->file_path);
        $file->setFlags(SplFileObject::READ_CSV|SplFileObject::SKIP_EMPTY|SplFileObject::DROP_NEW_LINE);

        foreach ($file as $index => $row) {
            yield $index + 1 => $row;
        }
    }
    private function validateRowData(array $row): array
    {
        if (!($row[0] && $row[1] && $row[2] && $row[3] && $row[4])) {
            throw new Exception('Одно из значений пустое');
        }
        if (count($row) !== 5) {
            throw new Exception('Количество полей не совпадает');
        }
        if (!is_numeric($row[0])){
            throw new Exception('id - не число');
        }
        $updated_at = Carbon::createFromFormat('d.m.Y H:i:s', $row[4]);
        return [
            'id' => $row[0],
            'number' => $row[1],
            'status' => TenderStatus::parseFromString($row[2]),
            'name' => $row[3],
            'created_at' => $updated_at,
            'updated_at' => $updated_at,
        ];
    }

    public function getErrors(): array
    {
        return $this->errors;
    }

    public function countRows(): int
    {
        $file = new SplFileObject($this->file_path, 'r');
        $file->seek(PHP_INT_MAX);
        return $file->key();
    }

}
