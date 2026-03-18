<?php
// ═══════════════════════════════════════════════════════
// database/seeders/DatabaseSeeder.php
// ═══════════════════════════════════════════════════════
namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
            CategorySeeder::class,
            BrandSeeder::class,
            SettingSeeder::class,
        ]);
    }
}

// ═══════════════════════════════════════════════════════
// database/seeders/RoleSeeder.php
// ═══════════════════════════════════════════════════════
class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name'        => 'Administrator',
                'slug'        => 'admin',
                'description' => 'Full system access — all modules and settings',
                'permissions' => ['*'],
                'is_active'   => true,
            ],
            [
                'name'        => 'Manager',
                'slug'        => 'manager',
                'description' => 'Access to products, sales, purchases, reports',
                'permissions' => [
                    'dashboard.view',
                    'products.*', 'categories.*', 'brands.*',
                    'suppliers.*', 'customers.*',
                    'purchases.*', 'sales.*',
                    'inventory.*', 'reports.*',
                ],
                'is_active' => true,
            ],
            [
                'name'        => 'Cashier',
                'slug'        => 'cashier',
                'description' => 'POS billing and basic customer management',
                'permissions' => [
                    'dashboard.view',
                    'sales.pos', 'sales.create', 'sales.view',
                    'customers.view', 'customers.create',
                    'products.view',
                ],
                'is_active' => true,
            ],
            [
                'name'        => 'Staff',
                'slug'        => 'staff',
                'description' => 'View-only access for products and inventory',
                'permissions' => [
                    'products.view',
                    'inventory.view',
                ],
                'is_active' => true,
            ],
        ];

        foreach ($roles as $role) {
            \App\Models\Role::updateOrCreate(
                ['slug' => $role['slug']],
                $role
            );
        }
    }
}

// ═══════════════════════════════════════════════════════
// database/seeders/UserSeeder.php
// ═══════════════════════════════════════════════════════
class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole   = \App\Models\Role::where('slug', 'admin')->first();
        $managerRole = \App\Models\Role::where('slug', 'manager')->first();
        $cashierRole = \App\Models\Role::where('slug', 'cashier')->first();

        $users = [
            [
                'role_id'   => $adminRole->id,
                'name'      => 'Super Admin',
                'email'     => 'admin@showroom.com',
                'phone'     => '9999999999',
                'password'  => \Illuminate\Support\Facades\Hash::make('Admin@1234'),
                'is_active' => true,
            ],
            [
                'role_id'   => $managerRole->id,
                'name'      => 'Store Manager',
                'email'     => 'manager@showroom.com',
                'phone'     => '9988776655',
                'password'  => \Illuminate\Support\Facades\Hash::make('Manager@1234'),
                'is_active' => true,
            ],
            [
                'role_id'   => $cashierRole->id,
                'name'      => 'Billing Cashier',
                'email'     => 'cashier@showroom.com',
                'phone'     => '9977665544',
                'password'  => \Illuminate\Support\Facades\Hash::make('Cashier@1234'),
                'is_active' => true,
            ],
        ];

        foreach ($users as $user) {
            \App\Models\User::updateOrCreate(['email' => $user['email']], $user);
        }
    }
}

// ═══════════════════════════════════════════════════════
// database/seeders/CategorySeeder.php
// ═══════════════════════════════════════════════════════
class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Steel Utensils',   'slug' => 'steel-utensils',   'sort_order' => 1],
            ['name' => 'Cookware',         'slug' => 'cookware',          'sort_order' => 2],
            ['name' => 'Kitchen Sets',     'slug' => 'kitchen-sets',      'sort_order' => 3],
            ['name' => 'Non-stick',        'slug' => 'non-stick',         'sort_order' => 4],
            ['name' => 'Pressure Cookers', 'slug' => 'pressure-cookers',  'sort_order' => 5],
            ['name' => 'Serving Bowls',    'slug' => 'serving-bowls',     'sort_order' => 6],
            ['name' => 'Storage & Containers','slug' => 'storage',        'sort_order' => 7],
            ['name' => 'Bakeware',         'slug' => 'bakeware',          'sort_order' => 8],
            ['name' => 'Casseroles',       'slug' => 'casseroles',        'sort_order' => 9],
            ['name' => 'Dinner Sets',      'slug' => 'dinner-sets',       'sort_order' => 10],
        ];

        foreach ($categories as $cat) {
            \App\Models\Category::updateOrCreate(
                ['slug' => $cat['slug']],
                array_merge($cat, ['status' => 'active'])
            );
        }
    }
}

// ═══════════════════════════════════════════════════════
// database/seeders/BrandSeeder.php
// ═══════════════════════════════════════════════════════
class BrandSeeder extends Seeder
{
    public function run(): void
    {
        $brands = [
            'Prestige', 'Hawkins', 'Pigeon', 'Vinod',
            'Meyer', 'Stahl', 'TTK', 'Borosil',
            'Milton', 'Cello', 'Sumeet', 'Futura',
        ];

        foreach ($brands as $name) {
            \App\Models\Brand::updateOrCreate(
                ['slug' => \Illuminate\Support\Str::slug($name)],
                ['name' => $name, 'slug' => \Illuminate\Support\Str::slug($name), 'status' => 'active']
            );
        }
    }
}

// ═══════════════════════════════════════════════════════
// database/seeders/SettingSeeder.php
// ═══════════════════════════════════════════════════════
class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // Company
            ['key' => 'company_name',      'value' => 'My Utensils Showroom',       'group' => 'company'],
            ['key' => 'company_email',     'value' => 'info@myshowroom.com',         'group' => 'company'],
            ['key' => 'company_phone',     'value' => '9876543210',                  'group' => 'company'],
            ['key' => 'company_address',   'value' => '123, Market Street',          'group' => 'company'],
            ['key' => 'company_city',      'value' => 'Mumbai',                      'group' => 'company'],
            ['key' => 'company_state',     'value' => 'Maharashtra',                 'group' => 'company'],
            ['key' => 'company_pincode',   'value' => '400001',                      'group' => 'company'],
            ['key' => 'company_gst',       'value' => '27ABCDE1234F1Z5',             'group' => 'company'],
            ['key' => 'company_pan',       'value' => 'ABCDE1234F',                  'group' => 'company'],
            // Billing
            ['key' => 'invoice_prefix',    'value' => 'INV',                         'group' => 'billing'],
            ['key' => 'purchase_prefix',   'value' => 'PUR',                         'group' => 'billing'],
            ['key' => 'currency_symbol',   'value' => '₹',                           'group' => 'billing'],
            ['key' => 'tax_type',          'value' => 'inclusive',                   'group' => 'billing'],
            // Inventory
            ['key' => 'low_stock_threshold','value' => '10',                         'group' => 'inventory'],
            // Invoice footer
            ['key' => 'receipt_footer',    'value' => 'Thank you for your business! Goods once sold will not be taken back.', 'group' => 'billing'],
            ['key' => 'terms_conditions',  'value' => 'Subject to local jurisdiction. E. & O.E.', 'group' => 'billing'],
        ];

        foreach ($settings as $s) {
            \App\Models\Setting::updateOrCreate(['key' => $s['key']], $s);
        }
    }
}
