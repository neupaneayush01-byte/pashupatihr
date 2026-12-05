<?php

namespace App\Services;

use App\Models\JobVacancy;
use App\Models\SiteSetting;

class SeoService
{
    public function organizationSchema(): array
    {
        $settings = SiteSetting::allMap();
        $url = rtrim(config('app.url'), '/');

        return [
            '@context' => 'https://schema.org',
            '@type' => ['Organization', 'EmploymentAgency'],
            'name' => $settings['company_name'] ?? 'Pashupati HR Solution Pvt. Ltd.',
            'url' => $url,
            'logo' => asset('images/phr-logo.webp'),
            'email' => $settings['email'] ?? 'pashupatihr17@gmail.com',
            'telephone' => $settings['phone_primary'] ?? '+977-01-5923100',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $settings['head_office_address'] ?? 'Battisputali-9 (Bijay Chowk), Gaushala',
                'addressLocality' => 'Kathmandu',
                'addressCountry' => 'NP',
            ],
            'sameAs' => array_values(array_filter([
                $settings['instagram_url'] ?? null,
                $settings['tiktok_url'] ?? null,
            ])),
        ];
    }

    public function websiteSchema(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => SiteSetting::getValue('company_name', 'Pashupati HR Solution Pvt. Ltd.'),
            'url' => rtrim(config('app.url'), '/'),
        ];
    }

    /**
     * @param  list<array{name: string, url: string}>  $items
     */
    public function breadcrumbSchema(array $items): array
    {
        $elements = [];
        foreach ($items as $index => $item) {
            $elements[] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $item['name'],
                'item' => $item['url'],
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $elements,
        ];
    }

    public function jobPostingSchema(JobVacancy $vacancy): array
    {
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'JobPosting',
            'title' => $vacancy->title,
            'description' => strip_tags($vacancy->description),
            'datePosted' => $vacancy->created_at?->toIso8601String(),
            'employmentType' => 'FULL_TIME',
            'hiringOrganization' => [
                '@type' => 'Organization',
                'name' => $vacancy->company_name ?: SiteSetting::getValue('company_name', 'Pashupati HR Solution Pvt. Ltd.'),
            ],
            'jobLocation' => [
                '@type' => 'Place',
                'address' => [
                    '@type' => 'PostalAddress',
                    'addressCountry' => $vacancy->country,
                ],
            ],
        ];

        if ($vacancy->expires_at) {
            $schema['validThrough'] = $vacancy->expires_at->toIso8601String();
        }

        return $schema;
    }
}
