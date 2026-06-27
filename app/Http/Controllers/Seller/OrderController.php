<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class OrderController extends Controller
{
    public function index(Request $request): Response
    {
        $sellerId = $request->user()->id;

        $orders = Order::whereHas('items.product', function ($query) use ($sellerId) {
                $query->where('user_id', $sellerId);
            })
            ->with(['items.product', 'buyer'])
            ->latest()
            ->paginate(15);

        return Inertia::render('Seller/Orders/Index', [
            'orders' => $orders,
        ]);
    }

    public function show(Request $request, Order $order): Response
    {
        $sellerId = $request->user()->id;

        $isSellerOrder = $order->items()
            ->whereHas('product', function ($query) use ($sellerId) {
                $query->where('user_id', $sellerId);
            })
            ->exists();

        abort_if(!$isSellerOrder, 403);

        $order->load(['items.product', 'buyer']);

        return Inertia::render('Seller/Orders/Show', [
            'order' => $order,
        ]);
    }

    public function verify(Request $request, Order $order): RedirectResponse
    {
        $this->ensureSellerOwnsOrder($request, $order);

        abort_if(
            $order->status !== Order::STATUS_PAID,
            422,
            'Belum ada bukti bayar.'
        );

        $order->update([
            'status' => Order::STATUS_PROCESSING,
        ]);

        return back()->with('success', 'Pembayaran berhasil dikonfirmasi.');
    }

    public function reject(Request $request, Order $order): RedirectResponse
    {
        $this->ensureSellerOwnsOrder($request, $order);

        abort_if($order->status !== Order::STATUS_PAID, 422);

        if ($order->payment_proof) {
            Storage::disk('public')->delete($order->payment_proof);
        }

        $order->update([
            'status' => Order::STATUS_PENDING,
            'payment_proof' => null,
            'paid_at' => null,
        ]);

        return back()->with('success', 'Bukti pembayaran ditolak.');
    }

    public function ship(Request $request, Order $order): RedirectResponse
    {
        $this->ensureSellerOwnsOrder($request, $order);

        abort_if(
            $order->status !== Order::STATUS_PROCESSING,
            422,
            'Belum dikonfirmasi.'
        );

        $order->update([
            'status' => Order::STATUS_SHIPPED,
            'shipped_at' => now(),
        ]);

        return back()->with('success', 'Pesanan ditandai sudah dikirim.');
    }

    private function ensureSellerOwnsOrder(Request $request, Order $order): void
    {
        $sellerId = $request->user()->id;

        $isSellerOrder = $order->items()
            ->whereHas('product', function ($query) use ($sellerId) {
                $query->where('user_id', $sellerId);
            })
            ->exists();

        abort_if(!$isSellerOrder, 403);
    }
}