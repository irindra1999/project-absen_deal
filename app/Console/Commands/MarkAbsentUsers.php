<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Attendance;
use Carbon\Carbon;

class MarkAbsentUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'attendance:mark-absent {date?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Mark users as absent if they did not check-in for a specific date';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Gunakan tanggal yang diberikan atau kemarin sebagai default
        $date = $this->argument('date') ? Carbon::parse($this->argument('date'))->toDateString() : Carbon::yesterday()->toDateString();
        
        $this->info("Marking absent users for date: {$date}");
        
        // Ambil semua user
        $users = User::all();
        $absentCount = 0;
        
        foreach ($users as $user) {
            // Cek apakah user sudah ada data absensi untuk tanggal tersebut
            $attendance = Attendance::where('user_id', $user->id)
                ->where('date', $date)
                ->first();
            
            // Jika tidak ada data absensi, buat dengan status absent
            if (!$attendance) {
                Attendance::create([
                    'user_id' => $user->id,
                    'date' => $date,
                    'keterangan' => 'absent',
                    'latitude' => null,
                    'longitude' => null,
                    'distance' => null,
                    'check_in' => null,
                    'check_out' => null,
                ]);
                
                $absentCount++;
                $this->line("Marked {$user->name} as absent for {$date}");
            }
        }
        
        $this->info("Completed! Marked {$absentCount} users as absent.");
        
        return Command::SUCCESS;
    }
}
