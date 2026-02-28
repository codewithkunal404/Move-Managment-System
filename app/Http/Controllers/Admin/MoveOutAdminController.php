<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{MoveOutRequest, DamageItem};
use App\Services\MoveOutService;
use Illuminate\Http\Request;

class MoveOutAdminController extends Controller
{
    public function __construct(private MoveOutService $service) {}

    /**
     * List all move-out requests
     */
    public function index(Request $request)
    {
        $status   = $request->get('status', 'all');
        $query    = MoveOutRequest::with(['tenant', 'unit'])->latest();

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $moveOuts = $query->paginate(15);
        $counts   = MoveOutRequest::selectRaw('status, count(*) as total')
                        ->groupBy('status')->pluck('total','status');

        return view('admin.moveout.index', compact('moveOuts', 'status', 'counts'));
    }

    /**
     * View single move-out request (Admin detail)
     */
    public function show(MoveOutRequest $moveOut)
    {
        $moveOut->load(['tenant', 'unit', 'agreement', 'damageItems', 'activities.user', 'inspector', 'approver']);
        return view('admin.moveout.show', compact('moveOut'));
    }

    /**
     * Schedule inspection
     */
    public function scheduleInspection(MoveOutRequest $moveOut)
    {
        $this->service->scheduleInspection($moveOut);
        return back()->with('success', 'Inspection scheduled.');
    }

    /**
     * Show inspection form
     */
    public function inspectionForm(MoveOutRequest $moveOut)
    {
        return view('admin.moveout.inspection', compact('moveOut'));
    }

    /**
     * Submit inspection result
     */
    public function submitInspection(Request $request, MoveOutRequest $moveOut)
    {
        $validated = $request->validate([
            'result'                    => 'required|in:ok,damages_found',
            'notes'                     => 'nullable|string',
            'damages'                   => 'nullable|array',
            'damages.*.description'     => 'required_with:damages|string',
            'damages.*.charge'          => 'required_with:damages|numeric|min:0',
            'damages.*.photo'           => 'nullable|image|max:2048',
        ]);

        // Handle photo uploads
        if (!empty($validated['damages'])) {
            foreach ($validated['damages'] as $i => &$item) {
                if ($request->hasFile("damages.{$i}.photo")) {
                    $item['photo_path'] = $request->file("damages.{$i}.photo")
                        ->store('damage-photos', 'public');
                }
            }
        }

        $this->service->submitInspection($moveOut, $validated);

        return redirect()->route('admin.moveout.show', $moveOut)
            ->with('success', 'Inspection submitted.');
    }

    /**
     * Generate settlement calculation
     */
    public function calculateSettlement(MoveOutRequest $moveOut)
    {
        $this->service->calculateSettlement($moveOut);
        return redirect()->route('admin.moveout.show', $moveOut)
            ->with('success', 'Settlement calculated successfully.');
    }

    /**
     * Show settlement review + approval form
     */
    public function settlementForm(MoveOutRequest $moveOut)
    {
        $moveOut->load(['tenant', 'unit', 'agreement', 'damageItems']);
        return view('admin.moveout.settlement', compact('moveOut'));
    }

    /**
     * Manager approves move-out
     */
    public function approve(Request $request, MoveOutRequest $moveOut)
    {
        $request->validate(['manager_notes' => 'nullable|string']);

        $this->service->approve($moveOut, $request->manager_notes);

        return redirect()->route('admin.moveout.index')
            ->with('success', "Move-out approved. Unit is now available.");
    }
}
