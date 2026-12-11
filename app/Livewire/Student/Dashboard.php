<?php

namespace App\Livewire\Student;

use App\Services\StudentAnalytics;
use Livewire\Attributes\Title;
use Livewire\Component;

/**
 * Dashboard = halaman Beranda mahasiswa: ringkasan belajar + grafik.
 *
 * View-nya memakai "wire:poll.5s", jadi angka di sini memperbarui diri
 * otomatis (efek realtime) — misalnya saat mahasiswa menambah Study Log.
 */
#[Title('Beranda')]
class Dashboard extends Component
{
    public function render()
    {
        $user = auth()->user();
        $analytics = app(StudentAnalytics::class);

        return view('livewire.student.dashboard', [
            'summary' => $analytics->taskSummary($user),
            'risk' => $analytics->risk($user),
            'weeklyHours' => round($analytics->weeklyMinutes($user) / 60, 1),
            'previousHours' => round($analytics->previousWeeklyMinutes($user) / 60, 1),
            'streak' => $analytics->streak($user),
            'series' => $analytics->dailyHours($user, 7),
            'upcoming' => $user->tasks()
                ->notDone()
                ->with('course')
                ->orderByRaw('due_date IS NULL, due_date')
                ->take(5)
                ->get(),
        ]);
    }
}
