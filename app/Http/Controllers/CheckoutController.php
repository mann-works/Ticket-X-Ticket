<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Transaction;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\TransactionTicket;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function process(Request $request)
    {
        $validatedData = $request->validate([
            'tickets' => 'required|json',
        ]);

        $ticketsData = json_decode($validatedData['tickets'], true);

        if (empty($ticketsData)) {
            return back()->with('error', 'No tickets selected for checkout.');
        }

        try {
            DB::beginTransaction();

            $totalAmount = 0;
            $ticketDetails = [];

            // Buat transaksi utama
            $transaction = Transaction::create([
                'user_id' => Auth::user()->id,
                'price' => 0, // Akan diperbarui nanti
                'status' => 'pending',
                'snap_token' => null, // Placeholder
            ]);

            foreach ($ticketsData as $ticketData) {
                $ticket = Ticket::findOrFail($ticketData['id']);

                if ($ticket->quantity < $ticketData['quantity']) {
                    throw new \Exception("Insufficient quantity for ticket: {$ticket->name}");
                }

                // Deduct ticket quantity
                $ticket->quantity -= $ticketData['quantity'];
                $ticket->save();

                // Hitung total harga
                $totalAmount += $ticketData['quantity'] * $ticket->price;

                do {
                    $ticketCode = 'TICKET-' . strtoupper(uniqid());
                } while (TransactionTicket::where('ticket_code', $ticketCode)->exists());


                // Simpan tiket ke dalam TransactionTicket
                TransactionTicket::create([
                    'transaction_id' => $transaction->id,
                    'ticket_id' => $ticket->id,
                    'name' => $ticket->name,
                    'description' => $ticket->description,
                    'price' => $ticket->price,
                    'quantity' => $ticketData['quantity'],
                    'ticket_code' => $ticketCode,
                ]);
                $ticketDetails[] = [
                    'id' => $ticket->id,
                    'price' => $ticket->price,
                    'quantity' => $ticketData['quantity'],
                    'name' => $ticket->name,
                ];
            }
            // Perbarui harga total transaksi
            $transaction->update(['price' => $totalAmount]);

            // Konfigurasi Midtrans
            \Midtrans\Config::$serverKey = config('midtrans.serverKey');
            \Midtrans\Config::$isProduction = false;
            \Midtrans\Config::$isSanitized = true;
            \Midtrans\Config::$is3ds = true;

            // Persiapan parameter Midtrans
            $params = [
                'transaction_details' => [
                    'order_id' => 'TRX-' . $transaction->id . '-' . time(),
                    'gross_amount' => $totalAmount,
                ],
                'customer_details' => [
                    'first_name' => Auth::user()->name,
                    'email' => Auth::user()->email,
                ],
                'item_details' => $ticketDetails,
            ];

            // Generate Snap Token dari Midtrans
            $snapToken = \Midtrans\Snap::getSnapToken($params);

            // Update transaksi dengan Snap Token
            $transaction->update(['snap_token' => $snapToken]);

            DB::commit();

            return redirect()->route('checkout', $transaction->id);
        } catch (\Throwable $th) {
            DB::rollBack();
             dd(
        $th->getMessage(),
        $th->getFile(),
        $th->getLine()
    );
            // Log::error($th->getMessage());
            return back()->with('error', 'An error occurred while processing your order. Please try again.');
        }
    }

    public function checkout(Transaction $transaction)
    {
        // Ambil tiket berdasarkan TransactionTicket, bukan langsung dari relasi Transaction ke Ticket
        $tickets = TransactionTicket::where('transaction_id', $transaction->id)->with('ticket')->get();

        return view('checkout', compact('transaction', 'tickets'));
    }

    public function success(Transaction $transaction)
    {
        $transaction->status = 'success';
        $transaction->save();
        return view('success');
    }
}
