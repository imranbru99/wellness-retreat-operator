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
                'phone' => '(928) 555-1404',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@redmesawellness.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(928) 555-1404',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'care@redmesawellness.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(928) 555-1404',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Redmesa Wellness Retreats',
            'company_phone' => '(928) 555-1404',
            'company_email' => 'hello@redmesawellness.example',
            'whatsapp' => '19285551404',
            'service_area' => 'Sedona, Village of Oak Creek & Verde Valley campuses',
            'tax_rate' => '9.35',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Cohort Brief', 'sku' => 'RM-BRIEF', 'category' => 'service', 'unit_cost' => 30, 'unit_price' => 280, 'stock_qty' => 999],
            ['name' => 'Spa Program Desk', 'sku' => 'RM-SPA', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 340, 'stock_qty' => 999],
            ['name' => 'Breathwork Stack', 'sku' => 'RM-BREATH', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 160, 'stock_qty' => 999],
            ['name' => 'Nutrition Itinerary', 'sku' => 'RM-NUT', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 260, 'stock_qty' => 999],
            ['name' => 'Amenity Kit Routing', 'sku' => 'RM-KIT', 'category' => 'service', 'unit_cost' => 22, 'unit_price' => 70, 'stock_qty' => 999],
            ['name' => 'Robes Credit Pack', 'sku' => 'RM-ROBE', 'category' => 'supplies', 'unit_cost' => 45, 'unit_price' => 0, 'stock_qty' => 30],
            ['name' => 'Sound Bath Add-On', 'sku' => 'RM-SOUND', 'category' => 'service', 'unit_cost' => 28, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Retreat-Week Support Day', 'sku' => 'RM-SUP', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 110, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Ava Stone', 'email' => 'ava@example.com', 'phone' => '(928) 555-3301', 'company' => null, 'city' => 'Sedona', 'state' => 'AZ', 'zip' => '86336', 'address' => '160 Portal Ln'],
            ['name' => 'Noah Reed', 'email' => 'noah@oakcreekwell.example', 'phone' => '(928) 555-3310', 'company' => 'Oak Creek Wellness Club', 'city' => 'Village of Oak Creek', 'state' => 'AZ', 'zip' => '86351', 'address' => '55 Bell Rock Blvd'],
            ['name' => 'Maya Ortiz', 'email' => 'ops@verdevalley.example', 'phone' => '(928) 555-3399', 'company' => 'Verde Valley Collective', 'city' => 'Cottonwood', 'state' => 'AZ', 'zip' => '86326', 'address' => '101 N Main St'],
            ['name' => 'Leo Kim', 'email' => 'leo.kim@example.com', 'phone' => '(928) 555-3188', 'company' => null, 'city' => 'Sedona', 'state' => 'AZ', 'zip' => '86336', 'address' => '2675 W State Route 89A'],
            ['name' => 'Ivy Chen', 'email' => 'ivy@redrockretreat.example', 'phone' => '(928) 555-3177', 'company' => 'Red Rock Retreat Network', 'city' => 'Sedona', 'state' => 'AZ', 'zip' => '86336', 'address' => '90 Soldier Pass Rd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Brief - Stone', 'service_type' => 'brief', 'status' => 'scheduled', 'sq_ft' => 5, 'quoted_amount' => 280],
            ['customer' => 1, 'title' => 'Spa - Oak Creek', 'service_type' => 'spa', 'status' => 'in_progress', 'sq_ft' => 4, 'quoted_amount' => 340],
            ['customer' => 2, 'title' => 'Nutrition - Verde Valley', 'service_type' => 'nutrition', 'status' => 'quoted', 'sq_ft' => 5, 'quoted_amount' => 260],
            ['customer' => 3, 'title' => 'Breath - Kim', 'service_type' => 'breath', 'status' => 'completed', 'sq_ft' => 3, 'quoted_amount' => 160, 'final_amount' => 160],
            ['customer' => 4, 'title' => 'Amenity - Red Rock', 'service_type' => 'amenity', 'status' => 'invoiced', 'sq_ft' => 2, 'quoted_amount' => 70, 'final_amount' => 70],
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
                    'notes' => 'Seeded demo job for Redmesa ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (9.35/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+9.35/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+9.35/100), 2) : 0,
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
            ['title' => 'Brief - Stone'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'brief',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Spa - Oak Creek'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'spa',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Cohort Briefs Need Spa Windows on Day One',
                'excerpt' => 'A vague room list creates remakes.',
                'cover' => 'https://images.unsplash.com/photo-1616394584738-fc6e612e71b9?auto=format&fit=crop&w=1200&q=80',
                'body' => "Redmesa keeps therapist holds and room notes on one Sedona board.",
            ],
            [
                'title' => 'Nutrition Itineraries Fail Without Dietary Notes',
                'excerpt' => 'A meal theme alone is not a retreat plan.',
                'cover' => 'https://images.unsplash.com/photo-1560750588-73207b1ef5b6?auto=format&fit=crop&w=1200&q=80',
                'body' => "Nutrition jobs attach kitchen windows before arrival.",
            ],
            [
                'title' => 'Amenity Routing Needs Inventory Credits',
                'excerpt' => 'Group chats lose robe counts.',
                'cover' => 'https://images.unsplash.com/photo-1598440947619-2c35fc9aa908?auto=format&fit=crop&w=1200&q=80',
                'body' => "Amenity jobs publish credits per cohort.",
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
            ['category' => 'issues', 'title' => 'Therapist window closed after rooms locked', 'body' => "Open the spa desk, book an alternate modality, then update the cohort."],
            ['category' => 'issues', 'title' => 'Dietary note missing mid-retreat', 'body' => "Pull the nutrition itinerary, reissue kitchen notes, then confirm with hosts."],
            ['category' => 'guides', 'title' => 'First cohort brief checklist', 'body' => "1. List rooms and goals.
2. Note guest count.
3. Share spa windows.
4. Flag nutrition budget band."],
            ['category' => 'guides', 'title' => 'From brief to integration', 'body' => "Brief.
Spa desk.
Breathwork stack.
Nutrition.
Amenity kits.
Retreat-week support.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add guests.
2. Create cohorts.
3. Schedule briefs.
4. Track amenity packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: trips, inventory, invoices, scheduling.
Staff: booking status and guest updates."],
            ['category' => 'troubleshoot', 'title' => 'Robes inventory shows zero mid-retreat', 'body' => "Reconcile issued packs against open cohorts, restock, and pause add-ons until counts match."],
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
    }
}
