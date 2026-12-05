<?php

namespace Database\Seeders;

use App\Models\Country;
use App\Models\DocumentItem;
use App\Models\GalleryItem;
use App\Models\LeadershipMember;
use App\Models\Page;
use App\Models\Sector;
use App\Models\Service;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class CmsContentSeeder extends Seeder
{
    /**
     * Seed verified original website content and full CMS customizer defaults.
     */
    public function run(): void
    {
        $this->seedSettings();
        $this->seedServices();
        $this->seedCountries();
        $this->seedSectors();
        $this->seedLeadership();
        $this->seedGallery();
        $this->seedDocuments();
        $this->seedPages();
    }

    private function seedSettings(): void
    {
        $settings = [
            // Branding & Theme
            ['key' => 'company_name', 'value' => 'Pashupati HR Solution Pvt. Ltd.', 'group' => 'general', 'type' => 'text', 'label' => 'Company Name'],
            ['key' => 'company_logo', 'value' => '/images/phr-logo-transparent.png', 'group' => 'general', 'type' => 'image', 'label' => 'Navbar Logo (Transparent PNG/WebP)'],
            ['key' => 'footer_logo', 'value' => '/images/phr-logo-transparent.png', 'group' => 'general', 'type' => 'image', 'label' => 'Footer Logo'],
            ['key' => 'brand_primary_color', 'value' => '#0B5F16', 'group' => 'theme', 'type' => 'color', 'label' => 'Primary Brand Color'],
            ['key' => 'brand_secondary_color', 'value' => '#0D47A1', 'group' => 'theme', 'type' => 'color', 'label' => 'Secondary Brand Color'],
            ['key' => 'brand_accent_color', 'value' => '#FF7A2F', 'group' => 'theme', 'type' => 'color', 'label' => 'Accent Color'],
            ['key' => 'license_number', 'value' => '1400/074/075', 'group' => 'general', 'type' => 'text', 'label' => 'Government License No.'],
            ['key' => 'registration_number', 'value' => '175331/074/075', 'group' => 'general', 'type' => 'text', 'label' => 'Company Registration No.'],
            ['key' => 'pan_number', 'value' => '606882402', 'group' => 'general', 'type' => 'text', 'label' => 'PAN Number'],

            // Hero Customizer (Supports Image OR Video background)
            ['key' => 'hero_media_type', 'value' => 'image', 'group' => 'hero', 'type' => 'select_media', 'label' => 'Hero Background Type (image / video)'],
            ['key' => 'hero_bg_image', 'value' => '/images/building.webp', 'group' => 'hero', 'type' => 'image', 'label' => 'Hero Background Image'],
            ['key' => 'hero_bg_video', 'value' => '', 'group' => 'hero', 'type' => 'video', 'label' => 'Hero Background Video (MP4 / WebM)'],
            ['key' => 'hero_badge', 'value' => 'Government Authorized Recruitment Agency | Lic. No: 1400/074/075', 'group' => 'hero', 'type' => 'text', 'label' => 'Hero Top Badge'],
            ['key' => 'company_tagline', 'value' => 'Empowering Talents, Building Futures.', 'group' => 'hero', 'type' => 'text', 'label' => 'Hero Headline'],
            ['key' => 'hero_description', 'value' => 'We specialize in bridging the gap between skilled professionals and global employers through ethical, transparent, and comprehensive recruitment solutions.', 'group' => 'hero', 'type' => 'textarea', 'label' => 'Hero Subtitle'],
            ['key' => 'hero_primary_cta_text', 'value' => 'Learn More', 'group' => 'hero', 'type' => 'text', 'label' => 'Primary CTA Label'],
            ['key' => 'hero_primary_cta_url', 'value' => '/about-us', 'group' => 'hero', 'type' => 'text', 'label' => 'Primary CTA URL'],
            ['key' => 'hero_secondary_cta_text', 'value' => 'Contact Us', 'group' => 'hero', 'type' => 'text', 'label' => 'Secondary CTA Label'],
            ['key' => 'hero_secondary_cta_url', 'value' => '/contact', 'group' => 'hero', 'type' => 'text', 'label' => 'Secondary CTA URL'],

            // Homepage Section Copy & Media
            ['key' => 'established_badge', 'value' => 'Since 2016 (2073 B.S.)', 'group' => 'homepage', 'type' => 'text', 'label' => 'About Badge'],
            ['key' => 'about_image', 'value' => '/images/building.webp', 'group' => 'homepage', 'type' => 'image', 'label' => 'About Section Office Photo'],
            ['key' => 'about_summary', 'value' => 'Pashupati HR Solution Pvt. Ltd. is a government-authorized recruitment agency of Nepal, established under the Company Act 2021 and Foreign Employment Act, 2042 B.S. (1985 A.D.) and Regulation 2056 B.S. (1999 A.D.) under license number 1400/074/075.', 'group' => 'homepage', 'type' => 'textarea', 'label' => 'About Paragraph 1'],
            ['key' => 'about_secondary', 'value' => 'We specialize in overseas manpower recruitment across the Gulf, Middle East, Europe, and Asia, providing seamless, ethical, and transparent recruitment solutions.', 'group' => 'homepage', 'type' => 'textarea', 'label' => 'About Paragraph 2'],
            ['key' => 'services_heading', 'value' => 'Our Recruitment Services', 'group' => 'homepage', 'type' => 'text', 'label' => 'Services Section Heading'],
            ['key' => 'services_subtitle', 'value' => 'We provide end-to-end overseas recruitment solutions designed to meet international employer requirements while safeguarding worker welfare, compliance, and long-term success.', 'group' => 'homepage', 'type' => 'textarea', 'label' => 'Services Section Subtitle'],
            ['key' => 'countries_heading', 'value' => 'Countries We Serve', 'group' => 'homepage', 'type' => 'text', 'label' => 'Countries Section Heading'],
            ['key' => 'why_choose_heading', 'value' => 'Why Choose Pashupati HR Solution', 'group' => 'homepage', 'type' => 'text', 'label' => 'Why Choose Heading'],
            ['key' => 'leadership_heading', 'value' => 'Our Leadership Team', 'group' => 'homepage', 'type' => 'text', 'label' => 'Leadership Heading'],
            ['key' => 'certifications_heading', 'value' => 'Official Licenses & Certifications', 'group' => 'homepage', 'type' => 'text', 'label' => 'Certifications Heading'],
            ['key' => 'gallery_heading', 'value' => 'Our Team at Work', 'group' => 'homepage', 'type' => 'text', 'label' => 'Gallery Heading'],
            ['key' => 'cta_banner_title', 'value' => "Partner With Nepal's Trusted Manpower Recruitment Agency", 'group' => 'homepage', 'type' => 'text', 'label' => 'Bottom CTA Banner Title'],
            ['key' => 'cta_banner_subtitle', 'value' => 'Need skilled professionals for your international operations, or checking your application progress? Our Kathmandu & Itahari teams are ready to assist.', 'group' => 'homepage', 'type' => 'textarea', 'label' => 'Bottom CTA Banner Subtitle'],

            // Contact & Chat / WhatsApp
            ['key' => 'head_office_address', 'value' => 'Battisputali-9 (Bijay Chowk), Gaushala, Kathmandu, Nepal', 'group' => 'contact', 'type' => 'text', 'label' => 'Head Office Address'],
            ['key' => 'po_box', 'value' => 'P.O. Box: 8975, EPC 5516', 'group' => 'contact', 'type' => 'text', 'label' => 'P.O. Box'],
            ['key' => 'branch_office_address', 'value' => 'Itahari, Sunsari, Nepal', 'group' => 'contact', 'type' => 'text', 'label' => 'Branch Office Address'],
            ['key' => 'office_hours', 'value' => 'Sun – Fri: 10:00 AM – 5:30 PM (NPT)', 'group' => 'contact', 'type' => 'text', 'label' => 'Office Working Hours'],
            ['key' => 'phone_primary', 'value' => '+977-01-5923100', 'group' => 'contact', 'type' => 'text', 'label' => 'Primary Phone'],
            ['key' => 'phone_secondary', 'value' => '+977-9700196777', 'group' => 'contact', 'type' => 'text', 'label' => 'Secondary Phone'],
            ['key' => 'whatsapp_number', 'value' => '9779700196777', 'group' => 'contact', 'type' => 'text', 'label' => 'WhatsApp Number (digits with country code)'],
            ['key' => 'whatsapp_prefill', 'value' => 'Namaste Pashupati HR Solution! I would like to inquire about recruitment services.', 'group' => 'contact', 'type' => 'text', 'label' => 'WhatsApp Prefilled Message'],
            ['key' => 'email', 'value' => 'pashupatihr17@gmail.com', 'group' => 'contact', 'type' => 'text', 'label' => 'Official Email'],
            ['key' => 'map_embed_url', 'value' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3532.5394031555948!2d85.3456806!3d27.7006273!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39eb19fb1f9e67a3%3A0x5c27dfa5a991b63!2sPashupati%20HR%20Solution%20Pvt%20Ltd!5e0!3m2!1sen!2snp!4v1766053745988!5m2!1sen!2snp', 'group' => 'contact', 'type' => 'url', 'label' => 'Google Maps Embed URL'],

            // Social
            ['key' => 'instagram_url', 'value' => 'https://www.instagram.com/pashupatihr17/', 'group' => 'social', 'type' => 'url', 'label' => 'Instagram URL'],
            ['key' => 'tiktok_url', 'value' => 'https://www.tiktok.com/@pashupatihr', 'group' => 'social', 'type' => 'url', 'label' => 'TikTok URL'],

            // Stats baseline
            ['key' => 'base_deployed_count', 'value' => '5000', 'group' => 'stats', 'type' => 'number', 'label' => 'Baseline Deployed Candidates'],
            ['key' => 'base_countries_count', 'value' => '7', 'group' => 'stats', 'type' => 'number', 'label' => 'Baseline Countries Served'],

            // SEO Defaults
            ['key' => 'seo_default_title', 'value' => 'Pashupati HR Solution Pvt. Ltd. | Licensed Overseas Recruitment Agency Nepal', 'group' => 'seo', 'type' => 'text', 'label' => 'Default SEO Title'],
            ['key' => 'seo_default_description', 'value' => 'Government-authorized overseas manpower recruitment agency in Kathmandu, Nepal (Gov. Lic. No: 1400/074/075). Connecting skilled Nepalese professionals with global employers.', 'group' => 'seo', 'type' => 'textarea', 'label' => 'Default Meta Description'],

            // Footer
            ['key' => 'footer_about', 'value' => 'Pashupati HR Solution Pvt. Ltd. is a pioneer in recruitment and deployment of Nepalese Human Resources abroad, connecting skilled, semi-skilled, and professional manpower with global opportunities.', 'group' => 'footer', 'type' => 'textarea', 'label' => 'Footer Description'],
            ['key' => 'footer_credit_name', 'value' => 'Ayush Neupane', 'group' => 'footer', 'type' => 'text', 'label' => 'Developer Credit Name'],
            ['key' => 'footer_credit_url', 'value' => 'https://ayushneupane13.com.np/', 'group' => 'footer', 'type' => 'url', 'label' => 'Developer Credit Link'],
        ];

        foreach ($settings as $setting) {
            SiteSetting::query()->updateOrCreate(['key' => $setting['key']], $setting);
        }
        SiteSetting::clearCache();
    }

    private function seedServices(): void
    {
        $services = [
            [
                'title' => 'Talent Sourcing & Selection',
                'slug' => 'talent-sourcing-selection',
                'short_description' => 'Strategic identification and screening of qualified candidates based on employer specifications, job roles, and industry standards.',
                'description' => 'Following authorization from our clients, we publish openings with complete job descriptions across leading newspapers and digital channels, building a vetted shortlist aligned with employer criteria.',
                'icon' => 'users',
                'image' => 'talent.png',
                'sort_order' => 1,
                'is_featured' => true,
            ],
            [
                'title' => 'Skill Assessment & Pre-Screening',
                'slug' => 'skill-assessment-pre-screening',
                'short_description' => 'Comprehensive trade testing, interviews, and background verification to ensure candidates meet performance and competency expectations.',
                'description' => 'Shortlisted candidates undergo structured interviews with our selection panel and client representatives, alongside practical trade testing to verify skill authenticity.',
                'icon' => 'clipboard-check',
                'image' => 'assisting.jpg',
                'sort_order' => 2,
                'is_featured' => true,
            ],
            [
                'title' => 'Legal Documentation & Visa Processing',
                'slug' => 'legal-documentation-visa-processing',
                'short_description' => 'End-to-end management of medical, legal documentation, visa formalities, and regulatory compliance for smooth deployment.',
                'description' => 'We coordinate authorized medical checkups, individual candidate files, passport updates, visa stamping, and Department of Foreign Employment immigration clearance.',
                'icon' => 'file-check',
                'image' => 'documentation.jpg',
                'sort_order' => 3,
                'is_featured' => true,
            ],
            [
                'title' => 'Pre-Departure Training & Orientation',
                'slug' => 'pre-departure-training-orientation',
                'short_description' => 'Structured orientation programs to prepare workers for cultural, professional, and legal expectations in destination countries.',
                'description' => 'Selected candidates receive practical job orientation and cultural guidance covering workplace safety, embarkation formalities, and host-country regulations.',
                'icon' => 'academic-cap',
                'image' => 'predep.jpg',
                'sort_order' => 4,
                'is_featured' => true,
            ],
            [
                'title' => 'Post-Deployment Support',
                'slug' => 'post-deployment-support',
                'short_description' => 'Ongoing coordination and support to ensure contract compliance, worker welfare, and healthy employer-employee relationships.',
                'description' => 'Our responsibility continues after deployment through ongoing coordination with employers and workers to uphold contract terms and workforce stability.',
                'icon' => 'lifebuoy',
                'image' => 'supp.jpg',
                'sort_order' => 5,
                'is_featured' => true,
            ],
            [
                'title' => 'Regulatory & Compliance Advisory',
                'slug' => 'regulatory-compliance-advisory',
                'short_description' => 'Guidance on labor laws, embassy procedures, and government regulations to ensure risk-free recruitment.',
                'description' => 'Full support with Demand Letters, Power of Attorney, Guarantee Letters, Agency Agreements, Chamber of Commerce attestation, and Embassy authentication.',
                'icon' => 'shield-check',
                'image' => 'regu.jpg',
                'sort_order' => 6,
                'is_featured' => false,
            ],
            [
                'title' => 'Travel & Logistics Coordination',
                'slug' => 'travel-logistics-coordination',
                'short_description' => 'Ticketing, airport assistance, and deployment coordination for timely and smooth overseas placement.',
                'description' => 'Coordinated air ticketing, departure formalities, embarkation paperwork, and airport assistance to mobilize selected workers on schedule.',
                'icon' => 'paper-airplane',
                'image' => 'travel.png',
                'sort_order' => 7,
                'is_featured' => false,
            ],
            [
                'title' => 'HR Outsourcing & Workforce Planning',
                'slug' => 'hr-outsourcing-workforce-planning',
                'short_description' => 'Long-term workforce planning and HR outsourcing solutions for international employers.',
                'description' => 'Tailored manpower planning in partnership with international employers to match company structure, work ethic, and ongoing operational scale.',
                'icon' => 'briefcase',
                'image' => 'plan.jpg',
                'sort_order' => 8,
                'is_featured' => false,
            ],
        ];

        foreach ($services as $service) {
            Service::query()->updateOrCreate(['slug' => $service['slug']], $service + ['is_published' => true]);
        }
    }

    private function seedCountries(): void
    {
        $countries = [
            ['name' => 'Saudi Arabia', 'slug' => 'saudi-arabia', 'iso_code' => 'sa', 'description' => 'Supplying skilled, technical, hospitality, and general workforce to leading employers across Saudi Arabia.', 'key_sectors' => 'Construction, Facility Management, Hospitality, Manufacturing, Driving & Logistics', 'sort_order' => 1],
            ['name' => 'Qatar', 'slug' => 'qatar', 'iso_code' => 'qa', 'description' => 'Connecting qualified Nepalese professionals and tradespeople with infrastructure, hospitality, and service enterprises in Qatar.', 'key_sectors' => 'Infrastructure, Hospitality, Security, Facility Management', 'sort_order' => 2],
            ['name' => 'United Arab Emirates (UAE)', 'slug' => 'uae', 'iso_code' => 'ae', 'description' => 'Ethical deployment of Nepalese manpower across Dubai and the wider UAE under approved UAE labor law contracts.', 'key_sectors' => 'Facility Management, Hospitality, Construction, Retail, Security', 'sort_order' => 3],
            ['name' => 'Kuwait', 'slug' => 'kuwait', 'iso_code' => 'kw', 'description' => 'Recruiting vetted technical, hospitality, and industrial personnel for employers across Kuwait.', 'key_sectors' => 'Oil & Gas, Hospitality, Logistics, Engineering', 'sort_order' => 4],
            ['name' => 'Oman', 'slug' => 'oman', 'iso_code' => 'om', 'description' => 'Providing dependable skilled and semi-skilled Nepalese workforce tailored to Oman industries.', 'key_sectors' => 'Construction, Hospitality, Manufacturing, Healthcare Support', 'sort_order' => 5],
            ['name' => 'Malaysia', 'slug' => 'malaysia', 'iso_code' => 'my', 'description' => 'Supplying trained factory, manufacturing, security, and plantation workforce to Malaysian employers.', 'key_sectors' => 'Manufacturing & Factories, Security Services, Agriculture, Hospitality', 'sort_order' => 6],
            ['name' => 'Japan', 'slug' => 'japan', 'iso_code' => 'jp', 'description' => 'Authorized sending organization for technical trainee and skilled worker placements in Japan.', 'key_sectors' => 'Technical Intern Training, Manufacturing, Caregiving, Agriculture', 'sort_order' => 7],
        ];

        foreach ($countries as $country) {
            Country::query()->updateOrCreate(['slug' => $country['slug']], $country + ['is_published' => true]);
        }
    }

    private function seedSectors(): void
    {
        $sectors = [
            ['name' => 'Construction & Infrastructure', 'slug' => 'construction-infrastructure', 'icon' => 'hard-hat', 'description' => 'Skilled manpower for civil works, roads, bridges, and large infrastructure projects.', 'roles_list' => 'Architect, Civil Engineer, Electrical Engineer, Foreman, Carpenter, Electrician, Mason, Painter, Pipe Fitter, Plumber, Tile Setter, Welder, Fabricator, HVAC Technician', 'sort_order' => 1],
            ['name' => 'Hospitality & Tourism', 'slug' => 'hospitality-tourism', 'icon' => 'building-hotel', 'description' => 'Hotels, resorts, restaurants, catering, housekeeping, and customer service staff.', 'roles_list' => 'Chef, Cook, Bartender, Barista, Waiter, Steward, Stewardess, Housekeeper, Cleaner, Restaurant Supervisor, Dish Washer, Janitor', 'sort_order' => 2],
            ['name' => 'Manufacturing & Factories', 'slug' => 'manufacturing-factories', 'icon' => 'factory', 'description' => 'Production workers, machine operators, technicians, and supervisors.', 'roles_list' => 'Machine Operator, Production Worker, Mechanical Engineer, Quality Technician, Factory Supervisor, Forklift Operator', 'sort_order' => 3],
            ['name' => 'Oil & Gas', 'slug' => 'oil-gas', 'icon' => 'flame', 'description' => 'Qualified personnel for refineries, drilling operations, and petrochemical plants.', 'roles_list' => 'Pipe Fitter, Welder, Mechanical Technician, Safety Officer, Heavy Equipment Operator', 'sort_order' => 4],
            ['name' => 'Logistics & Transportation', 'slug' => 'logistics-transportation', 'icon' => 'truck', 'description' => 'Drivers, warehouse staff, logistics coordinators, and fleet operators.', 'roles_list' => 'Light Driver (Taxi/Limousine), Heavy Driver (Trailer/Bus/Truck), Fleet Supervisor, Forklift Operator, Warehouse Staff, Messenger', 'sort_order' => 5],
            ['name' => 'Facility Management', 'slug' => 'facility-management', 'icon' => 'shield', 'description' => 'Cleaning, maintenance, security, and facility support services.', 'roles_list' => 'Security Guard, Security Officer, A/C Technician, HVAC Engineer, Cleaner, Maintenance Technician, CCTV Technician', 'sort_order' => 6],
            ['name' => 'Healthcare Support', 'slug' => 'healthcare-support', 'icon' => 'heart-pulse', 'description' => 'Caregivers, assistants, hospital support staff, and allied medical personnel.', 'roles_list' => 'Doctor, Registered Nurse, Lab Technician, Physical Therapist, Respiratory Technician, X-Ray Technician, Caregiver', 'sort_order' => 7],
            ['name' => 'Agriculture & Farming', 'slug' => 'agriculture-farming', 'icon' => 'sprout', 'description' => 'Farm workers, plantation laborers, and agricultural support manpower.', 'roles_list' => 'Farm Worker, Plantation Laborer, Greenhouse Worker, Agricultural Support Staff', 'sort_order' => 8],
        ];

        foreach ($sectors as $sector) {
            Sector::query()->updateOrCreate(['slug' => $sector['slug']], $sector + ['is_published' => true]);
        }
    }

    private function seedLeadership(): void
    {
        $members = [
            [
                'name' => 'Mr. Semanta Raj Neupane',
                'designation' => 'Chairman',
                'location' => 'Head Office, Kathmandu, Nepal',
                'role_group' => 'board',
                'photo' => 'semanta.webp',
                'bio' => 'Chairman leading Pashupati HR Solution Pvt. Ltd. with a commitment to ethical overseas recruitment and international partnerships.',
                'message' => "Dear Clients, Partners, and Well-Wishers Namaste! Warm greetings from Pashupati HR Solution. It is with great pride that I extend my heartfelt gratitude to all our valued clients and candidates who have trusted us over the years. As a leading recruitment agency in Nepal, our vision has always been to empower Nepali youth by connecting them with meaningful employment opportunities across the globe. We are committed to ethical recruitment, transparency, and excellence in every aspect of our service. Our team strives continuously to ensure that we meet the evolving needs of international employers while maintaining the dignity and rights of our workers. Together, let us continue building careers, strengthening economies, and upholding Nepal's reputation abroad.",
                'sort_order' => 1,
            ],
            [
                'name' => 'M.D. Aziz Khan',
                'designation' => 'Vice Chairman',
                'location' => 'Saudi Arabia',
                'role_group' => 'board',
                'photo' => 'aziz.webp',
                'bio' => 'Vice Chairman overseeing international employer relations and Gulf cooperation from Saudi Arabia.',
                'message' => 'Dear Valued Stakeholders, Greetings from Pashupati HR Solution! It is an honor to serve as the Vice Chairman of an organization that has remained dedicated to bridging the gap between skilled Nepali manpower and global employment markets. Our journey has been built on trust, professionalism, and a shared commitment to quality. We take pride in being part of a system that uplifts individuals, supports families, and contributes to national growth through foreign employment. With strong ethical practices and a customer-focused approach, we look forward to expanding our partnerships worldwide. Thank you for your continued support and belief in us.',
                'sort_order' => 2,
            ],
            [
                'name' => 'Ayush Neupane',
                'designation' => 'Chief Administrative Officer (CAO)',
                'location' => 'Head Office, Kathmandu, Nepal',
                'role_group' => 'board',
                'photo' => 'ayush.webp',
                'bio' => 'Chief Administrative Officer overseeing operational accuracy, regulatory compliance, and administrative efficiency.',
                'message' => 'Dear Friends and Partners, Namaste and warm greetings! As the Chief Administrative Officer of Pashupati HR Solution, I am proud to lead an administrative team that prioritizes accuracy, compliance, and efficiency. We ensure that every recruitment process runs smoothly—from documentation to deployment—always in line with national and international standards. Our commitment is to provide seamless service to both our clients and candidates, upholding transparency and integrity at every stage. We believe that behind every successful placement lies careful planning, honest communication, and dedicated teamwork. Thank you for trusting us.',
                'sort_order' => 3,
            ],
            [
                'name' => 'Dhan Kumari Neupane',
                'designation' => 'Finance Manager',
                'location' => 'Head Office, Kathmandu, Nepal',
                'role_group' => 'management',
                'photo' => null,
                'bio' => 'Finance Manager managing financial governance and transparent accounting.',
                'message' => null,
                'sort_order' => 4,
            ],
            [
                'name' => 'Umesh Prajapati',
                'designation' => 'Documentation Manager',
                'location' => 'Head Office, Kathmandu, Nepal',
                'role_group' => 'management',
                'photo' => 'umesh.webp',
                'bio' => 'Documentation Manager handling visa formalities, embassy attestations, and DoFE clearances.',
                'message' => null,
                'sort_order' => 5,
            ],
            [
                'name' => 'Lakpha Sherpa',
                'designation' => 'HR Manager',
                'location' => 'Head Office, Kathmandu, Nepal',
                'role_group' => 'management',
                'photo' => 'lakpha.webp',
                'bio' => 'HR Manager coordinating candidate sourcing, screening, and agent operations.',
                'message' => null,
                'sort_order' => 6,
            ],
        ];

        foreach ($members as $member) {
            LeadershipMember::query()->updateOrCreate(
                ['name' => $member['name']],
                $member + ['is_published' => true]
            );
        }
    }

    private function seedGallery(): void
    {
        $items = [
            ['title' => 'Head Office Team', 'caption' => 'Pashupati HR Solution Head Office team in Kathmandu', 'category' => 'team', 'image' => 'g1.webp', 'sort_order' => 1],
            ['title' => 'Recruitment & Operations Team', 'caption' => 'Dedicated operations and coordination specialists', 'category' => 'team', 'image' => 'g2.webp', 'sort_order' => 2],
            ['title' => 'Management & Field Specialists', 'caption' => 'Our recruitment and documentation officers', 'category' => 'team', 'image' => 'g3.webp', 'sort_order' => 3],
            ['title' => 'Branch Office Itahari', 'caption' => 'Regional candidate mobilization and coordination branch in Itahari', 'category' => 'office', 'image' => 'branch.webp', 'sort_order' => 4],
            ['title' => 'Kathmandu Head Office Reception', 'caption' => 'Welcoming candidates and international delegates at Battisputali-9, Gaushala', 'category' => 'office', 'image' => 'recp.webp', 'sort_order' => 5],
            ['title' => 'Corporate Building', 'caption' => 'Pashupati HR Solution Pvt. Ltd. office premises', 'category' => 'office', 'image' => 'building.webp', 'sort_order' => 6],
        ];

        foreach ($items as $item) {
            GalleryItem::query()->updateOrCreate(['title' => $item['title']], $item + ['is_published' => true]);
        }
    }

    private function seedDocuments(): void
    {
        $docs = [
            ['title' => 'Government License', 'slug' => 'government-license', 'category' => 'official_license', 'description' => 'Department of Foreign Employment License No. 1400/074/075 (Translated & Notarized)', 'file_path' => 'lic.jpg', 'file_type' => 'jpg', 'sort_order' => 1],
            ['title' => 'License Renewal Record', 'slug' => 'company-registration', 'category' => 'official_license', 'description' => 'Official Foreign Employment License Renewal Verification through 2027 AD', 'file_path' => 'regis.jpg', 'file_type' => 'jpg', 'sort_order' => 2],
            ['title' => 'PAN Certificate', 'slug' => 'pan-certificate', 'category' => 'official_license', 'description' => 'Permanent Account Number Registration Certificate (PAN: 606882402)', 'file_path' => 'PAN.jpg', 'file_type' => 'jpg', 'sort_order' => 3],
            ['title' => 'Ijajat Patra', 'slug' => 'ijajat-patra', 'category' => 'official_license', 'description' => 'Original Nepali Foreign Employment License (Ijajat Patra No. 1400/074/075)', 'file_path' => 'ijajatpatra.jpg', 'file_type' => 'jpg', 'sort_order' => 4],
            ['title' => 'Company Profile Brochure', 'slug' => 'company-profile', 'category' => 'download', 'description' => 'Official 20-page company profile and recruitment capabilities brochure (PDF)', 'file_path' => 'companyprofile.pdf', 'file_type' => 'pdf', 'sort_order' => 5],
            ['title' => 'Demand Letter – UAE (Dubai) PDF', 'slug' => 'demand-letter-dubai-pdf', 'category' => 'demand_letter', 'description' => 'Standard UAE Demand Letter, Power of Attorney, Contract & Agreement package (PDF)', 'file_path' => 'Dubai demand.pdf', 'file_type' => 'pdf', 'sort_order' => 6],
            ['title' => 'Demand Letter – Dubai (DOCX)', 'slug' => 'demand-letter-dubai-docx', 'category' => 'demand_letter', 'description' => 'Editable Dubai/UAE employer demand document template', 'file_path' => 'dubaidemand.docx', 'file_type' => 'docx', 'sort_order' => 7],
            ['title' => 'Demand Letter – Saudi Arabia (DOC)', 'slug' => 'demand-letter-saudi-doc', 'category' => 'demand_letter', 'description' => 'Approved Saudi Arabia demand document template', 'file_path' => 'saudidemand.doc', 'file_type' => 'doc', 'sort_order' => 8],
        ];

        foreach ($docs as $doc) {
            DocumentItem::query()->updateOrCreate(['slug' => $doc['slug']], $doc + ['is_published' => true]);
        }
    }

    private function seedPages(): void
    {
        $pages = [
            [
                'slug' => 'about-us',
                'title' => 'About Pashupati HR Solution',
                'subtitle' => 'Trusted manpower recruitment and HR solutions provider, committed to ethical recruitment and global workforce excellence.',
                'meta_title' => 'About Us | Pashupati HR Solution Pvt. Ltd.',
                'meta_description' => 'Learn about Pashupati HR Solution Pvt. Ltd., established in 2073 B.S. (2016 A.D.) under Gov. Lic. No. 1400/074/075 in Kathmandu, Nepal.',
                'content' => "<p>Pashupati HR Solution Pvt. Ltd. is a trustworthy manpower recruiting agency established under the Company Act 2021 and Foreign Employment Act, 2042 B.S. (1985 A.D.) and Regulation 2056 B.S. (1999 A.D.) under the license Number: 1400/074/075.</p>\n<p>Pashupati HR Solution Pvt. Ltd. was established in 2073 B.S. (2016 A.D.) with a vision and goal to explore the employment opportunities abroad for the qualified and deserving individuals from Nepal. The past experience which the organization gathered will be a guiding lesson for our future and where we stand now is due to the hard work, dedication and sense of quality service input by the high spirited team. This is what keeps us at the top of Nepalese Manpower Industry.</p>",
                'is_system' => true,
                'sort_order' => 1,
            ],
            [
                'slug' => 'vision-and-mission',
                'title' => 'Our Mission, Vision & Objectives',
                'subtitle' => 'Guided by ethical practices, transparency, and sustainable workforce growth for Nepal and global employers.',
                'meta_title' => 'Mission, Vision & Objectives | Pashupati HR Solution Pvt. Ltd.',
                'meta_description' => 'Discover the mission, vision, and objectives of Pashupati HR Solution Pvt. Ltd., connecting Nepalese talent with global employers.',
                'content' => "<h3>Our Mission</h3>\n<p>Pashupati HR Solution (P.) Ltd. specializes in helping to provide right human resources to the clients in all aspects/features of the business start-up cycle from concept to operation.</p>\n<h3>Our Vision</h3>\n<p>The vision of Pashupati HR Solution (P.) Ltd. is to be a recognized and well known leader in the region by fulfilling the dream of clients, i.e. foreign companies, via providing manpower recruiting services to foreign companies. This will assist to strengthen the financial condition of the country as well as the employers. It will further assist to achieve rapid profitable growth by ensuring that our clients' needs are satisfied in an efficient and cost effective manner.</p>",
                'is_system' => true,
                'sort_order' => 2,
            ],
            [
                'slug' => 'privacy-policy',
                'title' => 'Privacy Policy & Data Protection',
                'subtitle' => 'How Pashupati HR Solution Pvt. Ltd. collects, safeguards, and processes candidate, employer, and visitor information.',
                'meta_title' => 'Privacy Policy | Pashupati HR Solution Pvt. Ltd.',
                'meta_description' => 'Read the official Privacy Policy and Data Protection practices of Pashupati HR Solution Pvt. Ltd. (Nepal Gov. Lic. No. 1400/074/075).',
                'content' => "<h3>1. Regulatory Compliance & Commitment</h3>\n<p>Pashupati HR Solution Pvt. Ltd. (License No. 1400/074/075, Reg. No. 175331/074/075) is committed to protecting the privacy and personal data of job applicants, overseas employers, recruitment agents, and website visitors in accordance with the Foreign Employment Act of Nepal and applicable privacy standards.</p>\n<h3>2. Information We Collect</h3>\n<ul>\n<li><strong>Applicant & Candidate Information:</strong> Full name, passport number, MOFA details, job category, medical/Shram clearance status, and mandatory deployment documents submitted strictly for lawful foreign employment processing.</li>\n<li><strong>Employer & Contact Enquiries:</strong> Name, email address, phone number, company details, and enquiry message submitted via our contact form.</li>\n<li><strong>Portal Authentication & Security Logs:</strong> Encrypted session cookies, email verification OTP logs, trusted device tokens (when Remember Me is selected), and security audit logs to protect accounts against unauthorized access.</li>\n</ul>\n<h3>3. Protection of Sensitive Candidate Documents</h3>\n<p>Clearance dossier uploads (Passports, Visas, Contracts, Airline Tickets, Shram, SSF Payments, and Majurinama) are stored in non-public, access-controlled server storage and are accessible exclusively to authorized recruitment personnel.</p>\n<h3>4. Data Sharing & Retention</h3>\n<p>Candidate information is shared solely with verified foreign employers, authorized medical centers, relevant embassies, and the Department of Foreign Employment of Nepal for legitimate visa and immigration clearance. We never sell personal data to third parties.</p>\n<h3>5. Your Rights & Contact</h3>\n<p>To request correction or removal of your personal information, please contact our Head Office at Battisputali-9 (Bijay Chowk), Gaushala, Kathmandu, Nepal, email <strong>pashupatihr17@gmail.com</strong>, or call <strong>+977-01-5923100</strong>.</p>",
                'is_system' => true,
                'sort_order' => 3,
            ],
            [
                'slug' => 'employer-documentation-guide',
                'title' => 'Required Documents for Foreign Employers',
                'subtitle' => 'Mandatory legal documentation checklist for hiring Nepalese workforce through Pashupati HR Solution Pvt. Ltd.',
                'meta_title' => 'Employer Documentation Guide | Pashupati HR Solution Pvt. Ltd.',
                'meta_description' => 'Required recruitment documents for foreign employers: Demand Letter, Power of Attorney, Guarantee Letter, Agency Agreement, and Employment Contract.',
                'content' => "<ul>\n<li><strong>Demand Letter:</strong> Formal letter issued by the employer detailing job categories, number of workers, monthly salary, contract period, working hours, and facilities (accommodation, food, medical, air passage).</li>\n<li><strong>Power of Attorney:</strong> Authorizing Pashupati HR Solution Pvt. Ltd. (Lic. No. 1400/074/075) to recruit and complete formalities with embassies and the Government of Nepal.</li>\n<li><strong>Guarantee Letter:</strong> Addressed to the Director General, Department of Foreign Employment, Nepal guaranteeing the job terms and host-country placement.</li>\n<li><strong>Agency / Service Agreement:</strong> Inter-party agreement setting transparent terms and conditions between the employer and Pashupati HR Solution Pvt. Ltd.</li>\n<li><strong>Employment Contract:</strong> Bilateral employment contract covering terms, salary, lodging, food, medical care, and insurance.</li>\n</ul>",
                'is_system' => false,
                'sort_order' => 4,
            ],
        ];

        foreach ($pages as $page) {
            Page::query()->updateOrCreate(['slug' => $page['slug']], $page + ['is_published' => true]);
        }
    }
}
