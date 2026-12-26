<?php

namespace App\Http\Controllers;

use App\Enums\TransactionStatus;
use App\Models\Ticket;
use App\Models\Transaction;
use App\Models\TransactionTicket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CheckoutController extends Controller
{
    public function process(Request $request)
    {
        $validatedData = $request->validate([
            'tickets' => 'required|json',
        ]);

        $ticketsData = json_decode($validatedData['tickets'], true);

        if (! is_array($ticketsData) || empty($ticketsData)) {
            return back()->with('error', 'No tickets selected for checkout.');
        }

        foreach ($ticketsData as $ticketData) {
            if (! isset($ticketData['id'], $ticketData['quantity']) || ! is_numeric($ticketData['quantity']) || (int) $ticketData['quantity'] < 1) {
                return back()->with('error', 'Invalid ticket selection.');
            }
        }

        try {
            return DB::transaction(function () use ($ticketsData) {
                $totalAmount = 0;
                $ticketDetails = [];

                $transaction = Transaction::create([
                    'user_id' => Auth::id(),
                    'price' => 0,
                    'status' => TransactionStatus::pending,
                    'snap_token' => null,
                ]);

                foreach ($ticketsData as $ticketData) {
                    $ticket = Ticket::lockForUpdate()->findOrFail((int) $ticketData['id']);
                    $quantity = (int) $ticketData['quantity'];

                    if ($ticket->quantity < $quantity) {
                        throw new \RuntimeException("Insufficient quantity for ticket: {$ticket->name}");
                    }

                    $totalAmount += $quantity * (float) $ticket->price;

                    do {
                        $ticketCode = 'TICKET-' . strtoupper(uniqid('', true));
                    } while (TransactionTicket::where('ticket_code', $ticketCode)->exists());

                    TransactionTicket::create([
                        'transaction_id' => $transaction->id,
                        'ticket_id' => $ticket->id,
                        'name' => $ticket->name,
                        'description' => $ticket->description,
                        'price' => $ticket->price,
                        'quantity' => $quantity,
                        'ticket_code' => $ticketCode,
                        'status' => 'inactive',
                    ]);

                    $ticketDetails[] = [
                        'id' => (string) $ticket->id,
                        'price' => (int) $ticket->price,
                        'quantity' => $quantity,
                        'name' => $ticket->name,
                    ];
                }

                $transaction->update(['price' => (int) round($totalAmount)]);

                \Midtrans\Config::$serverKey = config('midtrans.server_key');
                \Midtrans\Config::$isProduction = config('midtrans.is_production', false);
                \Midtrans\Config::$isSanitized = true;
                \Midtrans\Config::$is3ds = true;

                $orderId = 'TRX-' . $transaction->id . '-' . time();

                $params = [
                    'transaction_details' => [
                        'order_id' => $orderId,
                        'gross_amount' => (int) round($totalAmount),
                    ],
                    'customer_details' => [
                        'first_name' => Auth::user()->name,
                        'email' => Auth::user()->email,
                    ],
                    'item_details' => $ticketDetails,
                ];

                $snapToken = \Midtrans\Snap::getSnapToken($params);
                $transaction->update(['snap_token' => $snapToken]);

                return redirect()->route('checkout', $transaction->id);
            });
        } catch (\Throwable $th) {
            Log::error('Checkout failed', [
                'user_id' => Auth::id(),
                'message' => $th->getMessage(),
            ]);

            return back()->with('error', 'An error occurred while processing your order. Please try again.');
        }
    }

    public function checkout(Transaction $transaction)
    {
        abort_unless($transaction->user_id === Auth::id(), 403);

        $tickets = TransactionTicket::where('transaction_id', $transaction->id)
            ->with('ticket.events')
            ->get();

        abort_if($tickets->isEmpty(), 404);

        return view('checkout', compact('transaction', 'tickets'));
    }

    public function success(Transaction $transaction)
    {
        abort_unless($transaction->user_id === Auth::id(), 403);

        DB::transaction(function () use ($transaction) {
            $transaction = Transaction::lockForUpdate()->findOrFail($transaction->id);

            if ($transaction->status === TransactionStatus::pending) {
                $items = TransactionTicket::where('transaction_id', $transaction->id)
                    ->lockForUpdate()
                    ->get();

                foreach ($items as $item) {
                    $ticket = Ticket::lockForUpdate()->findOrFail($item->ticket_id);

                    if ($ticket->quantity < $item->quantity) {
                        $transaction->update(['status' => TransactionStatus::failed]);
                        throw new \RuntimeException('Ticket stock changed before payment completed.');
                    }

                    $ticket->decrement('quantity', $item->quantity);
                    $item->update(['status' => 'active']);
                }

                $transaction->update(['status' => TransactionStatus::success]);
            }
        });

        return view('success');
    }
}
