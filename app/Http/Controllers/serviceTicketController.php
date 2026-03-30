<?php

namespace App\Http\Controllers;

use App\Models\ServiceTicket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class ServiceTicketController extends Controller
{
    public function index()
    {
        return view('service-ticket.index');
    }

    public function getData()
    {
        $tickets = ServiceTicket::orderBy('Id', 'desc')->get();
        return response()->json($tickets);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'date_wo' => 'required|date',
            'branch' => 'required',
            'no_wo_client' => 'required',
            'type_wo' => 'required',
            'client' => 'required',
            'teknisi' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $ticket = ServiceTicket::create([
            'date_wo' => $request->date_wo,
            'branch' => $request->branch,
            'no_wo_client' => $request->no_wo_client,
            'type_wo' => $request->type_wo,
            'client' => $request->client,
            'is_active' => 1,
            'teknisi' => $request->teknisi
        ]);

        return response()->json(['message' => 'Data added successfully', 'data' => $ticket]);
    }

    public function update(Request $request, $id)
    {
        $ticket = ServiceTicket::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'date_wo' => 'required|date',
            'branch' => 'required',
            'no_wo_client' => 'required',
            'type_wo' => 'required',
            'client' => 'required',
            'teknisi' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $ticket->update([
            'date_wo' => $request->date_wo,
            'branch' => $request->branch,
            'no_wo_client' => $request->no_wo_client,
            'type_wo' => $request->type_wo,
            'client' => $request->client,
            'teknisi' => $request->teknisi
        ]);

        return response()->json(['message' => 'Data updated successfully', 'data' => $ticket]);
    }

    public function toggleStatus($id)
    {
        $ticket = ServiceTicket::findOrFail($id);
        $ticket->is_active = $ticket->is_active == 1 ? 0 : 1;
        $ticket->save();

        return response()->json(['message' => 'Status update successfully', 'is_active' => $ticket->is_active]);
    }

    public function destroy($id)
    {
        $ticket = ServiceTicket::findOrFail($id);
        $ticket->delete();

        return response()->json(['message' => 'Data deleted successfully']);
    }

    // Method bulk delete
    public function destroyMultiple(Request $request)
    {
        try {
            // Log untuk debugging
            Log::info('Bulk delete request received', [
                'all_data' => $request->all(),
                'ids' => $request->ids
            ]);
            
            // Ambil ID dari request
            $ids = $request->input('ids');
            
            // Decode jika ids adalah string JSON
            if (is_string($ids)) {
                $ids = json_decode($ids, true);
            }
            
            // Jika ids masih kosong
            if (empty($ids) || !is_array($ids)) {
                return response()->json([
                    'message' => 'No records selected or invalid data format'
                ], 400);
            }
            
            // memastikan ID = Integer
            $ids = array_map('intval', $ids);
            
            // Hapus data
            $deleted = ServiceTicket::whereIn('Id', $ids)->delete();
            
            return response()->json([
                'message' => $deleted . ' record(s) delete successfully',
                'deleted_count' => $deleted
            ]);
            
        } catch (\Exception $e) {
            Log::error('Bulk delete error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }
}