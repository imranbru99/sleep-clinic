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
                'phone' => '(503) 555-0148',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@lumenrestsleep.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(503) 555-0148',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'devices@lumenrestsleep.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(503) 555-0148',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Lumenrest Sleep Clinic',
            'company_phone' => '(503) 555-0148',
            'company_email' => 'hello@lumenrestsleep.example',
            'whatsapp' => '15035550148',
            'service_area' => 'Portland, Beaverton, Hillsboro, Vancouver WA & metro',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Sleep Consult Visit', 'sku' => 'SLP-CONSULT', 'category' => 'service', 'unit_cost' => 95, 'unit_price' => 240, 'stock_qty' => 999],
            ['name' => 'Home Sleep Test Kit Rental', 'sku' => 'SLP-HSAT', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 320, 'stock_qty' => 999],
            ['name' => 'CPAP Onboarding Visit', 'sku' => 'SLP-CPAP', 'category' => 'service', 'unit_cost' => 70, 'unit_price' => 210, 'stock_qty' => 999],
            ['name' => 'CPAP Machine (loaner day)', 'sku' => 'EQ-CPAP', 'category' => 'equipment', 'unit_cost' => 25, 'unit_price' => 0, 'stock_qty' => 18],
            ['name' => 'Mask Interface Kit', 'sku' => 'SUP-MASK', 'category' => 'supplies', 'unit_cost' => 22, 'unit_price' => 65, 'stock_qty' => 50],
            ['name' => 'Hose & Filter Pack', 'sku' => 'SUP-HOSE', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 35, 'stock_qty' => 80],
            ['name' => 'Sleep Diary Pack', 'sku' => 'DOC-DIARY', 'category' => 'supplies', 'unit_cost' => 4, 'unit_price' => 0, 'stock_qty' => 200],
            ['name' => 'CBT-I Session Block', 'sku' => 'SLP-CBTI', 'category' => 'service', 'unit_cost' => 85, 'unit_price' => 195, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Theo Brooks', 'email' => 'theo@example.com', 'phone' => '(503) 555-3301', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97204', 'address' => '1000 SW Broadway'],
            ['name' => 'Nina Park', 'email' => 'nina@cascadeprimary.com', 'phone' => '(503) 555-3310', 'company' => 'Cascade Primary Care', 'city' => 'Beaverton', 'state' => 'OR', 'zip' => '97005', 'address' => '3800 SW Cedar Hills Blvd'],
            ['name' => 'Luis Ortega', 'email' => 'ops@hillsboropulm.com', 'phone' => '(503) 555-3399', 'company' => 'Hillsboro Pulmonary Group', 'city' => 'Hillsboro', 'state' => 'OR', 'zip' => '97123', 'address' => '333 SE Washington St'],
            ['name' => 'Ava Kim', 'email' => 'ava.kim@example.com', 'phone' => '(503) 555-3188', 'company' => null, 'city' => 'Vancouver', 'state' => 'WA', 'zip' => '98660', 'address' => '401 W 8th St'],
            ['name' => 'Chris Nguyen', 'email' => 'chris@rivercityhr.org', 'phone' => '(503) 555-3177', 'company' => 'River City HR Coop', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97209', 'address' => '421 NW 10th Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'HSAT — Theo snoring workup', 'service_type' => 'hsat', 'status' => 'scheduled', 'sq_ft' => 2, 'quoted_amount' => 320],
            ['customer' => 1, 'title' => 'CPAP onboarding — Cascade referral', 'service_type' => 'cpap', 'status' => 'in_progress', 'sq_ft' => 3, 'quoted_amount' => 640],
            ['customer' => 2, 'title' => 'Mask refit — leak complaints', 'service_type' => 'mask_fit', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 95],
            ['customer' => 3, 'title' => 'CBT-I pathway — Ava', 'service_type' => 'cbti', 'status' => 'completed', 'sq_ft' => 6, 'quoted_amount' => 1170, 'final_amount' => 1140],
            ['customer' => 4, 'title' => 'In-lab referral package', 'service_type' => 'lab_ref', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 180, 'final_amount' => 175],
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
                    'notes' => 'Seeded demo job for Lumenrest ERP.',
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
            ['title' => 'Consult — Theo Brooks'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Device clinic — Cascade referral'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'device',
                'starts_at' => now()->addDays(2)->setTime(17, 0),
                'ends_at' => now()->addDays(2)->setTime(19, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'When Home Sleep Testing Is Enough',
                'excerpt' => 'Clinical fit beats defaulting to the lab.',
                'cover' => 'https://images.unsplash.com/photo-1520206183501-b80df61043c5?auto=format&fit=crop&w=1200&q=80',
                'body' => "Lumenrest uses HSAT when pretest probability supports it, then escalates only if results are incomplete.",
            ],
            [
                'title' => 'CPAP Adherence Starts at Mask Fit',
                'excerpt' => 'Comfort is a clinical outcome.',
                'cover' => 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=1200&q=80',
                'body' => "We schedule early refits so leak frustration does not end therapy in week two.",
            ],
            [
                'title' => 'Insomnia Pathways Without Gadget-First Thinking',
                'excerpt' => 'CBT-I belongs in the plan early.',
                'cover' => 'https://images.unsplash.com/photo-1631815588090-d4bfec5b1ccb?auto=format&fit=crop&w=1200&q=80',
                'body' => "Behavioral sessions are tracked like device onboarding — with goals and follow-ups.",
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
            ['category' => 'issues', 'title' => 'HSAT sensors fell off overnight', 'body' => "1. Reissue kit with coaching.
2. Note skin or placement issues.
3. Reschedule download.
4. Update the case timeline."],
            ['category' => 'issues', 'title' => 'CPAP adherence below target', 'body' => "Book mask refit, review pressure comfort, and set a short adherence check call."],
            ['category' => 'guides', 'title' => 'Prep for home sleep test night', 'body' => "1. Avoid alcohol if instructed.
2. Charge sensors.
3. Place sensors as coached.
4. Return kit on time."],
            ['category' => 'guides', 'title' => 'From consult to therapy', 'body' => "Consult.
Test.
Interpretation.
Therapy choice.
Onboarding.
Adherence checks.
Invoice closed."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add patients.
2. Create a sleep plan job.
3. Schedule consults and device clinics.
4. Track DME inventory.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: cases, inventory, invoices, scheduling.
Staff: device clinic and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Mask inventory shows loaned after return', 'body' => "Close equipment holds on completed jobs. Adjust stock after physical count."],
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
