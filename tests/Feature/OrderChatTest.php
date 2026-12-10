<?php

namespace Tests\Feature;

use App\Models\Chat;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class OrderChatTest extends TestCase
{
    use RefreshDatabase;

    public function test_buyer_and_seller_can_open_the_same_chat_after_seller_accepts_order(): void
    {
        $buyer = $this->createUser('buyer@example.test');
        $seller = $this->createUser('seller@example.test');
        $order = $this->createOrder($buyer, $seller, 'diproses');

        $this->actingAs($buyer, 'web')
            ->get(route('orders.buyer'))
            ->assertOk()
            ->assertSee('Chat Penjual');
        $this->actingAs($seller, 'web')
            ->get(route('orders.seller'))
            ->assertOk()
            ->assertSee('Chat Pembeli');

        $buyerResponse = $this->actingAs($buyer, 'web')
            ->get(route('orders.chat', $order->id))
            ->assertRedirect();

        $chat = Chat::firstOrFail();
        $buyerResponse->assertRedirect(route('chat.show', $chat->id));
        $this->assertSame($buyer->id, $chat->buyer_id);
        $this->assertSame($seller->id, $chat->seller_id);
        $this->assertNull($chat->product_id);

        $this->actingAs($buyer, 'web')
            ->get(route('chat.show', $chat->id))
            ->assertOk()
            ->assertSee('Umum');

        $this->actingAs($seller, 'web')
            ->get(route('orders.chat', $order->id))
            ->assertRedirect(route('chat.show', $chat->id));

        $this->assertDatabaseCount('chats', 1);
        $this->assertDatabaseHas('chats', [
            'id' => $chat->id,
            'buyer_id' => $buyer->id,
            'seller_id' => $seller->id,
            'product_id' => null,
        ]);
    }

    public function test_chat_button_and_endpoint_are_unavailable_before_seller_accepts_order(): void
    {
        $buyer = $this->createUser('buyer@example.test');
        $seller = $this->createUser('seller@example.test');
        $stranger = $this->createUser('stranger@example.test');
        $order = $this->createOrder($buyer, $seller, 'menunggu_konfirmasi_penjual');

        $this->actingAs($buyer, 'web')
            ->get(route('orders.buyer'))
            ->assertOk()
            ->assertDontSee('Chat Penjual');

        $this->actingAs($seller, 'web')
            ->get(route('orders.seller'))
            ->assertOk()
            ->assertDontSee('Chat Pembeli');

        $this->actingAs($buyer, 'web')
            ->get(route('orders.chat', $order->id))
            ->assertNotFound();

        $receivedOrder = $this->createOrder($buyer, $seller, 'selesai');
        $this->actingAs($stranger, 'web')
            ->get(route('orders.chat', $receivedOrder->id))
            ->assertNotFound();
    }

    private function createOrder(User $buyer, User $seller, string $status): Order
    {
        return Order::create([
            'kode_order' => 'ORD-'.strtoupper(bin2hex(random_bytes(4))),
            'buyer_id' => $buyer->id,
            'seller_id' => $seller->id,
            'metode_pembayaran' => 'transfer',
            'metode_penyerahan' => 'kampus',
            'status_pesanan' => $status,
            'status_pembayaran' => 'dibayar',
            'escrow_status' => 'dana_ditahan',
            'total_harga' => 10000,
        ]);
    }

    private function createUser(string $email): User
    {
        return User::create([
            'nama_lengkap' => 'Test User',
            'email' => $email,
            'nomor_hp' => '08123456789',
            'password' => Hash::make('password'),
            'status_akun' => 'disetujui',
        ]);
    }
}
