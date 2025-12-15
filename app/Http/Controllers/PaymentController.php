<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;


class PaymentController extends Controller
{
    public function pay(Request $request)

    {
//        dd($request->all());

        $check = DB::table('rooms as a')
            ->join('houses as b', 'a.houseNo', '=', 'b.id')
            ->join('block as c', 'b.blockId', '=', 'c.id')
            ->join('residency as d', 'c.residency_id', '=', 'd.id')
            ->where('a.id', $request->room_option)
            ->select('a.*')
            ->get();

        $available = 0;
        foreach ($check as $room) {
            if ($room->slot >= 1) {
                $available = 1;

                break;
            }
        }

        if ($available === 0) {
            return redirect()->route('bookings.create')->with('error', 'No more available rooms in this block.');
        }

        foreach ($check as $room) {
            if ($room->slot >= 1) {
                break;
            } else {
                return redirect()->route('bookings.create')->with('error', 'No more available rooms in this block.');
            }
        }

        $userEmail = Auth::user()->email;
        $userName = Auth::user()->name;
        $userId = Auth::user()->id;

        $getRoom = DB::table('rooms')
            ->where('id', $request->room_option)->first();
        $getRoomType = DB::table('room_type')
            ->where('id', $getRoom->room_type)
            ->first();


        $bookingId = DB::table('bookings')->insertGetId([
            'studentID' => $userId,
            'roomID' => $request->room_option, // Use order_id as roomID or map it accordingly
            'booking_status' => 'in_progress',
            // 'transaction_id' => $request->billcode,
            // 'order_id' => $request->order_id,
            'remarks' => $request->special_request ?? null,
            'created_at' => now(),
            'updated_at' => now(),
            'medical_img' => $request->filename ?? null,
        ]);


        $uniqueReferenceNo = 'INV-' . $bookingId . '-' . time();

        $response = Http::asForm()->post('https://dev.toyyibpay.com/index.php/api/createBill', [
            // 'userSecretKey' => 'hy81rho4-a3yh-0cmf-c7ha-7izxkuuf1842',

            'userSecretKey' => 'lcvmhh7u-5u6u-fn01-sakd-7jf1nzl1jt76',
            'categoryCode' => '7lmidevt',
            // 'categoryCode' => 'k6fqqfai',
            'billName' => 'Rent Room Bill',
            'billDescription' => 'Payment for Room Rental in' . $getRoomType->name,
            'billPriceSetting' => 1,
            'billPayorInfo' => 1,
            'billAmount' => 25100,
            'billReturnUrl' => route('payment.return'),
            'billCallbackUrl' => route('payment.callback'),
            'billExternalReferenceNo' => $uniqueReferenceNo,
            'billTo' => $userName,
            'billEmail' => $userEmail,
            'billPhone' => '0123456789',
        ]);

        $body = $response->json();

        if (isset($body[0]['BillCode'])) {
            $billCode = $body[0]['BillCode'];
            return redirect("https://dev.toyyibpay.com/{$billCode}");
        }

        return response()->json(['error' => 'Failed to create bill.'], 500);
    }

    public function handleReturn(Request $request)
    {
        // Log the return data for debugging
        Log::info('Toyyibpay Return: ', $request->all());
        $referenceNo = $request->order_id; // Example: 'INV-101-1684748392'
        $roomOption = explode('-', $referenceNo)[1]; // Extract room_option (e.g., 101)


        // Check if the payment was successful
        if ($request->status_id == '1') { // Assuming '1' indicates success
            $userId = Auth::user()->id;

            // Store data in the booking table
            DB::table('bookings')->where('id',$roomOption)->update([
                'studentID' => $userId,
                'booking_status' => 'approve',
                'transaction_id' => $request->billcode,
                'order_id' => $request->order_id,
                'updated_at' => now(),
            ]);

            // Update the slot for the specific room
            $getRoom = DB::table('rooms')->where('id', $roomOption)->first();
            $currentSlot = $getRoom->slot - 1;

            DB::table('rooms')
                ->where('id', $getRoom->id)
                ->update(['slot' => $currentSlot]);

            // Log success
            Log::info('Booking successfully stored in the database.');

            // Redirect to result page with success
            return redirect()->route('rooms.results')->with('status', 'success');
        } else {
            // Log failure
            Log::warning('Payment failed or was not successful.');
            DB::table('bookings')->where('id',$roomOption)->update([

                'booking_status' => 'in_progress',
                'updated_at' => now(),
            ]);

            // Redirect to result page with failure
            return redirect()->route('rooms.results')->with('status', 'failure');
        }
    }

    public function handleCallback(Request $request)
    {
        // Handle background callback from Toyyibpay (payment status update)
        // Usually used to update your database
        Log::info('Toyyibpay Callback: ', $request->all());
        $userId = Auth::user()->id;


        if ($request->status == '1') { // Assuming '1' indicates success
            // Store data in the booking table
            DB::table('bookings')->insert([
                'studentID' => $userId, // Assuming the user is logged in
                'roomID' => $request->room_option, // Pass room_id from your form or ToyyibPay metadata

                'booking_status' => 'approve', // Set default status
                'transaction_id' => $request->billcode,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $getRoom = DB::table('rooms')
                ->where('id', $request->room_option)->first();

            $currentSlot = $getRoom->slot - 1; // Decrease the slot by 1

            DB::table('rooms')
                ->where('id', $getRoom->id) // Update only the specific room
                ->update([
                    'slot' => $currentSlot,
                ]);

            // Log success

            Log::info('Booking successfully stored in the database.');
            return redirect()->route('rooms.result')->with('status', 'success');
        } else {
            // Log failure
            Log::warning('Payment failed or was not successful.');
            return redirect()->route('rooms.result')->with('status', 'failure');
        }

        return response('OK', 200);
    }
}
