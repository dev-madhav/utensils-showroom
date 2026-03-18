<?php
// ═══════════════════════════════════════════════════════
// database/seeders/RoleSeeder.php
// ═══════════════════════════════════════════════════════
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name'        => 'Administrator',
                'slug'        => 'admin',
                'description' => 'Full system access',
                'permissions' => ['*'],
                'is_active'   => true,
            ],
            [
                'name'        => 'Manager',
                'slug'        => 'manager',
                'description' => 'Manage products, sales, purchases and reports',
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
                'description' => 'POS billing and customer management',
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
                'description' => 'View-only access to products and inventory',
                'permissions' => ['products.view', 'inventory.view'],
                'is_active'   => true,
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(['slug' => $role['slug']], $role);
        }
    }
}

// ═══════════════════════════════════════════════════════
// database/seeders/UserSeeder.php
// ═══════════════════════════════════════════════════════
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\{User, Role};

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole   = Role::where('slug', 'admin')->first();
        $managerRole = Role::where('slug', 'manager')->first();
        $cashierRole = Role::where('slug', 'cashier')->first();

        $users = [
            [
                'role_id'  => $adminRole->id,
                'name'     => 'Super Admin',
                'email'    => 'admin@showroom.com',
                'phone'    => '9999999999',
                'password' => Hash::make('Admin@1234'),
                'is_active'=> true,
            ],
            [
                'role_id'  => $managerRole->id,
                'name'     => 'Store Manager',
                'email'    => 'manager@showroom.com',
                'phone'    => '9988776655',
                'password' => Hash::make('Manager@1234'),
                'is_active'=> true,
            ],
            [
                'role_id'  => $cashierRole->id,
                'name'     => 'Cashier One',
                'email'    => 'cashier@showroom.com',
                'phone'    => '9876543210',
                'password' => Hash::make('Cashier@1234'),
                'is_active'=> true,
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(['email' => $user['email']], $user);
        }
    }
}

// ═══════════════════════════════════════════════════════
// database/seeders/CategorySeeder.php
// ═══════════════════════════════════════════════════════
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Steel Utensils',   'description' => 'Stainless steel utensils and cookware'],
            ['name' => 'Cookware',         'description' => 'Pots, pans and cooking vessels'],
            ['name' => 'Non-stick',        'description' => 'Non-stick coated cookware'],
            ['name' => 'Pressure Cookers', 'description' => 'Pressure cookers and accessories'],
            ['name' => 'Kitchen Sets',     'description' => 'Complete kitchen utensil sets'],
            ['name' => 'Serving Bowls',    'description' => 'Serving bowls, plates and dishes'],
            ['name' => 'Storage',          'description' => 'Food storage containers and jars'],
            ['name' => 'Bakeware',         'description' => 'Baking trays, cake moulds and accessories'],
            ['name' => 'Cutlery',          'description' => 'Spoons, forks, knives and serving spoons'],
            ['name' => 'Appliances',       'description' => 'Small kitchen appliances'],
        ];

        foreach ($categories as $i => $cat) {
            Category::updateOrCreate(
                ['slug' => Str::slug($cat['name'])],
                array_merge($cat, [
                    'slug'       => Str::slug($cat['name']),
                    'status'     => 'active',
                    'sort_order' => $i + 1,
                ])
            );
        }
    }
}

// ═══════════════════════════════════════════════════════
// database/seeders/BrandSeeder.php
// ═══════════════════════════════════════════════════════
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Brand;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        $brands = ['Prestige', 'Hawkins', 'Pigeon', 'Vinod', 'Meyer', 'Stahl', 'TTK', 'Borosil', 'Milton', 'Sumeet'];
        foreach ($brands as $brand) {
            Brand::updateOrCreate(
                ['slug' => Str::slug($brand)],
                ['name' => $brand, 'slug' => Str::slug($brand), 'status' => 'active']
            );
        }
    }
}

// ═══════════════════════════════════════════════════════
// database/seeders/SettingSeeder.php
// ═══════════════════════════════════════════════════════
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // Company
            ['key' => 'company_name',         'value' => 'My Utensils Showroom',         'group' => 'company'],
            ['key' => 'company_email',         'value' => 'info@myshowroom.com',           'group' => 'company'],
            ['key' => 'company_phone',         'value' => '9876543210',                    'group' => 'company'],
            ['key' => 'company_address',       'value' => '123 Market Street, City',       'group' => 'company'],
            ['key' => 'company_city',          'value' => 'Ahmedabad',                     'group' => 'company'],
            ['key' => 'company_state',         'value' => 'Gujarat',                       'group' => 'company'],
            ['key' => 'company_pincode',       'value' => '380001',                        'group' => 'company'],
            ['key' => 'company_gst',           'value' => '24ABCDE1234F1Z5',               'group' => 'company'],
            ['key' => 'company_pan',           'value' => 'ABCDE1234F',                    'group' => 'company'],
            // Billing
            ['key' => 'invoice_prefix',        'value' => 'INV',                           'group' => 'billing'],
            ['key' => 'purchase_prefix',       'value' => 'PUR',                           'group' => 'billing'],
            ['key' => 'currency_symbol',       'value' => '₹',                             'group' => 'billing'],
            ['key' => 'invoice_footer_text',   'value' => 'Thank you for your business!',  'group' => 'billing'],
            // Inventory
            ['key' => 'low_stock_threshold',   'value' => '10',                            'group' => 'inventory'],
            ['key' => 'enable_barcode',        'value' => '1',                             'group' => 'inventory'],
            // Features
            ['key' => 'enable_gst',            'value' => '1',                             'group' => 'features'],
            ['key' => 'enable_loyalty',        'value' => '0',                             'group' => 'features'],
        ];

        foreach ($settings as $s) {
            Setting::updateOrCreate(['key' => $s['key']], $s);
        }
    }
}

// ═══════════════════════════════════════════════════════
// database/seeders/ProductSeeder.php
// ═══════════════════════════════════════════════════════
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\{Product, Category, Brand};

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $steelCat     = Category::where('slug', 'steel-utensils')->first();
        $cookCat      = Category::where('slug', 'cookware')->first();
        $nonStickCat  = Category::where('slug', 'non-stick')->first();
        $pcCat        = Category::where('slug', 'pressure-cookers')->first();

        $prestige = Brand::where('slug', 'prestige')->first();
        $hawkins  = Brand::where('slug', 'hawkins')->first();
        $pigeon   = Brand::where('slug', 'pigeon')->first();
        $borosil  = Brand::where('slug', 'borosil')->first();

        $products = [
            [
                'category_id'    => $pcCat?->id ?? 1,
                'brand_id'       => $prestige?->id,
                'name'           => 'Prestige Pressure Cooker 5L',
                'sku'            => 'UTN-000001',
                'barcode'        => '8901011012345',
                'cost_price'     => 1200,
                'selling_price'  => 1699,
                'mrp'            => 1899,
                'gst_percent'    => 12,
                'hsn_code'       => '7323',
                'stock_quantity' => 25,
                'min_stock_alert'=> 5,
                'unit'           => 'pcs',
            ],
            [
                'category_id'    => $nonStickCat?->id ?? 1,
                'brand_id'       => $hawkins?->id,
                'name'           => 'Hawkins Futura Non-stick Frypan 24cm',
                'sku'            => 'UTN-000002',
                'barcode'        => '8901011023456',
                'cost_price'     => 850,
                'selling_price'  => 1199,
                'mrp'            => 1399,
                'gst_percent'    => 12,
                'hsn_code'       => '7615',
                'stock_quantity' => 18,
                'min_stock_alert'=> 5,
                'unit'           => 'pcs',
            ],
            [
                'category_id'    => $cookCat?->id ?? 1,
                'brand_id'       => $pigeon?->id,
                'name'           => 'Pigeon Stainless Steel Kadai 28cm',
                'sku'            => 'UTN-000003',
                'barcode'        => '8901011034567',
                'cost_price'     => 550,
                'selling_price'  => 799,
                'mrp'            => 999,
                'gst_percent'    => 18,
                'hsn_code'       => '7323',
                'stock_quantity' => 30,
                'min_stock_alert'=> 8,
                'unit'           => 'pcs',
            ],
            [
                'category_id'    => $steelCat?->id ?? 1,
                'brand_id'       => $borosil?->id,
                'name'           => 'Borosil Stainless Steel Serving Bowl Set',
                'sku'            => 'UTN-000004',
                'barcode'        => '8901011045678',
                'cost_price'     => 650,
                'selling_price'  => 999,
                'mrp'            => 1199,
                'gst_percent'    => 12,
                'hsn_code'       => '7323',
                'stock_quantity' => 12,
                'min_stock_alert'=> 5,
                'unit'           => 'set',
            ],
        ];

        foreach ($products as $p) {
            $p['slug']   = Str::slug($p['name']) . '-' . Str::random(4);
            $p['status'] = 'active';
            Product::updateOrCreate(['sku' => $p['sku']], $p);
        }
    }
}

// ═══════════════════════════════════════════════════════
// database/seeders/SupplierSeeder.php
// ═══════════════════════════════════════════════════════
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Supplier;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = [
            [
                'name'         => 'Rajesh Traders',
                'company_name' => 'Rajesh Traders Pvt Ltd',
                'email'        => 'rajesh@traders.com',
                'phone'        => '9876500001',
                'city'         => 'Ahmedabad',
                'state'        => 'Gujarat',
                'gst_number'   => '24AABCT1332L1Z0',
                'status'       => 'active',
            ],
            [
                'name'         => 'Sunil Kitchenware',
                'company_name' => 'Sunil Kitchenware Distributors',
                'email'        => 'sunil@kitchenware.com',
                'phone'        => '9876500002',
                'city'         => 'Surat',
                'state'        => 'Gujarat',
                'gst_number'   => '24AAFCS1234F1Z1',
                'status'       => 'active',
            ],
        ];

        foreach ($suppliers as $s) {
            Supplier::updateOrCreate(['email' => $s['email']], $s);
        }
    }
}

// ═══════════════════════════════════════════════════════
// database/seeders/CustomerSeeder.php
// ═══════════════════════════════════════════════════════
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Customer;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            ['name' => 'Priya Sharma',     'phone' => '9900001111', 'email' => 'priya@email.com',   'customer_type' => 'retail',     'city' => 'Ahmedabad', 'state' => 'Gujarat'],
            ['name' => 'Rajesh Kumar',     'phone' => '9900002222', 'email' => 'rajesh@email.com',  'customer_type' => 'wholesale',  'city' => 'Surat',     'state' => 'Gujarat', 'gst_number' => '24AABCK1234M1Z5'],
            ['name' => 'Meena Patel',      'phone' => '9900003333', 'email' => 'meena@email.com',   'customer_type' => 'vip',        'city' => 'Vadodara',  'state' => 'Gujarat'],
            ['name' => 'Arun Enterprises', 'phone' => '9900004444', 'email' => 'arun@business.com', 'customer_type' => 'wholesale',  'city' => 'Ahmedabad', 'state' => 'Gujarat', 'gst_number' => '24AAACE1234P1Z2'],
        ];

        foreach ($customers as $c) {
            $c['status'] = 'active';
            Customer::updateOrCreate(['phone' => $c['phone']], $c);
        }
    }
}
