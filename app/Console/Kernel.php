<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * 
     *
     * @var array
     */
    protected $commands = [
        \App\Console\Commands\GenerateMonthlyInvoices::class,
    ];

    /**
     * 
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
       
        $schedule->command('invoices:generate-monthly')
            ->monthlyOn(1, '00:00') 
            ->timezone('Asia/Riyadh')
            ->description('إنشاء فواتير شهرية تلقائية للعقود النشطة')
            ->emailOutputOnFailure('your-email@example.com'); 
        
    }

    /**
     * 
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');
        require base_path('routes/console.php');
    }
    
}