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
                'phone' => '(512) 555-0134',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@pulpguardshredding.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(512) 555-0134',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'routes@pulpguardshredding.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(512) 555-0134',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Pulpguard Shredding',
            'company_phone' => '(512) 555-0134',
            'company_email' => 'hello@pulpguardshredding.example',
            'whatsapp' => '15125550134',
            'service_area' => 'Austin, Round Rock, Cedar Park, Georgetown & Greater Central Texas',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Mobile Shred — Half Truck', 'sku' => 'SHRED-MOB-HF', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 425, 'stock_qty' => 40],
            ['name' => 'Mobile Shred — Full Truck', 'sku' => 'SHRED-MOB-FL', 'category' => 'service', 'unit_cost' => 280, 'unit_price' => 695, 'stock_qty' => 30],
            ['name' => 'Plant Destruction — Per Box', 'sku' => 'SHRED-PLT-BX', 'category' => 'service', 'unit_cost' => 4, 'unit_price' => 12, 'stock_qty' => 500],
            ['name' => 'Console Bin Rental (mo)', 'sku' => 'SHRED-BIN-CS', 'category' => 'rental', 'unit_cost' => 8, 'unit_price' => 22, 'stock_qty' => 200],
            ['name' => 'Tote Bin Rental (mo)', 'sku' => 'SHRED-BIN-TT', 'category' => 'rental', 'unit_cost' => 12, 'unit_price' => 32, 'stock_qty' => 150],
            ['name' => 'Hard Drive Destruction', 'sku' => 'SHRED-HDD-1', 'category' => 'service', 'unit_cost' => 8, 'unit_price' => 25, 'stock_qty' => 300],
            ['name' => 'Certificate Pack — Monthly', 'sku' => 'SHRED-COD-MO', 'category' => 'service', 'unit_cost' => 15, 'unit_price' => 45, 'stock_qty' => 80],
            ['name' => 'Office Purge Staging Day', 'sku' => 'SHRED-PURGE', 'category' => 'service', 'unit_cost' => 350, 'unit_price' => 890, 'stock_qty' => 20],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Elena Ruiz', 'email' => 'elena@hillcounsellp.example', 'phone' => '(512) 555-2201', 'company' => 'Hill Counsel LLP', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78701', 'address' => '301 Congress Ave'],
            ['name' => 'Marcus Webb', 'email' => 'marcus@lakedistrictclinic.example', 'phone' => '(512) 555-2210', 'company' => 'Lake District Clinic', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78746', 'address' => '4201 Bee Cave Rd'],
            ['name' => 'Priya Shah', 'email' => 'priya@roundrockmuni.gov', 'phone' => '(512) 555-2299', 'company' => 'City of Round Rock Records', 'city' => 'Round Rock', 'state' => 'TX', 'zip' => '78664', 'address' => '221 E Main St'],
            ['name' => 'Jonah Blake', 'email' => 'jonah.blake@example.com', 'phone' => '(512) 555-2288', 'company' => null, 'city' => 'Cedar Park', 'state' => 'TX', 'zip' => '78613', 'address' => '1100 Cypress Creek Rd'],
            ['name' => 'Sofia Alvarez', 'email' => 'sofia@texasmfops.example', 'phone' => '(512) 555-2277', 'company' => 'Texas Multifamily Ops', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78758', 'address' => '12301 Research Blvd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Mobile route — Hill Counsel quarterly', 'service_type' => 'mobile', 'status' => 'scheduled', 'sq_ft' => 2400, 'quoted_amount' => 4250],
            ['customer' => 1, 'title' => 'Bin program — Lake District clinics', 'service_type' => 'bins', 'status' => 'in_progress', 'sq_ft' => 18, 'quoted_amount' => 3960],
            ['customer' => 2, 'title' => 'Plant purge — Round Rock records wing', 'service_type' => 'plant', 'status' => 'quoted', 'sq_ft' => 180, 'quoted_amount' => 2160],
            ['customer' => 3, 'title' => 'HDD wipe — Blake home office', 'service_type' => 'media', 'status' => 'completed', 'sq_ft' => 12, 'quoted_amount' => 300, 'final_amount' => 300],
            ['customer' => 4, 'title' => 'COD pack — Multifamily portfolio', 'service_type' => 'cod', 'status' => 'invoiced', 'sq_ft' => 6, 'quoted_amount' => 270, 'final_amount' => 270],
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
                    'notes' => 'Seeded demo job for Pulpguard ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2) : 0,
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
            ['title' => 'Route survey — Hill Counsel'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Purge staging — Round Rock'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'site',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Locked Bins Beat Desk-Side Boxes',
                'excerpt' => 'Open boxes become hallway clutter.',
                'cover' => 'https://images.unsplash.com/photo-1568667256549-094345857637?auto=format&fit=crop&w=1200&q=80',
                'body' => "Pulpguard ties every console to a site card so swaps and seals stay auditable.",
            ],
            [
                'title' => 'Certificates Auditors Actually Accept',
                'excerpt' => 'A COD without job IDs fails review.',
                'cover' => 'https://images.unsplash.com/photo-1450101499163-c8848c66ca85?auto=format&fit=crop&w=1200&q=80',
                'body' => "We issue certificates from completed Filament jobs with weight, operator, and date.",
            ],
            [
                'title' => 'Hard Drives Are Not Paper',
                'excerpt' => 'Media needs different language.',
                'cover' => 'https://images.unsplash.com/photo-1586281380349-632531db7ed4?auto=format&fit=crop&w=1200&q=80',
                'body' => "Drive destruction SKUs keep IT and HIPAA teams from mixing paper CODs with media.",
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
            ['category' => 'issues', 'title' => 'Bin overflow before next route', 'body' => "1. Log overflow on the site card.
2. Schedule emergency pickup.
3. Add tote rental if recurring.
4. Note seal condition."],
            ['category' => 'issues', 'title' => 'Missing certificate after plant drop', 'body' => "Confirm tote IDs on the job, regenerate COD from completed status, email client from invoice."],
            ['category' => 'guides', 'title' => 'Preparing an Austin office for first shred', 'body' => "1. Map retention vs destroy piles.
2. Count boxes or request bin survey.
3. Confirm witness preference.
4. Set billing contact."],
            ['category' => 'guides', 'title' => 'From quote to certificate', 'body' => "Survey.
Quote.
Route or plant job.
Destruction.
COD.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add client sites.
2. Create a shred job.
3. Schedule routes.
4. Track bin inventory.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: jobs, inventory, invoices, scheduling.
Staff: route notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Bin inventory shows zero consoles', 'body' => "Return bins on completed swaps. Adjust after count. Check open jobs holding stock."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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
