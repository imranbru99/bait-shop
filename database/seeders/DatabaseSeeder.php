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
                'phone' => '(337) 555-0187',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@tidewellbait.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(337) 555-0187',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'counter@tidewellbait.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(337) 555-0187',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Tidewell Bait Co',
            'company_phone' => '(337) 555-0187',
            'company_email' => 'hello@tidewellbait.example',
            'whatsapp' => '13375550187',
            'service_area' => 'Houma, Thibodaux, Morgan City & Terrebonne Parish launches',
            'tax_rate' => '9.45',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Live Shrimp Quart', 'sku' => 'BT-SH-QT', 'category' => 'product', 'unit_cost' => 4.5, 'unit_price' => 12.0, 'stock_qty' => 90],
            ['name' => 'Live Minnow Scoop', 'sku' => 'BT-MN-1', 'category' => 'product', 'unit_cost' => 2.0, 'unit_price' => 6.5, 'stock_qty' => 70],
            ['name' => 'Frozen Shrimp Pack', 'sku' => 'BT-FZ-SH', 'category' => 'product', 'unit_cost' => 3.2, 'unit_price' => 9.0, 'stock_qty' => 120],
            ['name' => 'Coastal Tackle Kit', 'sku' => 'TK-KIT-1', 'category' => 'product', 'unit_cost' => 8.0, 'unit_price' => 24.0, 'stock_qty' => 40],
            ['name' => 'Ice Bag 20lb', 'sku' => 'ICE-20', 'category' => 'supplies', 'unit_cost' => 1.2, 'unit_price' => 4.0, 'stock_qty' => 200],
            ['name' => 'Aerator Rental (day)', 'sku' => 'EQ-AIR', 'category' => 'equipment', 'unit_cost' => 5.0, 'unit_price' => 15.0, 'stock_qty' => 12],
            ['name' => 'Charter Hold Fee', 'sku' => 'SVC-HOLD', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 10.0, 'stock_qty' => 999],
            ['name' => 'Cooler Fill Service', 'sku' => 'SVC-ICE', 'category' => 'service', 'unit_cost' => 2.0, 'unit_price' => 8.0, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Ray Guidry', 'email' => 'ray@example.com', 'phone' => '(337) 555-3301', 'company' => null, 'city' => 'Houma', 'state' => 'LA', 'zip' => '70360', 'address' => '100 Belanger St'],
            ['name' => 'Macy Broussard', 'email' => 'macy@bayouskippers.com', 'phone' => '(337) 555-3310', 'company' => 'Bayou Skippers', 'city' => 'Thibodaux', 'state' => 'LA', 'zip' => '70301', 'address' => '300 Canal Blvd'],
            ['name' => 'Pete Landry', 'email' => 'ops@terrebonnecharters.com', 'phone' => '(337) 555-3399', 'company' => 'Terrebonne Charters', 'city' => 'Houma', 'state' => 'LA', 'zip' => '70363', 'address' => '50 Grand Caillou'],
            ['name' => 'Ivy Fontenot', 'email' => 'ivy.fontenot@example.com', 'phone' => '(337) 555-3188', 'company' => null, 'city' => 'Morgan City', 'state' => 'LA', 'zip' => '70380', 'address' => '720 Brashear Ave'],
            ['name' => 'Gus Chauvin', 'email' => 'gus@marshlightguides.com', 'phone' => '(337) 555-3177', 'company' => 'Marshlight Guides', 'city' => 'Dulac', 'state' => 'LA', 'zip' => '70353', 'address' => '12 Shrimpers Row'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Live shrimp hold — Guidry dawn trip', 'service_type' => 'live', 'status' => 'scheduled', 'sq_ft' => 4, 'quoted_amount' => 48],
            ['customer' => 1, 'title' => 'Charter weekly hold — Bayou Skippers', 'service_type' => 'charter', 'status' => 'in_progress', 'sq_ft' => 12, 'quoted_amount' => 180],
            ['customer' => 2, 'title' => 'Frozen packs — weekend anglers', 'service_type' => 'frozen', 'status' => 'quoted', 'sq_ft' => 6, 'quoted_amount' => 54],
            ['customer' => 3, 'title' => 'Tackle kits — Marshlight guests', 'service_type' => 'tackle', 'status' => 'completed', 'sq_ft' => 8, 'quoted_amount' => 192, 'final_amount' => 185],
            ['customer' => 4, 'title' => 'Ice + curb pickup — Morgan City', 'service_type' => 'pickup', 'status' => 'invoiced', 'sq_ft' => 2, 'quoted_amount' => 28, 'final_amount' => 28],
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
                    'notes' => 'Seeded demo job for Tidewell ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (9.45/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+9.45/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+9.45/100), 2) : 0,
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
            ['title' => 'Dawn hold — Guidry shrimp'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'pickup',
                'starts_at' => now()->addDays(1)->setTime(5, 0),
                'ends_at' => now()->addDays(1)->setTime(6, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Charter load — Bayou Skippers'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'charter',
                'starts_at' => now()->addDays(2)->setTime(4, 0),
                'ends_at' => now()->addDays(2)->setTime(5, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How We Keep Live Shrimp Kickin\' to the Ramp',
                'excerpt' => 'Aeration and density beat wishful tank packing.',
                'cover' => 'https://images.unsplash.com/photo-1498654077810-1f9cf1c4a7d7?auto=format&fit=crop&w=1200&q=80',
                'body' => "Tidewell logs tank checks so live holds survive the truck ride — not just the counter photo.",
            ],
            [
                'title' => 'Charter Pre-Orders Without Empty Buckets',
                'excerpt' => 'Holds pull from real inventory before dawn.',
                'cover' => 'https://images.unsplash.com/photo-1544551763-77ef2d0c0852?auto=format&fit=crop&w=1200&q=80',
                'body' => "Guide accounts reserve against cooler and tank counts so invoices match what left the dock.",
            ],
            [
                'title' => 'Frozen Pack Dating for Weekend Anglers',
                'excerpt' => 'Lot dates matter more than the freezer sticker.',
                'cover' => 'https://images.unsplash.com/photo-1519708547112-622ee95aa886?auto=format&fit=crop&w=1200&q=80',
                'body' => "We rotate packs so shrimp and squid stay firm for marsh and nearshore trips.",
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
            ['category' => 'issues', 'title' => 'Live bait weak at the ramp', 'body' => "1. Check aerator and water temp.
2. Reduce density on the ride.
3. Avoid direct sun on buckets.
4. Ask Tidewell for haul tips."],
            ['category' => 'issues', 'title' => 'Charter hold short on shrimp', 'body' => "Confirm tank counts, offer frozen backup if approved, and update the hold invoice."],
            ['category' => 'guides', 'title' => 'Dawn pickup checklist', 'body' => "1. Text ETA.
2. Bring cooler with ice.
3. Confirm hold number.
4. Load aerator before highway speed."],
            ['category' => 'guides', 'title' => 'From counter hold to launch', 'body' => "Reserve.
Tank check.
Bag.
Ice.
Pickup.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create a bait hold order.
3. Schedule pickups.
4. Track tanks and ice.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: orders, inventory, invoices, scheduling.
Staff: counter and cooler records."],
            ['category' => 'troubleshoot', 'title' => 'Shrimp stock zero but tanks look full', 'body' => "Count quarts physically. Close completed holds still locking stock. Adjust stock_qty after count."],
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
