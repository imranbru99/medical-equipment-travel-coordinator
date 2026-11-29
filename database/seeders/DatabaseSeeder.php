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
                'phone' => '(713) 555-5103',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@rigpass.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(713) 555-5103',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'trips@rigpass.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(713) 555-5103',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Rigpass Clinical Voyages',
            'company_phone' => '(713) 555-5103',
            'company_email' => 'hello@rigpass.example',
            'whatsapp' => '17135555103',
            'service_area' => 'Houston, Gulf Coast & Texas clinical equipment travel corridors',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Kit Brief', 'sku' => 'RP-BRIEF', 'category' => 'service', 'unit_cost' => 24, 'unit_price' => 410, 'stock_qty' => 999],
            ['name' => 'Airline Match Desk', 'sku' => 'RP-AIR', 'category' => 'service', 'unit_cost' => 19, 'unit_price' => 790, 'stock_qty' => 999],
            ['name' => 'Voyage Itinerary', 'sku' => 'RP-VOY', 'category' => 'service', 'unit_cost' => 28, 'unit_price' => 305, 'stock_qty' => 999],
            ['name' => 'Device Routing', 'sku' => 'RP-DEV', 'category' => 'service', 'unit_cost' => 34, 'unit_price' => 190, 'stock_qty' => 999],
            ['name' => 'Clinical Lodging Desk', 'sku' => 'RP-LODGE', 'category' => 'service', 'unit_cost' => 16, 'unit_price' => 235, 'stock_qty' => 999],
            ['name' => 'Equipment Care Pack', 'sku' => 'RP-PACK', 'category' => 'supplies', 'unit_cost' => 55, 'unit_price' => 0, 'stock_qty' => 36],
            ['name' => 'Private Coordinator Add-On', 'sku' => 'RP-PRIV', 'category' => 'service', 'unit_cost' => 9, 'unit_price' => 355, 'stock_qty' => 999],
            ['name' => 'Travel-Week Support Day', 'sku' => 'RP-SUP', 'category' => 'service', 'unit_cost' => 12, 'unit_price' => 160, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Priya Desai', 'email' => 'priya@example.com', 'phone' => '(713) 555-5203', 'company' => null, 'city' => 'Houston', 'state' => 'TX', 'zip' => '77002', 'address' => '1201 Louisiana St'],
            ['name' => 'Marcus Webb', 'email' => 'marcus@gulfclinical.example', 'phone' => '(713) 555-5213', 'company' => 'Gulf Clinical Collective', 'city' => 'Houston', 'state' => 'TX', 'zip' => '77056', 'address' => '100 Post Oak Blvd'],
            ['name' => 'Aisha Rahman', 'email' => 'ops@medcenterserve.example', 'phone' => '(713) 555-5293', 'company' => 'Med Center Serve', 'city' => 'Houston', 'state' => 'TX', 'zip' => '77030', 'address' => '200 Fannin St'],
            ['name' => 'Leo Park', 'email' => 'leo.park@example.com', 'phone' => '(713) 555-5183', 'company' => null, 'city' => 'Sugar Land', 'state' => 'TX', 'zip' => '77478', 'address' => '222 Town Center Blvd'],
            ['name' => 'Nora Chen', 'email' => 'nora@rigpassnet.example', 'phone' => '(713) 555-5173', 'company' => 'Rigpass Network', 'city' => 'The Woodlands', 'state' => 'TX', 'zip' => '77380', 'address' => '300 Lake Robbins Dr'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Brief - Desai', 'service_type' => 'brief', 'status' => 'scheduled', 'sq_ft' => 6, 'quoted_amount' => 410],
            ['customer' => 1, 'title' => 'Airline - Gulf Clinical', 'service_type' => 'airline', 'status' => 'in_progress', 'sq_ft' => 8, 'quoted_amount' => 790],
            ['customer' => 2, 'title' => 'Voyage - Med Center Serve', 'service_type' => 'voyage', 'status' => 'quoted', 'sq_ft' => 5, 'quoted_amount' => 305],
            ['customer' => 3, 'title' => 'Device - Park', 'service_type' => 'device', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 190, 'final_amount' => 190],
            ['customer' => 4, 'title' => 'Lodging - Rigpass Net', 'service_type' => 'lodging', 'status' => 'invoiced', 'sq_ft' => 3, 'quoted_amount' => 235, 'final_amount' => 235],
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
                    'notes' => 'Seeded demo job for Rigpass ERP.',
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
            ['title' => 'Brief - Desai'],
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
            ['title' => 'Airline - Gulf Clinical'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'airline',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Kit Briefs Need Airline Windows on Day One',
                'excerpt' => 'A vague device list creates remakes.',
                'cover' => 'https://images.unsplash.com/photo-1530789253388-582c481c54b0?auto=format&fit=crop&w=1200&q=80',
                'body' => "Rigpass keeps kit holds and inventory counts on one Houston board.",
            ],
            [
                'title' => 'Voyage Itineraries Fail Without Schedule Backups',
                'excerpt' => 'A pin alone is not an equipment travel plan.',
                'cover' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1200&q=80',
                'body' => "Voyage jobs attach device notes before tickets lock.",
            ],
            [
                'title' => 'Device Routing Needs Inventory Credits',
                'excerpt' => 'Group chats lose kit counts.',
                'cover' => 'https://images.unsplash.com/photo-1488190211105-8b0e65b80b4e?auto=format&fit=crop&w=1200&q=80',
                'body' => "Device jobs publish credits per voyage.",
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
            ['category' => 'issues', 'title' => 'Airline cancelled after kit days locked', 'body' => "Open the airline desk, hold kit days, then update the trip with alternate holds."],
            ['category' => 'issues', 'title' => 'Device short mid-voyage', 'body' => "Pull the device board, reissue kit notes, then confirm with the lodge desk."],
            ['category' => 'guides', 'title' => 'First medical equipment travel intake checklist', 'body' => "1. List devices and power needs.
2. Note airline preferences.
3. Share hold windows.
4. Flag kit budget band."],
            ['category' => 'guides', 'title' => 'From brief to last handoff close', 'body' => "Kit brief.
Airline match.
Voyage itinerary.
Device routing.
Clinical lodging.
Travel-week support.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clinics.
2. Create clinical voyages.
3. Schedule briefs.
4. Track equipment packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: trips, inventory, invoices, scheduling.
Staff: booking status and clinic updates."],
            ['category' => 'troubleshoot', 'title' => 'Device inventory shows zero mid-trip', 'body' => "Reconcile issued packs against open trips, restock, and pause add-ons until counts match."],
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
