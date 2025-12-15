<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

use function PHPUnit\Framework\isNull;

class RoomController extends Controller
{
    public function list(Request $request)
    {
        $search = $request->input('search');

        // Start query builder
        $query = DB::table('rooms as r')
            ->join('houses as h', 'r.houseNo', '=', 'h.id')
            ->join('block as b', 'h.blockId', '=', 'b.id')
            ->join('room_type as rt', 'r.room_type', '=', 'rt.id')
            ->join('residency as rs', 'b.residency_id', '=', 'rs.id')
            ->select(
                'r.id',
                'b.name as blockName',
                'rs.name as residencyName',
                'h.houseNo as houseNo',
                'rt.name as roomTypeName',
                'r.room_status',
                'r.slot'
            );

        // Apply search filter
        if ($request->filled('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('b.name', 'like', '%' . $search . '%')
                    ->orWhere('rs.name', 'like', '%' . $search . '%')
                    ->orWhere('h.houseNo', 'like', '%' . $search . '%')
                    ->orWhere('rt.name', 'like', '%' . $search . '%')
                    ->orWhere('r.room_status', 'like', '%' . $search . '%');
            });
        }

        // Filter by block
        if ($request->filled('block')) {
            $query->where('b.id', $request->block);
        }

        // Filter by residency
        if ($request->filled('residency')) {
            $query->where('rs.id', $request->residency);
        }

        // Execute the query
        $rooms = $query->get();

        // Dropdown options
        $blocks = DB::table('block')->pluck('name', 'id');
        $residencies = DB::table('residency')->pluck('name', 'id');

        return view('rooms.list', compact('rooms', 'search', 'blocks', 'residencies'));
    }


    public function updateStatus(Request $request, $id)
    {
        DB::table('rooms')->where('id', $id)->update([
            'room_status' => $request->room_status,
        ]);

        return redirect()->back()->with('success', 'Room status updated successfully!');
    }

    public function form(Request $request)
    {

        if ($request->residency == null) {
//            dd('test');
            return redirect()->route('bookings.create');
        }

        $check = DB::table('rooms as a')
            ->join('houses as b', 'a.houseNo', '=', 'b.id')
            ->join('block as c', 'b.blockId', '=', 'c.id')
            ->join('residency as d', 'c.residency_id', '=', 'd.id')
            ->where('d.id', $request->residency)
            ->where('c.id', $request->block)
            ->where('a.room_type', $request->room_type)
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
        $validatedData = $request->validate([
            'residency' => 'required',
            'block' => 'required',
            'room_type' => 'required',
//            'special_request' => 'required|nullable',
            'group_size' => 'nullable|integer|min:1',
            'medical_report' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('medical_report')) {
            $file = $request->file('medical_report');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('upload', $filename, 'public'); // important: 3rd argument is disk name

        } else {
            $filename = null;
        }




        // if ($request->hasFile('medical_report')) {
        //     $file = $request->file('medical_report');
        //     $filename = time() . '_' . $file->getClientOriginalName();
        //     $path = $file->storeAs('public/upload', $filename);

        //     // Debugging: Log the file details
        //     Log::info('File upload details:', [
        //         'original_name' => $file->getClientOriginalName(),
        //         'mime_type' => $file->getMimeType(),
        //         'size' => $file->getSize(),
        //         'path' => $path,
        //     ]);
        // }

        $rooms = DB::table('rooms as a')
            ->join('houses as b', 'a.houseNo', '=', 'b.id')
            ->where('b.blockId', $validatedData['block'])
            ->where('a.room_type', $validatedData['room_type'])
            ->select('a.*')
            ->get();

        $level = DB::table('houses as h')
            ->join('rooms as r', 'h.id', '=', 'r.houseNo')
            ->where('h.blockId', $validatedData['block'])
            ->where('r.room_type', $validatedData['room_type']) // Filter by selected room type
            ->select('h.level')
            ->distinct()
            ->get();




        return view('rooms.confirm', [
            'rooms' => $rooms,
            'level' => $level,
            'filename' => $filename ?? null,
            'residency' => $validatedData['residency'],
            'block' => $validatedData['block'],
            'room_type' => $validatedData['room_type'],
            'special_request' => $request->special_request,
            'group_size' => $validatedData['group_size'] ?? null,
        ]);
    }

    public function confirm(Request $request)
    {
        if ($request->residency == null) {
            $roomTypes = DB::table('room_type')->get();
            return redirect()->route('bookings.create');
        }
        // Validate the request data

        $rooms = $request->input('rooms');
        $level = $request->input('level');
        $residency = $request->input('residency');
        $block = $request->input('block');
        $room_type = $request->input('room_type');
//        $special_request = $request->input('special_request');
        $group_size = $request->input('group_size');
        $filename = $request->input('filename');

        return view('rooms.confirm', compact('rooms', 'level', 'residency', 'block', 'room_type', 'special_request', 'group_size', 'filename'));
    }

    public function form2(Request $request)
    {
//        if ($request->residency == null) {
//            $roomTypes = DB::table('room_type')->get();
//
//            return redirect()->route('bookings.create');
//        }

        $validatedData = $request->validate([
            'residency' => 'required',
            'block' => 'required',
            'room_type' => 'required',
//            'special_request' => 'required|nullable',
            'group_size' => 'nullable|integer|min:1',
            'filename' => 'nullable|string',
            'room_option' => 'required',
        ]);

        $rooms = DB::table('rooms as a')
            ->join('houses as b', 'a.houseNo', '=', 'b.id')
            ->join('room_type as c', 'a.room_type', '=', 'c.id')
            ->where('a.id', $validatedData['room_option'])
            ->select('a.*')
            ->first();



        $house_name = DB::table('houses')
        ->select('houseNo', 'id')
        ->where('id',$rooms->houseNo)
        ->first();

        // $level = DB::table('houses')
        //     ->where('blockId', $validatedData['block'])
        //     ->select('level')
        //     ->distinct()
        //     ->get();

//        dd($request->all());

        $check = DB::table('rooms as a')
            ->join('houses as b', 'a.houseNo', '=', 'b.id')
            ->join('block as c', 'b.blockId', '=', 'c.id')
            ->join('residency as d', 'c.residency_id', '=', 'd.id')
            ->where('d.id', $request->residency)
            ->where('c.id', $request->block)
            ->where('a.room_type', $request->room_type)
            ->where('a.id', $validatedData['room_option'])
            ->select('a.*')
            ->get();

//        dd($check);




        $available = 0;
        foreach ($check as $room) {
            if ($room->slot >= 1) {
                        $available = 1;

                break;
            }
        }

//        dd($available);


        if ($available === 0) {
            return redirect()->route('bookings.create')->with('error', 'No more available rooms in this block.');
        }

        $res_name = DB::table('residency')
        ->select('name')
        ->where('id',$validatedData['residency'])
        ->first();

        $block_name = DB::table('block')
        ->select('name')
        ->where('id',$validatedData['block'])
        ->first();

        $rt_name = DB::table('room_type')
        ->select('name')
        ->where('id',$validatedData['room_type'])
        ->first();




        return view('rooms.payment', [
            'house_name' => $house_name->houseNo,
            'res_name' => $res_name,
            'block_name' => $block_name,
            'rt_name' => $rt_name,
            'rooms' => $rooms,
            // 'level' => $level,
            'houseId' => $house_name->id,
            'residency' => $validatedData['residency'],
            'block' => $validatedData['block'],
            'room_type' => $validatedData['room_type'],
            'special_request' => $request->special_request,
            'group_size' => $validatedData['group_size'] ?? null,
            'room_option' => $validatedData['room_option'],
            'filename' => $validatedData['filename'] ?? null,
        ]);
    }

    public function payment(Request $request)
    {
        // Validate the request data

        $rooms = $request->input('rooms');
        $level = $request->input('level');
        $residency = $request->input('residency');
        $block = $request->input('block');
        $room_type = $request->input('room_type');
        $special_request = $request->input('special_request');
        $group_size = $request->input('group_size');

        return view('rooms.confirm', compact('rooms', 'level', 'residency', 'block', 'room_type', 'special_request', 'group_size'));
    }

    public function getBlocks($residencyId)
    {
        $blocks = DB::table('block')
            ->where('residency_id', $residencyId)
            ->get();

        return response()->json($blocks);
    }

    public function getRoomTypes($residencyId, $blockId)
    {
        $roomTypes = DB::table('rooms as a')
            ->distinct()
            ->join('houses as b', 'b.id', '=', 'a.houseNo')
            ->join('block as c', 'c.id', '=', 'b.blockId')
            ->join('residency as d', 'd.id', '=', 'c.residency_id')
            ->join('room_type as e', 'e.id', '=', 'a.room_type')
            ->where('d.id', $residencyId)
            ->where('c.id', $blockId)
            ->select('e.id', 'e.name') // Include both id and name
            ->get();

        return response()->json($roomTypes);
    }


    public function getHouse($level, $blockId)
    {
        $house = DB::table('houses')
            ->where('blockId', $blockId)
            ->where('level', $level)
            ->get();

        return response()->json($house);
    }

    public function getRoom($houseId)
    {
        $room_options = DB::table('rooms as a')
            ->join('houses as b', 'a.houseNo', '=', 'b.id')
            ->join('room_type as c', 'a.room_type', '=', 'c.id')
            ->where('b.id', $houseId)
            ->where('a.slot', '>', 0) // Ensure slot is greater than 0
            ->select('a.id as id', 'a.slot as slot', 'c.name as room_type')
            ->get()
            ->map(function ($item, $index) {
                $item->count = $index + 1; // Add a count property starting from 1
                return $item;
            });

        return response()->json($room_options);
    }


    // Show the form for creating a new resource
    public function create()
    {
        $roomTypes = DB::table('room_type')->get();
        return view('rooms.create', compact('roomTypes'));
    }

    public function results()
    {
        return view('rooms.result');
    }

    // Store a newly created resource in storage
    public function store(Request $request)
    {
        $validated = $request->validate([
            'roomNo' => 'required|string|max:255',
            'roomType' => 'required|in:Superior Sharing,Deluxe Sharing,Superior Single,Deluxe Single,Premium Single',
            'residency' => 'required|in:Amanah,Cendikiawan,Murni,Ilmu',
            'block' => 'required|integer',
            'price' => 'required|numeric',
            'room_status' => 'required|in:Available,Unavailable',
            'studentID' => 'nullable|exists:students,id',
        ]);

        Room::create($validated);
        return redirect()->route('rooms.index')->with('success', 'Room created successfully.');
    }

    // Display the specified resource
    public function show(Room $room)
    {
        return view('rooms.show', compact('room'));
    }

    // Show the form for editing the specified resource
    public function edit(Room $room)
    {
        return view('rooms.edit', compact('room'));
    }

    // Update the specified resource in storage
    public function update(Request $request, Room $room)
    {
        $validated = $request->validate([
            'roomNo' => 'required|string|max:255',
            'roomType' => 'required|in:Superior Sharing,Deluxe Sharing,Superior Single,Deluxe Single,Premium Single',
            'residency' => 'required|in:Amanah,Cendikiawan,Murni,Ilmu',
            'block' => 'required|integer',
            'price' => 'required|numeric',
            'room_status' => 'required|in:Available,Unavailable',
            'studentID' => 'nullable|exists:students,id',
        ]);

        $room->update($validated);
        return redirect()->route('rooms.index')->with('success', 'Room updated successfully.');
    }

    // Remove the specified resource from storage
    public function destroy(Room $room)
    {
        $room->delete();
        return redirect()->route('rooms.index')->with('success', 'Room deleted successfully.');
    }
}
