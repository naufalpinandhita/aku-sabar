<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Queue;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class QueueController extends Controller
{
    public function index(){
        return view('home');
    }

    public function getQueues(){
        $current = Queue::where('status', 'serving')->first();
        $queues = Queue::orderBy('queue_number', 'asc')->get();

        return response()->json([
            'current' => $current,
            'queues' => $queues,
        ]);
    }

    public function next(){
        $message = null;

        DB::transaction(function () use (&$message){
            $current = Queue::where('status', 'serving')->first();
            if ($current) {
                $current->update(['status' => 'completed']);
            }

            $nextQueue = Queue::where('status', 'waiting')
                ->orderBy('queue_number', 'asc')
                ->first();

            if ($nextQueue){
                $nextQueue->update([
                    'status' => 'serving',
                    'admin_id' => Auth::id(),
                    'called_at' => now(),
                ]);
            } else {
                $message = 'Antrian sudah habis. Silahkan istirahat sebentar dan tunggu antrian berikutnya.';
            }
        });

        return redirect()->route('admin.dashboard')->with('info', $message);
    }

    public function prev()
    {
        $message = null;

        DB::transaction(function () use (&$message){
            $prevQueue = Queue::where('status', 'completed')
                ->orderBy('queue_number', 'desc')
                ->first();

            if (!$prevQueue) {
                $message = 'Sudah berada di antrian terbaru.';
                return;
            }

            $current = Queue::where('status', 'serving')->first();
            if ($current) {
                $current->update([
                    'status' => 'waiting',
                    'admin_id' => null,
                    'called_at' => null,
                ]);
            }

            $prevQueue->update([
                'status' => 'serving',
                'admin_id' => Auth::id(),
            ]);
        });

        return redirect()->route('admin.dashboard')->with('info', $message);
    }

    public function admin(){
        $current = Queue::where('status', 'serving')->first();
        $queues = Queue::with('admin')->orderBy('queue_number', 'asc')->get();

        return view('admin', compact('current', 'queues'));
    }

    public function store(){
        $nextNumber = (Queue::max('queue_number') ?? 0) + 1;

        Queue::create([
            'queue_number' => $nextNumber,
            'status' => 'waiting',
        ]);

        $formatted = str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        return redirect()->route('admin.dashboard')->with('info', "Antrean {$formatted} berhasil ditambahkan.");
    }
}
