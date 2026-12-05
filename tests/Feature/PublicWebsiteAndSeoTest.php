<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicWebsiteAndSeoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_all_public_pages_render_successfully_with_seo_metadata(): void
    {
        $routes = [
            '/' => 'Empowering Talents',
            '/about-us' => '1400/074/075',
            '/vision-and-mission' => 'Our Mission',
            '/message-from-board' => 'Semanta Raj Neupane',
            '/management-team' => 'Board of Directors',
            '/services' => 'Talent Sourcing',
            '/countries' => 'Saudi Arabia',
            '/sectors' => 'Construction & Infrastructure',
            '/vacancies' => 'Overseas Job Vacancies',
            '/gallery' => 'Head Office Team',
            '/documents' => 'Government License',
            '/track' => 'Track Your Application',
            '/contact' => 'Battisputali-9',
            '/privacy-policy' => 'Privacy Policy',
            '/pages/employer-documentation-guide' => 'Required Documents for Foreign Employers',
        ];

        foreach ($routes as $uri => $expectedText) {
            $response = $this->get($uri);
            $response->assertStatus(200);
            $response->assertSee($expectedText);
            $response->assertSee('<link rel="canonical"', false);
            $response->assertSee('application/ld+json', false);
        }
    }

    public function test_sitemap_and_robots_txt_are_valid(): void
    {
        $sitemap = $this->get('/sitemap.xml');
        $sitemap->assertStatus(200);
        $sitemap->assertHeader('Content-Type', 'application/xml; charset=utf-8');
        $sitemap->assertSee('<urlset', false);
        $sitemap->assertSee(route('about'), false);

        $robots = $this->get('/robots.txt');
        $robots->assertStatus(200);
        $robots->assertSee('Disallow: /portal', false);
        $robots->assertSee('Sitemap:', false);
    }

    public function test_legacy_php_urls_return_301_permanent_redirects(): void
    {
        $redirects = [
            '/pashupatihr/public/home.php' => '/',
            '/public/aboutus.php' => '/about-us',
            '/pashupatihr/public/vision&mission.php' => '/vision-and-mission',
            '/pashupatihr/public/mesboard.php' => '/message-from-board',
            '/pashupatihr/public/services.php' => '/services',
            '/pashupatihr/public/countries.php' => '/countries',
            '/pashupatihr/public/sector.php' => '/sectors',
            '/pashupatihr/public/documents.php' => '/documents',
            '/pashupatihr/public/track.php' => '/track',
            '/pashupatihr/public/contact.php' => '/contact',
            '/pashupatihr/login.php' => '/login',
        ];

        foreach ($redirects as $legacy => $target) {
            $this->get($legacy)
                ->assertStatus(301)
                ->assertRedirect($target);
        }
    }

    public function test_candidate_passport_tracking_displays_migrated_candidate(): void
    {
        $response = $this->post('/track', ['passport' => '1234']);
        $response->assertStatus(200);
        $response->assertSee('jagdish');
        $response->assertSee('Final Approval');
    }

    public function test_contact_form_saves_message_and_blocks_honeypot_spam(): void
    {
        $this->post('/contact', [
            'name' => 'Ramesh Thapa',
            'email' => 'ramesh@example.com',
            'phone' => '9800000000',
            'subject' => 'Employer Manpower Request',
            'message' => 'We need 15 skilled electricians for our Dubai project.',
        ])->assertRedirect(route('contact'));

        $this->assertDatabaseHas('contact_messages', [
            'email' => 'ramesh@example.com',
            'status' => 'new',
        ]);

        $this->post('/contact', [
            'name' => 'Spam Bot',
            'email' => 'bot@example.com',
            'phone' => '12345678',
            'message' => 'Spam message body here.',
            'website' => 'https://spam.example.com',
        ])->assertSessionHasErrors('website');
    }

    public function test_custom_404_page_renders_cleanly(): void
    {
        $response = $this->get('/non-existent-page-xyz');
        $response->assertStatus(404);
        $response->assertSee('We Could Not Find That Page');
        $response->assertSee('Return to Home');
        $response->assertDontSee('Stack trace', false);
    }
}
