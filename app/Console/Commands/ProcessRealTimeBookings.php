<?php

namespace App\Console\Commands;

use App\Services\RealTimeBookingService;
use Illuminate\Console\Command;

class ProcessRealTimeBookings extends Command
{
    protected $signature = 'bookings:process-realtime';
    protected $description = 'Process expired online statuses and booking requests';

    protected $bookingService;

    public function __construct(RealTimeBookingService $bookingService)
    {
        parent::__construct();
        $this->bookingService = $bookingService;
    }

    public function handle()
    {
        $this->info('Processing real-time bookings...');

        // Clean up expired online statuses
        $expiredOnline = $this->bookingService->cleanupExpiredOnlineStatuses();
        $this->info("Cleaned up {$expiredOnline} expired online statuses");

        // Process expired booking requests
        $expiredBookings = $this->bookingService->processExpiredBookings();
        $this->info("Processed {$expiredBookings} expired booking requests");

        $this->info('Done!');
        return 0;
    }
}
