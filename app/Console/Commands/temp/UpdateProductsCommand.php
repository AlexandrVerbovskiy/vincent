<?php

namespace App\Console\Commands\temp;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class UpdateProductsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:update-products-command';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS = 0');
        DB::table('products')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS = 1');

        exec('php artisan db:seed --class=TypeOfCommoditiesSeeder');
        exec('php artisan db:seed --class=ProductsSeeder');
    }
}
