<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(206) 555-0197',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@stackridgebootcamp.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(206) 555-0197',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'admissions@stackridgebootcamp.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(206) 555-0197',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Stackridge Bootcamp',
            'company_phone' => '(206) 555-0197',
            'company_email' => 'hello@stackridgebootcamp.example',
            'whatsapp' => '12065550197',
            'service_area' => 'Seattle, Bellevue, Tacoma, Redmond & Greater Puget Sound',
            'tax_rate' => '10.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Full-Stack Cohort Tuition', 'sku' => 'CODE-FS', 'category' => 'service', 'unit_cost' => 2200, 'unit_price' => 12900, 'stock_qty' => 999],
            ['name' => 'Evening Track Term', 'sku' => 'CODE-EVE', 'category' => 'service', 'unit_cost' => 1600, 'unit_price' => 8900, 'stock_qty' => 999],
            ['name' => 'Mentorship Block (8 hrs)', 'sku' => 'CODE-MEN', 'category' => 'service', 'unit_cost' => 320, 'unit_price' => 960, 'stock_qty' => 999],
            ['name' => 'Career Services Pack', 'sku' => 'CODE-CAR', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 549, 'stock_qty' => 999],
            ['name' => 'Prep Workshop Seat', 'sku' => 'CODE-PREP', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 149, 'stock_qty' => 999],
            ['name' => 'Laptop Loaner Kit', 'sku' => 'SUP-LAP', 'category' => 'supplies', 'unit_cost' => 420, 'unit_price' => 0, 'stock_qty' => 18],
            ['name' => 'Employer Demo Day Seat', 'sku' => 'CODE-DEMO', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 75, 'stock_qty' => 999],
            ['name' => 'Git Fundamentals Add-on', 'sku' => 'CODE-GIT', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 120, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Jordan Lee', 'email' => 'jordan.lee@example.com', 'phone' => '(206) 555-3501', 'company' => null, 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98109', 'address' => '400 Westlake Ave N'],
            ['name' => 'Aisha Rahman', 'email' => 'aisha@bellevueops.example', 'phone' => '(425) 555-3510', 'company' => 'Bellevue Ops Hub', 'city' => 'Bellevue', 'state' => 'WA', 'zip' => '98004', 'address' => '10500 NE 8th St'],
            ['name' => 'Chris Nguyen', 'email' => 'ops@tacomaworkforce.example', 'phone' => '(253) 555-3599', 'company' => 'Tacoma Workforce', 'city' => 'Tacoma', 'state' => 'WA', 'zip' => '98402', 'address' => '950 Pacific Ave'],
            ['name' => 'Samira Patel', 'email' => 'samira.patel@example.com', 'phone' => '(206) 555-3188', 'company' => null, 'city' => 'Redmond', 'state' => 'WA', 'zip' => '98052', 'address' => '16071 Cleveland St'],
            ['name' => 'Evan Brooks', 'email' => 'evan@pugetsoundstartups.example', 'phone' => '(206) 555-3177', 'company' => 'Puget Sound Startups', 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98101', 'address' => '1201 2nd Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Full-stack cohort — Lee', 'service_type' => 'fullstack', 'status' => 'scheduled', 'sq_ft' => 480, 'quoted_amount' => 12900],
            ['customer' => 1, 'title' => 'Evening track — Bellevue Ops', 'service_type' => 'evening', 'status' => 'in_progress', 'sq_ft' => 320, 'quoted_amount' => 26700],
            ['customer' => 2, 'title' => 'Career pack — Tacoma Workforce', 'service_type' => 'career', 'status' => 'quoted', 'sq_ft' => 8, 'quoted_amount' => 2745],
            ['customer' => 3, 'title' => 'Mentorship — Patel capstone', 'service_type' => 'mentor', 'status' => 'completed', 'sq_ft' => 8, 'quoted_amount' => 960, 'final_amount' => 960],
            ['customer' => 4, 'title' => 'Demo day — Puget Sound Startups', 'service_type' => 'demo_day', 'status' => 'invoiced', 'sq_ft' => 6, 'quoted_amount' => 450, 'final_amount' => 450],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo job for Stackridge ERP.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (10.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'Admissions interview — Jordan Lee'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'intake',
                'starts_at' => now()->addDays(1)->setTime(11, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Project lab — Bellevue evening cohort'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'lab',
                'starts_at' => now()->addDays(2)->setTime(18, 0),
                'ends_at' => now()->addDays(2)->setTime(21, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'What Hiring Partners Ask Stackridge Grads',
                'excerpt' => 'Repos and reviews beat vague certificates.',
                'cover' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1200&q=80',
                'body' => "Puget Sound teams want shipped projects, mentor notes, and reliable attendance — we document all three.",
            ],
            [
                'title' => 'Evening Tracks Without Losing Momentum',
                'excerpt' => 'Homework needs one record.',
                'cover' => 'https://images.unsplash.com/photo-1498050108023-c44161f42dfe?auto=format&fit=crop&w=1200&q=80',
                'body' => "ERP enrollments keep paycheck schedules and lab checkpoints visible.",
            ],
            [
                'title' => 'Laptop Loaners That Keep Cohorts Honest',
                'excerpt' => 'Missing gear stalls whole pods.',
                'cover' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=1200&q=80',
                'body' => "Inventory checkouts keep Saturday labs moving.",
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = [
            ['category' => 'issues', 'title' => 'Student behind on weekly project', 'body' => "1. Schedule mentor hour.
2. Narrow scope.
3. Update checkpoint.
4. Note on enrollment."],
            ['category' => 'issues', 'title' => 'Missed evening lab', 'body' => "Mark attendance; offer make-up seat; sync homework deadline."],
            ['category' => 'guides', 'title' => 'First week bootcamp checklist', 'body' => "1. Environment setup.
2. Git workflow.
3. Mentor intro.
4. Capstone theme pick."],
            ['category' => 'guides', 'title' => 'From enrollment to demo day', 'body' => "Cohort.
Projects.
Mentor reviews.
Career pack.
Demo day.
Offer follow-up."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add students.
2. Create cohort jobs.
3. Schedule labs/mentors.
4. Track loaners.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: cohorts, inventory, invoices, scheduling.
Staff: classroom and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Laptop loaner qty zero mid-cohort', 'body' => "Recount closet. Check open checkouts. Adjust stock and re-link loaner SKUs."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }

        $this->call(BusinessOpsSeeder::class);
    }
}
