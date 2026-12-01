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
                'phone' => '(919) 555-4504',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@helixgateru.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(919) 555-4504',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'researchops@helixgateru.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(919) 555-4504',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Helixgate Research University',
            'company_phone' => '(919) 555-4504',
            'company_email' => 'hello@helixgateru.example',
            'whatsapp' => '19195554504',
            'service_area' => 'Durham, Chapel Hill, Raleigh, Cary & Research Triangle',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Annual Undergraduate Tuition', 'sku' => 'HRU-UG-TU', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 12450, 'stock_qty' => 999],
            ['name' => 'Graduate Research Stipend Block', 'sku' => 'HRU-GR-ST', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 2800, 'stock_qty' => 999],
            ['name' => 'Admissions Application Fee', 'sku' => 'HRU-ADM', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 75, 'stock_qty' => 999],
            ['name' => 'On-Campus Housing Contract (semester)', 'sku' => 'HRU-HOU', 'category' => 'service', 'unit_cost' => 200, 'unit_price' => 4850, 'stock_qty' => 999],
            ['name' => 'Student Services Wellness Pack', 'sku' => 'HRU-SS-WL', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 120, 'stock_qty' => 999],
            ['name' => 'Continuing Ed Certificate Cohort', 'sku' => 'HRU-CE-CERT', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 890, 'stock_qty' => 999],
            ['name' => 'Campus ID Card & Key Bundle', 'sku' => 'HRU-ID', 'category' => 'supplies', 'unit_cost' => 500, 'unit_price' => 0, 'stock_qty' => 25],
            ['name' => 'Registrar Transcript Request', 'sku' => 'HRU-TRN', 'category' => 'supplies', 'unit_cost' => 120, 'unit_price' => 0, 'stock_qty' => 12],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Avery Lin', 'email' => 'avery.lin@example.com', 'phone' => '(919) 555-4611', 'company' => null, 'city' => 'Durham', 'state' => 'NC', 'zip' => '27708', 'address' => '18 College Walk'],
            ['name' => 'Durham Alumni Council', 'email' => 'alumni@helixgateru.example', 'phone' => '(919) 555-4620', 'company' => 'Durham Alumni Council', 'city' => 'Durham', 'state' => 'NC', 'zip' => '27708', 'address' => '200 University Plaza'],
            ['name' => 'Jordan Patel', 'email' => 'jordan.patel@example.com', 'phone' => '(919) 555-4599', 'company' => null, 'city' => 'Durham', 'state' => 'NC', 'zip' => '27708', 'address' => '44 Scholar Lane'],
            ['name' => 'Triangle Research Partners', 'email' => 'partners@trianglelabs.example', 'phone' => '(919) 555-4588', 'company' => 'Triangle Research Partners', 'city' => 'Durham', 'state' => 'NC', 'zip' => '27708', 'address' => '90 Innovation Way'],
            ['name' => 'Central Iowa Workforce Board', 'email' => 'workforce@ciowork.example', 'phone' => '(919) 555-4577', 'company' => 'Central Iowa Workforce Board', 'city' => 'Durham', 'state' => 'NC', 'zip' => '27708', 'address' => '500 State Street'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Admissions packet — Lin', 'service_type' => 'admissions', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 75],
            ['customer' => 1, 'title' => 'Undergraduate advising — Alumni Council', 'service_type' => 'undergraduate', 'status' => 'in_progress', 'sq_ft' => 12, 'quoted_amount' => 14940],
            ['customer' => 2, 'title' => 'Graduate lab onboarding — Patel', 'service_type' => 'graduate', 'status' => 'quoted', 'sq_ft' => 3, 'quoted_amount' => 8400],
            ['customer' => 3, 'title' => 'Housing contract — Research Partners', 'service_type' => 'housing', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 4850, 'final_amount' => 4850],
            ['customer' => 4, 'title' => 'Continuing ed cohort — Workforce Board', 'service_type' => 'continuing', 'status' => 'invoiced', 'sq_ft' => 28, 'quoted_amount' => 24920, 'final_amount' => 24920],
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
                    'notes' => 'Seeded demo job for Helixgate ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (0.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2) : 0,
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
            ['title' => 'Admissions consult — Avery Lin'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'admissions',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Student services — Jordan Patel'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[3]->id,
                'type' => 'student_services',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Admissions Checklists Beat Inbox Chaos',
                'excerpt' => 'Committees need one source of truth.',
                'cover' => 'https://images.unsplash.com/photo-1522071822681-64f3fbb4d738?auto=format&fit=crop&w=1200&q=80',
                'body' => "Helixgate publishes document queues on the student portal before review meetings.",
            ],
            [
                'title' => 'Degree Audits Should Match Adviser Notes',
                'excerpt' => 'Registrars and faculty must read the same map.',
                'cover' => 'https://images.unsplash.com/photo-1563986768605-3224143b9007?auto=format&fit=crop&w=1200&q=80',
                'body' => "ERP program pages sync catalog years advisers and clearance desks both trust.",
            ],
            [
                'title' => 'Housing Holds Belong on the Registrar Timeline',
                'excerpt' => 'Students deserve one status screen.',
                'cover' => 'https://images.unsplash.com/photo-1497366216548-37526070237c?auto=format&fit=crop&w=1200&q=80',
                'body' => "Housing contracts and registration holds merge on a single ERP student dashboard.",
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
            ['category' => 'issues', 'title' => 'Student missing transcript in admissions queue', 'body' => "1. Request official PDF.
2. Log receipt date.
3. Notify committee.
4. Update portal checklist."],
            ['category' => 'issues', 'title' => 'Housing contract conflicts with course overload', 'body' => "Escalate to registrar; adjust hold flags; confirm room assignment before add/drop deadline."],
            ['category' => 'guides', 'title' => 'First semester after admissions offer', 'body' => "1. Pay deposit.
2. Complete housing survey.
3. Meet adviser.
4. Register courses.
5. Activate campus ID."],
            ['category' => 'guides', 'title' => 'From continuing ed to degree-seeking status', 'body' => "Finish certificate cohort.
Apply via admissions.
Transfer ERP profile.
Meet registrar."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add students and programs.
2. Create admissions and research jobs.
3. Schedule appointments.
4. Track housing and supplies.
5. Invoice tuition.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: admissions, programs, invoices, housing.
Staff: student services and appointment updates."],
            ['category' => 'issues', 'title' => 'Graduate stipend row out of sync with registrar', 'body' => "Reconcile enrollment term; update stipend job; notify sponsored projects."],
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
    }
}
