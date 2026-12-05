<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\JobVacancy;
use App\Models\SiteSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function ask(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'init' => ['nullable', 'boolean'],
            'message' => ['required_without:init', 'nullable', 'string', 'max:300'],
        ]);

        if (! empty($validated['init'])) {
            return response()->json([
                'reply' => 'Namaste! Ask me about open job demands, head office or branch phone numbers, countries, or CV tracking.',
                'prompts' => [
                    ['label' => 'Open Demands', 'query' => 'Which vacancies are open?'],
                    ['label' => 'Office Phones', 'query' => 'What is head office and branch contact number?'],
                    ['label' => 'Track CV', 'query' => 'How to track my CV?'],
                ],
                'links' => [],
            ]);
        }

        $query = trim(strip_tags((string) ($validated['message'] ?? '')));
        $lower = strtolower($query);
        $settings = SiteSetting::allMap();

        $phonePrimary = $settings['phone_primary'] ?? '+977-01-5923100';
        $phoneSecondary = $settings['phone_secondary'] ?? '+977-9700196777';
        $email = $settings['email'] ?? 'pashupatihr17@gmail.com';
        $headOffice = $settings['head_office_address'] ?? 'Battisputali-9 (Bijay Chowk), Gaushala, Kathmandu, Nepal';
        $branchOffice = $settings['branch_office_address'] ?? 'Itahari, Sunsari, Nepal';
        $hours = $settings['office_hours'] ?? 'Sun – Fri: 10:00 AM – 5:30 PM (NPT)';
        $licenseNo = $settings['license_number'] ?? '1400/074/075';
        $waNumber = preg_replace('/[^\d]/', '', (string) ($settings['whatsapp_number'] ?? '9779700196777'));
        $waText = urlencode((string) ($settings['whatsapp_prefill'] ?? 'Namaste Pashupati HR Solution! I would like to inquire about recruitment services.'));

        $links = [];

        if (preg_match('/vacanc|job|open|hiring|demand|work|salary|position/', $lower)) {
            $vacancies = JobVacancy::query()->published()->latest()->take(6)->get();
            if ($vacancies->isNotEmpty()) {
                $lines = $vacancies->map(function (JobVacancy $v): string {
                    $pay = trim(($v->currency ? $v->currency.' ' : '').($v->salary ?: 'Negotiable'));

                    return "• {$v->title} ({$v->country}) — {$pay} [{$v->positions_count} positions]";
                })->implode("\n");
                $reply = "Active overseas job openings:\n{$lines}";
                $links = $vacancies->take(3)->map(fn (JobVacancy $v): array => [
                    'label' => "View {$v->title}",
                    'url' => route('vacancies.show', $v->slug),
                ])->values()->all();
                $links[] = ['label' => 'All Vacancies', 'url' => route('vacancies.index')];
            } else {
                $reply = "We update international job demands frequently. Please call {$phonePrimary} or visit our Vacancies page.";
                $links[] = ['label' => 'Browse Vacancies', 'url' => route('vacancies.index')];
            }
        } elseif (preg_match('/phone|contact|number|call|head|branch|itahari|kathmandu|address|location|office|hour|time/', $lower)) {
            $reply = "Head Office: {$headOffice}\nBranch Office: {$branchOffice}\nPhone: {$phonePrimary} / {$phoneSecondary}\nEmail: {$email}\nHours: {$hours}";
            $links[] = ['label' => 'Contact Us', 'url' => route('contact')];
        } elseif (preg_match('/track|passport|status|mofa|visa|shram|cv|application/', $lower)) {
            $reply = 'Track your recruitment progress (New, Interview, Approved, Final Approval, Ticketed, Deployed) anytime using your Passport Number.';
            $links[] = ['label' => 'Open CV Tracker', 'url' => route('track')];
        } elseif (preg_match('/countr|saudi|qatar|uae|dubai|kuwait|oman|malaysia|japan|destination/', $lower)) {
            $countries = Country::query()->published()->pluck('name')->implode(', ');
            $reply = 'Recruitment destinations: '.($countries ?: 'Saudi Arabia, Qatar, UAE, Kuwait, Oman, Malaysia, Japan, and global partners.');
            $links[] = ['label' => 'Explore Countries', 'url' => route('countries')];
        } elseif (preg_match('/doc|employer|paper|license|demand letter|contract|poa/', $lower)) {
            $reply = "Gov. License No: {$licenseNo}. Employers submit Demand Letter, Power of Attorney, Guarantee Letter, Agency Agreement, and Employment Contract.";
            $links[] = ['label' => 'Official Documents', 'url' => route('documents')];
        } elseif (preg_match('/whatsapp|human|support|talk|agent/', $lower)) {
            $reply = "Connect directly with our team on WhatsApp or call {$phonePrimary}.";
            $links[] = ['label' => 'Open WhatsApp', 'url' => "https://wa.me/{$waNumber}?text={$waText}"];
        } else {
            $reply = "I can help with live Job Vacancies, Head Office ({$phonePrimary}) & Branch ({$branchOffice}) contacts, CV Tracking, Countries, or Employer Documents.";
            $links = [
                ['label' => 'View Vacancies', 'url' => route('vacancies.index')],
                ['label' => 'Track CV', 'url' => route('track')],
                ['label' => 'Contact Us', 'url' => route('contact')],
            ];
        }

        return response()->json([
            'reply' => $reply,
            'links' => $links,
        ]);
    }
}
