<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\Admin;
use App\Models\Admin\Appointment;
use App\Models\Admin\Service;
use App\Models\Admin\Testimonial;
use App\Models\Admin\FAQS;
use App\Models\Admin\LogHistroy;
use App\Models\User\ContactMessage;
use App\Models\VisitorLog;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashBoardController extends Controller
{
    public function Grid()
    {
        $stats = [
            'visitors'     => $this->safeCount(VisitorLog::class),
            'admins'       => $this->safeCount(Admin::class),
            'services'     => $this->safeCount(Service::class),
            'testimonials' => $this->safeCount(Testimonial::class),
            'faqs'         => $this->safeCount(FAQS::class),
            'messages'     => $this->safeCount(ContactMessage::class),
            'appointments' => $this->safeCount(Appointment::class),
        ];

        $recentMessages = $this->safeQuery(
            fn () => ContactMessage::query()->latest('created_at')->limit(5)->get()
        );

        $recentAppointments = $this->safeQuery(
            fn () => Appointment::query()
                ->with('assignedDoctor')
                ->latest('created_at')
                ->limit(6)
                ->get()
        );

        $recentActivity = $this->safeQuery(
            fn () => LogHistroy::query()->latest('created_at')->limit(6)->get()
        );

        return view('admin.pages.dashboard.index', compact(
            'stats',
            'recentMessages',
            'recentAppointments',
            'recentActivity'
        ));
    }

    /**
     * JSON endpoint that powers the visitors-trend chart on the dashboard.
     * Range can be: day | week | month | year.
     */
    public function VisitorsChart(Request $request)
    {
        $range = $request->query('range', 'day');
        $now   = Carbon::now();
        $labels = [];
        $data   = [];

        try {
            switch ($range) {
                case 'year':
                    // Last 5 years grouped by year
                    for ($i = 4; $i >= 0; $i--) {
                        $start = $now->copy()->subYears($i)->startOfYear();
                        $end   = $now->copy()->subYears($i)->endOfYear();
                        $labels[] = $start->format('Y');
                        $data[]   = (int) VisitorLog::whereBetween('created_at', [$start, $end])->count();
                    }
                    break;

                case 'month':
                    // Last 12 months grouped by month
                    for ($i = 11; $i >= 0; $i--) {
                        $start = $now->copy()->subMonths($i)->startOfMonth();
                        $end   = $now->copy()->subMonths($i)->endOfMonth();
                        $labels[] = $start->format('M Y');
                        $data[]   = (int) VisitorLog::whereBetween('created_at', [$start, $end])->count();
                    }
                    break;

                case 'week':
                    // Last 12 weeks grouped by ISO week
                    for ($i = 11; $i >= 0; $i--) {
                        $start = $now->copy()->subWeeks($i)->startOfWeek();
                        $end   = $now->copy()->subWeeks($i)->endOfWeek();
                        $labels[] = 'W' . $start->format('W') . ' · ' . $start->format('M d');
                        $data[]   = (int) VisitorLog::whereBetween('created_at', [$start, $end])->count();
                    }
                    break;

                case 'day':
                default:
                    // Last 30 days grouped by day
                    for ($i = 29; $i >= 0; $i--) {
                        $start = $now->copy()->subDays($i)->startOfDay();
                        $end   = $now->copy()->subDays($i)->endOfDay();
                        $labels[] = $start->format('M d');
                        $data[]   = (int) VisitorLog::whereBetween('created_at', [$start, $end])->count();
                    }
                    break;
            }
        } catch (\Throwable $e) {
            $labels = [];
            $data   = [];
        }

        return response()->json([
            'range'  => $range,
            'labels' => $labels,
            'data'   => $data,
            'total'  => array_sum($data),
        ]);
    }

    private function safeCount(string $model): int
    {
        try {
            return (int) $model::count();
        } catch (\Throwable $e) {
            return 0;
        }
    }

    private function safeQuery(callable $cb)
    {
        try {
            return $cb();
        } catch (\Throwable $e) {
            return collect();
        }
    }
}
