<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Lead;
use App\Models\WaClick;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminController extends Controller
{
    public function showLogin(Request $request): View|RedirectResponse
    {
        if ($request->session()->get('halalpro_admin_authenticated', false)) {
            return redirect()->route('admin.dashboard');
        }

        return view('pages.admin-login');
    }

    public function authenticate(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $expectedEmail = (string) config('halalpro.admin_email');
        $expectedPassword = (string) config('halalpro.admin_password');

        if (
            $expectedPassword !== ''
            && hash_equals(strtolower($expectedEmail), strtolower((string) $credentials['email']))
            && hash_equals($expectedPassword, (string) $credentials['password'])
        ) {
            $request->session()->regenerate();
            $request->session()->put('halalpro_admin_authenticated', true);

            return redirect()->route('admin.dashboard');
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'Email atau kata sandi admin tidak sesuai.']);
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget('halalpro_admin_authenticated');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    public const ACTIVITIES_PER_PAGE = 18;

    public function dashboard(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $scheme = trim((string) $request->query('scheme', ''));

        $leadsQuery = Lead::query()->latest();

        if ($search !== '') {
            $leadsQuery->where(function ($query) use ($search): void {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('business_name', 'like', "%{$search}%")
                    ->orWhere('whatsapp', 'like', "%{$search}%")
                    ->orWhere('product_type', 'like', "%{$search}%");
            });
        }

        if ($scheme !== '') {
            $leadsQuery->where('scheme_interest', $scheme);
        }

        $leads = $leadsQuery->paginate(15)->withQueryString();

        $clicksBySource = WaClick::query()
            ->select('source', DB::raw('COUNT(*) as total'))
            ->groupBy('source')
            ->orderByDesc('total')
            ->get();

        $activities = Activity::query()
            ->orderByDesc('id')
            ->paginate(self::ACTIVITIES_PER_PAGE, ['*'], 'act_page')
            ->appends(['tab' => 'gallery'])
            ->withQueryString();

        $activeTab = (string) $request->query('tab', 'leads');
        if (! in_array($activeTab, ['leads', 'gallery'], true)) {
            $activeTab = 'leads';
        }

        return view('pages.admin-dashboard', [
            'leads' => $leads,
            'totalLeads' => Lead::query()->count(),
            'leadsThisWeek' => Lead::query()->where('created_at', '>=', now()->subDays(7))->count(),
            'totalWaClicks' => WaClick::query()->count(),
            'clicksBySource' => $clicksBySource,
            'search' => $search,
            'selectedScheme' => $scheme,
            'activities' => $activities,
            'totalActivities' => Activity::query()->count(),
            'activeTab' => $activeTab,
        ]);
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $filename = 'leads-halalpro-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function (): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            // UTF-8 BOM for clean Indonesian Excel opening
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'ID',
                'Waktu Masuk',
                'Nama',
                'Nama Usaha',
                'Nomor WhatsApp',
                'Jenis Produk',
                'Jalur Diminati',
                'Pesan',
                'Persetujuan Pada',
                'UTM Source',
                'UTM Medium',
                'UTM Campaign',
            ]);

            Lead::query()->latest()->chunk(200, function ($rows) use ($handle): void {
                foreach ($rows as $lead) {
                    fputcsv($handle, [
                        $lead->id,
                        $lead->created_at?->format('Y-m-d H:i:s'),
                        $lead->name,
                        $lead->business_name,
                        $lead->whatsapp,
                        $lead->product_type,
                        $lead->scheme_interest,
                        $lead->message,
                        $lead->consent_at?->format('Y-m-d H:i:s'),
                        $lead->utm_source,
                        $lead->utm_medium,
                        $lead->utm_campaign,
                    ]);
                }
            });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
