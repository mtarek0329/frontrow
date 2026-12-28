<?php

namespace App\Http\Controllers;

use App\Models\Seat;
use App\Http\Requests\StoreSeatRequest;
use App\Http\Requests\UpdateSeatRequest;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use PhpParser\Node\Stmt\Return_;

class SeatController extends Controller
{
    
    use AuthorizesRequests;
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Seat $seat)
    {
        $this->authorize('update', $seat);
        $request->validate([
        'hall_id' => 'required',
        'seat_number' => 'required',
        'seat_type' => 'required', 
        ]);
        
        $seat->update([
        'hall_id' =>  $request->hall_id,
        'seat_number' => $request->seat_number,
        'seat_type' => $request->seat_type, 
        ]);
        return response()->json($seat, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Seat $seat)
    {
        $this->authorize('delete', $seat);
        $seat->delete();
        
        return response()->json(["message" => "seat deleted successfully"], 200);

    }
}
