<?php

namespace App\Http\Controllers;

use App\Models\AbsenceRequest;
use Illuminate\Http\Request;

class AdminRequestController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status');
        $search = trim($request->input('search', ''));

        $query = AbsenceRequest::with('employee')->latest();

        if (in_array($status, ['pending', 'approved', 'rejected'], true)) {
            $query->where('status', $status);
        } else {
            $status = null;
        }

        if ($search) {
            $query->whereHas('employee', function ($employeeQuery) use ($search) {
                $employeeQuery->where('nom_complet', 'LIKE', "%{$search}%")
                    ->orWhere('matricule', 'LIKE', "%{$search}%")
                    ->orWhere('cin', 'LIKE', "%{$search}%");
            });
        }

        $requests = $query->paginate(15)->withQueryString();
        $counts = [
            'all' => AbsenceRequest::count(),
            'pending' => AbsenceRequest::where('status', 'pending')->count(),
            'approved' => AbsenceRequest::where('status', 'approved')->count(),
            'rejected' => AbsenceRequest::where('status', 'rejected')->count(),
        ];

        return view('admin.requests.index', compact('requests', 'status', 'search', 'counts'));
    }

    public function updateStatus(Request $request, AbsenceRequest $absenceRequest)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $absenceRequest->update($validated);

        return back()->with('success', 'تم تحديث حالة الطلب بنجاح');
    }
}
