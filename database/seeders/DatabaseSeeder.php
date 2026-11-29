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
                'phone' => '(541) 555-3001',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@axlespan.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(541) 555-3001',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'tours@axlespan.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(541) 555-3001',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Axlespan Van Tours',
            'company_phone' => '(541) 555-3001',
            'company_email' => 'hello@axlespan.example',
            'whatsapp' => '15415553001',
            'service_area' => 'Bend, Central Oregon & Pacific Northwest van-life corridors',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Route Brief', 'sku' => 'AX-BRIEF', 'category' => 'service', 'unit_cost' => 32, 'unit_price' => 285, 'stock_qty' => 999],
            ['name' => 'Campsite Match Desk', 'sku' => 'AX-CAMP', 'category' => 'service', 'unit_cost' => 24, 'unit_price' => 460, 'stock_qty' => 999],
            ['name' => 'Desert Stack', 'sku' => 'AX-DESERT', 'category' => 'service', 'unit_cost' => 38, 'unit_price' => 195, 'stock_qty' => 999],
            ['name' => 'Kit Routing', 'sku' => 'AX-KIT', 'category' => 'service', 'unit_cost' => 42, 'unit_price' => 90, 'stock_qty' => 999],
            ['name' => 'Transfer Logistics', 'sku' => 'AX-XFER', 'category' => 'service', 'unit_cost' => 26, 'unit_price' => 140, 'stock_qty' => 999],
            ['name' => 'Van-Life Credit Pack', 'sku' => 'AX-VAN', 'category' => 'supplies', 'unit_cost' => 78, 'unit_price' => 0, 'stock_qty' => 46],
            ['name' => 'Private Planner Add-On', 'sku' => 'AX-PRIV', 'category' => 'service', 'unit_cost' => 12, 'unit_price' => 215, 'stock_qty' => 999],
            ['name' => 'Trip-Week Support Day', 'sku' => 'AX-SUP', 'category' => 'service', 'unit_cost' => 12, 'unit_price' => 95, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Jordan Hale', 'email' => 'jordan@example.com', 'phone' => '(541) 555-3901', 'company' => null, 'city' => 'Bend', 'state' => 'OR', 'zip' => '97703', 'address' => '920 NW Bond St'],
            ['name' => 'Sam Ortiz', 'email' => 'sam@cascadesvan.example', 'phone' => '(541) 555-3910', 'company' => 'Cascades Van Collective', 'city' => 'Redmond', 'state' => 'OR', 'zip' => '97756', 'address' => '100 SW Cascade Ave'],
            ['name' => 'Riley Quinn', 'email' => 'ops@highdesertserve.example', 'phone' => '(541) 555-3999', 'company' => 'High Desert Serve Collective', 'city' => 'Sisters', 'state' => 'OR', 'zip' => '97759', 'address' => '200 E Cascade Ave'],
            ['name' => 'Casey Ng', 'email' => 'casey.ng@example.com', 'phone' => '(541) 555-3188', 'company' => null, 'city' => 'Sunriver', 'state' => 'OR', 'zip' => '97707', 'address' => '222 Abbot Dr'],
            ['name' => 'Avery Brooks', 'email' => 'avery@axlespannen.example', 'phone' => '(541) 555-3177', 'company' => 'Axlespan Network', 'city' => 'Bend', 'state' => 'OR', 'zip' => '97702', 'address' => '414 SW Columbia St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Brief - Hale', 'service_type' => 'brief', 'status' => 'scheduled', 'sq_ft' => 6, 'quoted_amount' => 285],
            ['customer' => 1, 'title' => 'Camp - Cascades Van', 'service_type' => 'camp', 'status' => 'in_progress', 'sq_ft' => 7, 'quoted_amount' => 460],
            ['customer' => 2, 'title' => 'Desert - High Desert', 'service_type' => 'desert', 'status' => 'quoted', 'sq_ft' => 5, 'quoted_amount' => 195],
            ['customer' => 3, 'title' => 'Kit - Ng', 'service_type' => 'kit', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 90, 'final_amount' => 90],
            ['customer' => 4, 'title' => 'Transfer - Axlespan Net', 'service_type' => 'transfer', 'status' => 'invoiced', 'sq_ft' => 3, 'quoted_amount' => 140, 'final_amount' => 140],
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
                    'notes' => 'Seeded demo job for Axlespan ERP.',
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
            ['title' => 'Brief - Hale'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'brief',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Camp - Cascades Van'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'camp',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Route Briefs Need Campsite Windows on Day One',
                'excerpt' => 'A vague mile list creates remakes.',
                'cover' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=1200&q=80',
                'body' => "Axlespan keeps gear holds and water counts on one Bend board.",
            ],
            [
                'title' => 'Desert Stacks Fail Without Weather Backups',
                'excerpt' => 'A pin alone is not a van-life plan.',
                'cover' => 'https://images.unsplash.com/photo-1516483638261-f4dbaf036cab?auto=format&fit=crop&w=1200&q=80',
                'body' => "Desert jobs attach water notes before tickets lock.",
            ],
            [
                'title' => 'Kit Routing Needs Inventory Credits',
                'excerpt' => 'Group chats lose solar kit sizes.',
                'cover' => 'https://images.unsplash.com/photo-1488085061387-422e29b40080?auto=format&fit=crop&w=1200&q=80',
                'body' => "Kit jobs publish credits per tour.",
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
            ['category' => 'issues', 'title' => 'Campsite cancelled after desert days locked', 'body' => "Open the campsite desk, hold desert days, then update the tour with alternate pullouts."],
            ['category' => 'issues', 'title' => 'Kit short mid-tour', 'body' => "Pull the kit board, reissue kit notes, then confirm with the field desk."],
            ['category' => 'guides', 'title' => 'First van-life brief checklist', 'body' => "1. List miles and dates.
2. Note vehicle type.
3. Share campsite windows.
4. Flag kit budget band."],
            ['category' => 'guides', 'title' => 'From brief to last desert evening', 'body' => "Brief.
Campsite match.
Desert stack.
Kit routing.
Transfer logistics.
Trip-week support.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add travelers.
2. Create van tours.
3. Schedule briefs.
4. Track kit packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: tours, inventory, invoices, scheduling.
Staff: booking status and traveler updates."],
            ['category' => 'troubleshoot', 'title' => 'Kit inventory shows zero mid-tour', 'body' => "Reconcile issued packs against open tours, restock, and pause add-ons until counts match."],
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
