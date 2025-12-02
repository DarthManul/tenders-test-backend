<?php

namespace App\Console\Commands;

use App\Repositories\TenderRepository;
use App\Services\ParseTendersFromCsvService;
use Illuminate\Console\Command;

class seedTendersFromCsv extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:seed-tenders-from-csv {path}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Добавляет файлы в базу данных';

    private TenderRepository $tenderRepository;
    private ParseTendersFromCsvService $parseTendersFromCsvService;

    public function __construct()
    {
        $this->tenderRepository = app(TenderRepository::class);

        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $path = $this->argument('path');

        if (!file_exists($path)) {
            $this->error('Файл не найден');
        } else
        {
            $this->parseTendersFromCsvService = new ParseTendersFromCsvService($path);
            $count = $this->parseTendersFromCsvService->countRows();
            $bar = $this->output->createProgressBar($count);
            $bar->start();

            $this->parseTendersFromCsvService->parseRows(function ($row) use ($bar) {

                $this->tenderRepository->store($row, false);
                $bar->advance();
            });
            $bar->finish();

            foreach ($this->parseTendersFromCsvService->getErrors() as $error) {
                $this->error($error);
            }
            $this->info("Парсинг завершён");
        }


    }
}
