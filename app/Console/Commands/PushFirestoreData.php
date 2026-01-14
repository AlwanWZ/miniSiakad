<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\FirestoreRestService;

class PushFirestoreData extends Command
{
    protected $signature = 'firebase:push-data {--type=all : Type to push (all, khs, calendar)}';
    protected $description = 'Push sample KHS and Calendar data to Firestore';

    public function handle()
    {
        $this->info('Pushing data to Firestore...');
        $type = $this->option('type');

        if ($type === 'all' || $type === 'khs') {
            $this->pushKhsData();
        }
        if ($type === 'all' || $type === 'calendar') {
            $this->pushCalendarData();
        }

        $this->info('Done!');
    }

    protected function pushKhsData()
    {
        try {
            $service = new FirestoreRestService();
            $result = $service->saveKhs('G6401231001', [
                'nim' => 'G6401231001',
                'name' => 'John Doe',
                'major' => 'Informatika',
                'cumulative_ip' => 3.77,
                'total_credits' => 18
            ]);
            if ($result) {
                $this->info('✅ KHS data saved');
            } else {
                $this->error('❌ KHS save failed');
            }
        } catch (\Exception $e) {
            $this->error('Error: ' . $e->getMessage());
        }
    }

    protected function pushCalendarData()
    {
        try {
            $service = new FirestoreRestService();
            $events = [
                'event_001' => [
                    'id' => 'event_001',
                    'title' => 'Submit Assignment',
                    'date' => '2026-01-05',
                    'time' => '23:59',
                    'type' => 'deadline'
                ],
                'event_002' => [
                    'id' => 'event_002',
                    'title' => 'Class Session',
                    'date' => '2026-01-02',
                    'time' => '10:00',
                    'type' => 'event'
                ]
            ];
            foreach ($events as $id => $data) {
                $result = $service->createCalendarEvent($id, $data);
                if ($result) {
                    $this->info("✅ Event saved: {$data['title']}");
                } else {
                    $this->error("❌ Event failed: {$data['title']}");
                }
            }
        } catch (\Exception $e) {
            $this->error('Error: ' . $e->getMessage());
        }
    }
}
