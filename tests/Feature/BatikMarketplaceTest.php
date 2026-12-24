<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BatikMarketplaceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_marketplace_home_and_search_and_detail_work(): void
    {
        $response = $this->get('/');
        $response->assertOk()
            ->assertSee('Batik Parang Premium')
            ->assertSee('Batik Mega Mendung');

        $this->get('/?q=Parang')
            ->assertOk()
            ->assertSee('Batik Parang Premium')
            ->assertDontSee('Batik Mega Mendung');

        $this->get('/?category=kain-batik')
            ->assertOk()
            ->assertSee('Kain Batik Tulis Pacitan')
            ->assertDontSee('Batik Parang Premium');

        $product = Product::where('name', 'Batik Parang Premium')->firstOrFail();
        $this->get(route('marketplace.show', $product))
            ->assertOk()
            ->assertSee('Batik Parang Premium')
            ->assertSee('Parang');
    }

    public function test_guest_is_redirected_and_customer_can_login_and_checkout(): void
    {
        $product = Product::where('name', 'Batik Parang Premium')->firstOrFail();
        $initialStock = $product->stock;

        $this->get('/keranjang')->assertRedirect('/login');

        $customer = User::where('email', 'pembeli@batik.com')->firstOrFail();

        $this->post('/login', [
            'email' => $customer->email,
            'password' => 'password',
        ])->assertRedirect(route('marketplace.index'));

        $this->post(route('cart.add', $product), ['qty' => 2])
            ->assertRedirect();

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee('Batik Parang Premium');

        $this->get(route('checkout.page'))
            ->assertOk()
            ->assertSee('Ringkasan Barang');

        $this->post(route('cart.checkout'), [
            'customer_name' => 'Pembeli Demo',
            'customer_phone' => '081234567892',
            'address' => 'Jl. Merdeka No. 10, Pacitan',
            'courier' => 'JNE',
            'payment_method' => 'transfer',
        ])->assertRedirect();

        $order = Order::where('user_id', $customer->id)->where('type', 'online')->firstOrFail();
        $this->assertEquals(370000.0, (float) $order->subtotal);
        $this->assertEquals(0.0, (float) $order->shipping_cost); // free shipping >= 300k
        $this->assertEquals($initialStock - 2, $product->fresh()->stock);

        $this->get(route('orders.show', $order))
            ->assertOk()
            ->assertSee($order->order_code);

        // Cancel pending order restores stock
        $this->post(route('orders.cancel', $order))->assertRedirect();
        $this->assertEquals('cancelled', $order->fresh()->status);
        $this->assertEquals($initialStock, $product->fresh()->stock);
    }

    public function test_role_middleware_restricts_access(): void
    {
        $customer = User::where('email', 'pembeli@batik.com')->firstOrFail();
        $kasir = User::where('email', 'kasir@batik.com')->firstOrFail();
        $admin = User::where('email', 'admin@batik.com')->firstOrFail();

        $this->actingAs($customer)->get('/kasir')->assertForbidden();
        $this->actingAs($customer)->get('/admin')->assertForbidden();

        $this->actingAs($kasir)->get('/kasir')->assertOk();
        $this->actingAs($kasir)->get('/admin')->assertForbidden();

        $this->actingAs($admin)->get('/kasir')->assertOk();
        $this->actingAs($admin)->get('/admin')->assertOk();
    }

    public function test_kasir_can_create_offline_transaction_and_view_receipt(): void
    {
        $kasir = User::where('email', 'kasir@batik.com')->firstOrFail();
        $product = Product::where('name', 'Batik Mega Mendung')->firstOrFail();
        $initialStock = $product->stock;

        // Insufficient payment rejected
        $this->actingAs($kasir)->postJson(route('kasir.store'), [
            'items' => [['product_id' => $product->id, 'qty' => 1]],
            'paid' => 10000,
            'payment_method' => 'cash',
        ])->assertStatus(422)
            ->assertJson(['success' => false]);

        // Valid cash transaction
        $res = $this->actingAs($kasir)->postJson(route('kasir.store'), [
            'items' => [['product_id' => $product->id, 'qty' => 2]],
            'paid' => 500000,
            'payment_method' => 'cash',
            'customer_name' => 'Budi Santoso',
        ]);

        $res->assertOk()
            ->assertJson([
                'success' => true,
                'total' => 420000,
                'change' => 80000,
            ]);

        $this->assertEquals($initialStock - 2, $product->fresh()->stock);

        $order = Order::where('type', 'offline')->latest()->firstOrFail();
        $this->actingAs($kasir)->get(route('kasir.receipt', $order))
            ->assertOk()
            ->assertSee($order->order_code)
            ->assertSee('Budi Santoso');

        $this->actingAs($kasir)->get(route('kasir.history'))
            ->assertOk()
            ->assertSee($order->order_code);
    }

    public function test_admin_can_manage_categories_products_and_export_report(): void
    {
        $admin = User::where('email', 'admin@batik.com')->firstOrFail();

        $this->actingAs($admin)->post(route('admin.categories.store'), [
            'name' => 'Batik Couple',
            'icon' => '💑',
            'description' => 'Setelan batik pasangan.',
        ])->assertRedirect();

        $category = Category::where('slug', 'batik-couple')->firstOrFail();

        $this->actingAs($admin)->post(route('admin.products.store'), [
            'category_id' => $category->id,
            'name' => 'Batik Couple Harmoni',
            'motif' => 'Sido Mukti',
            'price' => 350000,
            'stock' => 10,
            'is_active' => 1,
        ])->assertRedirect(route('admin.products.index'));

        $product = Product::where('name', 'Batik Couple Harmoni')->firstOrFail();
        $this->get('/')->assertOk()->assertSee('Batik Couple Harmoni');

        $this->actingAs($admin)->get(route('admin.reports.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.reports.export'))
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');

        $this->actingAs($admin)->delete(route('admin.products.destroy', $product))->assertRedirect();
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }
}
