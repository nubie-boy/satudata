<?php

namespace App\Console;

use App\Models\SipdBidangUrusan;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        //
    ];

    protected function scheduleTimezone()
    {
        return 'Asia/Makassar';
    }

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // $schedule->command('inspire')->hourly();
        $schedule->call(function () {

            // TARIK DATA BIDANG URUSAN DARI API SIPD TAHUN 2022
            $response = Http::accept('application/json')->withToken('414ec98afb50e1df57583326e1cecb8a')
                    ->get("https://sipd.go.id/ewalidata/serv/get_dssd_final?kodepemda=6371&tahun=2022")
                    ->collect();

            if ($response) {
                SipdBidangUrusan::truncate();

                foreach ($response as $item) {
                    $data[] = $item['kodebidang']."-".$item['uraibidang'];
                }

                $unique = array_unique($data);

                foreach ($unique as $row) {
                    $explode = explode('-', $row);
                    $data_explode[] = $explode;
                }

                foreach ($data_explode as $val) {
                    $post = new SipdBidangUrusan;
                    $post->kodebidang = $val[0];
                    $post->uraibidang = $val[1];
                    $post->save();
                }
            }
            // INI TES SAJA
            // $str  = Str::random(10);
            // $str2 = Str::random(10);

            // $data = new SipdBidangUrusan;
            // $data->kodebidang = $str;
            // $data->uraibidang = $str2;
            // $data->save();

        })->weekly()->mondays()->at('00:00');
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
