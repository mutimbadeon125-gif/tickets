<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    // GET /showticket
    public function index(Request $request)
    {
        $auth = $request->user();
        if ($auth && ($auth->role ?? 'user') === 'admin') {
            $tickets = Ticket::with('assignedUser')->get();
        } else {
            $tickets = Ticket::with('assignedUser')
                ->where(function ($q) use ($auth) {
                    $q->where('assigned_user_id', $auth?->id)
                      ->orWhere('created_by', $auth?->id);
                })->get();
        }

        return response()->json($tickets);
    }

    // GET /show/{id}
    public function show(Request $request, $id)
    {
        $auth = $request->user();
        $ticket = Ticket::with('assignedUser')->findOrFail($id);

        if (! $auth) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        if (($auth->role ?? 'user') !== 'admin' && $ticket->assigned_user_id !== $auth->id && $ticket->created_by !== $auth->id) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        return response()->json($ticket);
    }

    // POST /createticket
    public function store(Request $request)
    {
        $auth = $request->user();
        if (! $auth) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'nullable|string',
            'priority' => 'nullable|integer|min:1|max:3',
            'assigned_user_id' => 'nullable|exists:users,id',
        ]);

        // Only admin may set assigned_user_id on create
        if (($auth->role ?? 'user') !== 'admin') {
            unset($data['assigned_user_id']);
        }

        // record creator
        $data['created_by'] = $auth->id;

        $ticket = Ticket::create($data);

        return response()->json($ticket->load('assignedUser'));
    }

    // PATCH /updateticket/{id}
    public function update(Request $request, $id)
    {
        $auth = $request->user();
        if (! $auth) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $ticket = Ticket::findOrFail($id);

        // Only admin, assigned user, or creator can update
        if (($auth->role ?? 'user') !== 'admin' && $ticket->assigned_user_id !== $auth->id && $ticket->created_by !== $auth->id) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $data = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'status' => 'nullable|string',
            'priority' => 'nullable|integer|min:1|max:3',
            'assigned_user_id' => 'nullable|exists:users,id',
        ]);

        // Non-admins cannot change the assigned user or created_by
        if (($auth->role ?? 'user') !== 'admin') {
            unset($data['assigned_user_id']);
            unset($data['created_by']);
        }

        $ticket->update($data);

        return response()->json($ticket->load('assignedUser'));
    }

    // DELETE /deleteticket/{id}
    public function destroy(Request $request, $id)
    {
        $auth = $request->user();
        if (! $auth) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $ticket = Ticket::findOrFail($id);

        // allow delete by admin, assigned user, or creator
        if (($auth->role ?? 'user') !== 'admin' && $ticket->assigned_user_id !== $auth->id && $ticket->created_by !== $auth->id) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $ticket->delete();
        return response()->json(null, 204);
    }

    // POST /assignticket
    public function assign(Request $request)
    {
        $auth = $request->user();
        if (! $auth || ($auth->role ?? 'user') !== 'admin') {
            return response()->json(['message' => 'Forbidden. Admins only.'], 403);
        }

        $data = $request->validate([
            'ticket_id' => 'required|exists:tickets,id',
            'user_id' => 'required|exists:users,id',
        ]);

        $ticket = Ticket::findOrFail($data['ticket_id']);
        $ticket->assigned_user_id = $data['user_id'];
        $ticket->save();

        return response()->json($ticket->load('assignedUser'));
    }
}
