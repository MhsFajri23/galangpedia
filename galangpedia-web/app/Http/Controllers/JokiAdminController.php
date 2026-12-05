<?php

namespace App\Http\Controllers;

use App\Models\JokiOrder;
use App\Models\JokiReview;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class JokiAdminController extends Controller
{
    public function index(Request $request): View
    {
        $filter = $request->query('status');

        $orders = JokiOrder::with(['user', 'account', 'latestPayment', 'review'])
            ->when($filter && isset(JokiOrder::STATUS_LABELS[$filter]), fn ($q) => $q->where('status', $filter))
            ->latest('id')
            ->get();

        return view('joki.admin', [
            'orders' => $orders,
            'filter' => $filter,
            'counts' => JokiOrder::selectRaw('status, count(*) c')->groupBy('status')->pluck('c', 'status'),
        ]);
    }

    /** Moderasi: hapus ulasan yang tidak pantas. */
    public function destroyReview(JokiReview $review): RedirectResponse
    {
        $review->delete();

        return back()->with('status', 'Ulasan dihapus.');
    }

    public function update(Request $request, JokiOrder $order): RedirectResponse
    {
        $data = $request->validate([
            'status'   => ['required', Rule::in([JokiOrder::PROCESSING, JokiOrder::COMPLETED, JokiOrder::CANCELLED])],
            'progress' => ['nullable', 'integer', 'min:0', 'max:100'],
            'message'  => ['nullable', 'string', 'max:200'],
        ]);

        $paid = in_array($order->status, [JokiOrder::PAID, JokiOrder::PROCESSING], true);

        if ($data['status'] !== JokiOrder::CANCELLED && ! $paid) {
            return back()->with('error', 'Hanya pesanan yang sudah dibayar yang bisa dikerjakan.');
        }
        if ($data['status'] === JokiOrder::CANCELLED && in_array($order->status, [JokiOrder::COMPLETED, JokiOrder::CANCELLED, JokiOrder::EXPIRED], true)) {
            return back()->with('error', 'Pesanan ini sudah final.');
        }

        if (isset($data['progress']) && $data['status'] === JokiOrder::PROCESSING) {
            $order->progress = $data['progress'];
        }

        $default = [
            JokiOrder::PROCESSING => 'Joki sedang mengerjakan pesanan (' . ($order->progress) . '%).',
            JokiOrder::COMPLETED  => 'Joki selesai. Terima kasih sudah memesan!',
            JokiOrder::CANCELLED  => 'Pesanan dibatalkan oleh admin.',
        ][$data['status']];

        $order->moveTo($data['status'], $data['message'] ?: $default);

        return back()->with('status', 'Pesanan ' . $order->order_code . ' diperbarui.');
    }
}
