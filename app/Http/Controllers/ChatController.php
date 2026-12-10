<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\Message;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function index()
    {
        $userId = Auth::guard('web')->id();
        $chats = Chat::with(['buyer', 'seller', 'product', 'lastMessage'])
            ->where('buyer_id', $userId)
            ->orWhere('seller_id', $userId)
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('chat.index', compact('chats'));
    }

    public function start($product_id)
    {
        $product = Product::findOrFail($product_id);
        $buyerId = Auth::guard('web')->id();

        if ($product->seller_id === $buyerId) {
            return redirect()->back()->with('error', 'Anda tidak bisa chat diri sendiri.');
        }

        // Cari chat yang sudah ada
        $chat = Chat::where('buyer_id', $buyerId)
            ->where('seller_id', $product->seller_id)
            ->where('product_id', $product->id)
            ->first();

        // Jika belum ada, buat baru pakai method save()
        if (! $chat) {
            $chat = new Chat;
            $chat->buyer_id = $buyerId;
            $chat->seller_id = $product->seller_id;
            $chat->product_id = $product->id;
            $chat->save();
        }

        return redirect()->route('chat.show', $chat->id);
    }

    public function startForOrder($id)
    {
        $userId = Auth::guard('web')->id();
        $order = Order::whereIn('status_pesanan', ['diproses', 'dikirim', 'diterima', 'selesai'])
            ->where(function ($query) use ($userId) {
                $query->where('buyer_id', $userId)
                    ->orWhere('seller_id', $userId);
            })
            ->findOrFail($id);

        $chat = Chat::where('buyer_id', $order->buyer_id)
            ->where('seller_id', $order->seller_id)
            ->whereNull('product_id')
            ->first();

        if (! $chat) {
            $chat = Chat::create([
                'buyer_id' => $order->buyer_id,
                'seller_id' => $order->seller_id,
            ]);
        }

        return redirect()->route('chat.show', $chat->id);
    }

    public function show($id)
    {
        $userId = Auth::guard('web')->id();
        $chat = Chat::with(['buyer', 'seller', 'product', 'messages.sender'])
            ->where('id', $id)
            ->where(function ($query) use ($userId) {
                $query->where('buyer_id', $userId)->orWhere('seller_id', $userId);
            })
            ->firstOrFail();

        Message::where('chat_id', $chat->id)
            ->where('sender_id', '!=', $userId)
            ->update(['is_read' => true]);

        return view('chat.show', compact('chat'));
    }

    public function storeMessage(Request $request, $id)
    {
        $request->validate(['isi_pesan' => 'required|string']);
        $userId = Auth::guard('web')->id();

        $chat = Chat::where('id', $id)
            ->where(function ($query) use ($userId) {
                $query->where('buyer_id', $userId)->orWhere('seller_id', $userId);
            })->firstOrFail();

        Message::create([
            'chat_id' => $chat->id,
            'sender_id' => $userId,
            'isi_pesan' => $request->isi_pesan,
            'is_read' => false,
        ]);

        $chat->touch();

        return redirect()->route('chat.show', $chat->id);
    }
}
