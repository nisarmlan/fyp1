<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Student;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;


class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $blockId = $request->input('block');       // block filter
        $residencyId = $request->input('residency'); // residency filter

        $user = Auth::user();
        $role = $user->role;

        $query = DB::table('bookings as a')
            ->select(
                'a.id as booking_id',
                'a.booking_status',
                'a.transaction_id',
                'a.order_id',
                'a.created_at as booking_date',
                'c.houseNo',
                'd.name as room_type',
                'e.name as block',
                'e.id as block_id',
                'g.id as residency_id',
                'g.name as residency_name',
                'a.studentID',
                'f.name as student_name',
                'f.email as student_email'
            )
            ->join('rooms as b', 'a.roomID', '=', 'b.id')
            ->join('houses as c', 'b.houseNo', '=', 'c.id')
            ->join('room_type as d', 'b.room_type', '=', 'd.id')
            ->join('block as e', 'c.blockId', '=', 'e.id')
            ->join('residency as g', 'e.residency_id', '=', 'g.id') // added for residency filter
            ->join('users as f', 'a.studentID', '=', 'f.id');

        // Only filter for students
        if ($role === 'student') {
            $query->where('a.studentID', $user->id);
        }

        // Apply search (by student name, email, or transaction ID)
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('f.name', 'like', "%$search%")
                    ->orWhere('f.email', 'like', "%$search%")
                    ->orWhere('a.transaction_id', 'like', "%$search%");
            });
        }

        // Apply block filter
        if (!empty($blockId)) {
            $query->where('e.id', $blockId);
        }

        // Apply residency filter
        if (!empty($residencyId)) {
            $query->where('g.id', $residencyId);
        }

        $bookings = $query->get();

        // Get filter options for dropdowns
        $blocks = DB::table('block')->select('id', 'name')->get();
        $residencies = DB::table('residency')->select('id', 'name')->get();

        return view('bookings.index', compact('bookings', 'blocks', 'residencies'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $students = Student::all(); // Fetch all students
        $userGender = Auth::user()->gender; // 'P' or 'L'
        $residencies = DB::table('residency')
            ->where('gender', $userGender)
            ->get();
        $rooms = Room::all(); // Fetch all rooms
        $roomTypes = DB::table('room_type')->get();
        $userId = Auth::user()->id;

        $check = DB::table('bookings')->where('studentId',$userId)->where('booking_status','approve')->count();

        if($check != 0){

            return view('bookings.create', compact('students', 'rooms', 'roomTypes', 'residencies', 'check'))->with('error', 'You have successfully booked a room. Therefore, you are not allowed to make another booking.');
        }
        return view('bookings.create', compact('students', 'rooms', 'roomTypes', 'residencies', 'check'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'studentID' => 'required|exists:students,id',
            'roomID' => 'required|exists:rooms,id',
            'checkInDate' => 'required|date',
            'checkOutDate' => 'required|date|after_or_equal:checkInDate',
            'booking_status' => 'required|in:approve,reject,in_progress',
            'remarks' => 'nullable|in:Disabilities,Illness,Injuries,Group Booking',
            'medical_img' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('medical_img')) {
            $filename = time() . '_' . $request->file('medical_img')->getClientOriginalName();
            $request->file('medical_img')->move(public_path('upload/medical_img'), $filename);
            $validated['medical_img'] = 'upload/medical_img/' . $filename;
        }


        Booking::create($validated);

        return redirect()->route('bookings.index')->with('success', 'Booking created successfully.');
    }


    /**
     * Display the specified resource.
     */
    public function show(Booking $booking)
    {
        $bookings = DB::table('bookings as a')
            ->select(
                'a.id as booking_id',
                'a.booking_status as booking_status',
                'a.transaction_id as transaction_id',
                'a.order_id as order_id',
                'a.created_at as booking_date',
                'c.houseNo as houseNo',
                'd.name as room_type',
                'e.name as block',
                'a.studentID as studentID',
                'f.name as student_name',
                'f.email as student_email',
                'a.medical_img as medical_img',
                'a.remarks as remarks',

            )
            ->join('rooms as b', 'a.roomID', '=', 'b.id')
            ->join('houses as c', 'b.houseNo', '=', 'c.id')
            ->join('room_type as d', 'b.room_type', '=', 'd.id')
            ->join('block as e', 'c.blockId', '=', 'e.id')
            ->join('users as f', 'a.studentID', '=', 'f.id')
            ->where('a.id', $booking->id)
            ->get();


        return view('bookings.show', compact('bookings'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Booking $booking)
    {
        return view('bookings.edit', compact('booking'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'studentID' => 'required|exists:students,id',
            'roomID' => 'required|exists:rooms,id',
            'checkInDate' => 'required|date',
            'checkOutDate' => 'required|date|after_or_equal:checkInDate',
            'booking_status' => 'required|in:approve,reject,in_progress',
            'remarks' => 'nullable|in:Disabilities,Illness,Injuries,Group Booking',
            'medical_img' => 'nullable|image|max:2048',
        ]);

        // Handle image upload if present
        if ($request->hasFile('medical_img')) {
            // Generate a new image name
            $imageName = 'student_' . $request->studentID . '_' . time() . '.' . $request->medical_img->extension();
            // Move the uploaded image to the specified path
            $request->medical_img->move(public_path('medical_img'), $imageName);
            // Store the relative path in the validated data
            $validated['medical_img'] = 'medical_img/' . $imageName;
        } else {
            // If no new image is uploaded, keep the existing image path
            $validated['medical_img'] = $booking->medical_img; // Retain the existing image path
        }

        $booking->update($validated);

        return redirect()->route('bookings.index')->with('success', 'Booking updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Booking $booking)
    {
        $booking->delete();

        return redirect()->route('bookings.index')->with('success', 'Booking deleted successfully.');
    }
}
