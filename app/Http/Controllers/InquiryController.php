<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use App\Models\ProjectType;
use App\Support\InquiryHints;
use App\Support\QuotationPages;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class InquiryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = Inquiry::with('projectType');

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('id', $search) // <-- Add this line for ID search
                  ->orWhere('name', 'like', "%$search%")
                  ->orWhere('phone', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%")
                  ->orWhere('location', 'like', "%$search%")
                  ->orWhere('description', 'like', "%$search%")
                  ->orWhere('status', 'like', "%$search%");
            });
        }

        // Optional filters used by the status chips and the category menu.
        $status = in_array($request->query('status'), Inquiry::STATUSES, true) ? $request->query('status') : null;
        $typeId = $request->filled('type') ? (int) $request->query('type') : null;
        if ($status) {
            $query->where('status', $status);
        }
        if ($typeId) {
            $query->where('project_type_id', $typeId);
        }

        $data = $query->orderBy('id', 'desc')->paginate(20)->withQueryString();

        if ($request->ajax()) {
            return view('partials.inquiries-results', compact('data'));
        }

        $statusCounts = Inquiry::selectRaw('status, COUNT(*) as count')
            ->when($typeId, fn ($q) => $q->where('project_type_id', $typeId))
            ->groupBy('status')
            ->pluck('count', 'status');
        $projectTypes = ProjectType::orderBy('title')->get();

        return view('inquiries', compact('data', 'status', 'typeId', 'statusCounts', 'projectTypes'));
    }

    public function dashboard()
    {
        // Total inquiries
        $totalInquiries = Inquiry::count();

        // Inquiries by project type (assuming titles: Hospital, Residential, Commercial, Industrial)
        $projectTypes = ProjectType::pluck('id', 'title'); // ['Hospital' => 1, ...]
        $hospitalCount = Inquiry::where('project_type_id', $projectTypes['Hospital'] ?? 0)->count();
        $residentialCount = Inquiry::where('project_type_id', $projectTypes['Residential'] ?? 0)->count();
        $commercialCount = Inquiry::where('project_type_id', $projectTypes['Commercial'] ?? 0)->count();
        $industrialCount = Inquiry::where('project_type_id', $projectTypes['Industrial'] ?? 0)->count();

        // Latest 5 inquiries
        $latestInquiries = Inquiry::with('projectType')->orderBy('id', 'desc')->take(13)->get();

        // Status counts (for progress bars or stats)
        $statusCounts = Inquiry::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        // Example: For chart data, you can prepare monthly counts
        $monthlyCounts = Inquiry::selectRaw('MONTH(date) as month, COUNT(*) as count')
            ->whereYear('date', now()->year)
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('count', 'month');

        // Every category with its count, largest first (the old four tiles were hard-coded).
        $typeCounts = Inquiry::selectRaw('project_type_id, COUNT(*) as count')
            ->groupBy('project_type_id')
            ->pluck('count', 'project_type_id');
        $categoryCounts = ProjectType::all()
            ->map(fn ($type) => ['id' => $type->id, 'title' => $type->title, 'count' => (int) ($typeCounts[$type->id] ?? 0)])
            ->sortByDesc('count')
            ->values();

        $todayFollowups = \App\Models\Followup::with('inquiry.projectType')
            ->whereDate('followup_date', now()->toDateString())
            ->orderBy('followup_date')
            ->get();

        $thisMonthCount = Inquiry::whereYear('date', now()->year)->whereMonth('date', now()->month)->count();
        $lastMonth = now()->startOfMonth()->subMonth();
        $lastMonthCount = Inquiry::whereYear('date', $lastMonth->year)->whereMonth('date', $lastMonth->month)->count();

        // Trend chart: inquiries received per day (last 30), month (last 12) and year,
        // split by their current status and source. Rows are [period, status, source, count].
        $trendRows = function (string $periodSql, ?string $from) {
            return Inquiry::selectRaw("$periodSql as p, status, COALESCE(source, '') as src, COUNT(*) as c")
                ->when($from, fn ($q) => $q->whereRaw('DATE(`date`) >= ?', [$from]))
                ->whereRaw('YEAR(`date`) >= 2000') // skip mistyped years such as 0026
                ->groupBy('p', 'status', 'src')
                ->get()
                ->map(fn ($r) => [(string) $r->p, $r->status, $r->src, (int) $r->c])
                ->values();
        };
        $trend = [
            'today' => now()->toDateString(),
            'days' => $trendRows('DATE(`date`)', now()->subDays(29)->toDateString()),
            'months' => $trendRows("DATE_FORMAT(`date`, '%Y-%m')", now()->startOfMonth()->subMonths(11)->toDateString()),
            'years' => $trendRows('YEAR(`date`)', null),
        ];

        // Pass all data to the dashboard view
        return view('index', compact(
            'trend',
            'categoryCounts',
            'todayFollowups',
            'thisMonthCount',
            'lastMonthCount',
            'totalInquiries',
            'hospitalCount',
            'residentialCount',
            'commercialCount',
            'industrialCount',
            'latestInquiries',
            'statusCounts',
            'monthlyCounts'
        ));
    }

    public function inquiryByType($id)
    {
        // Get latest inquiries for the type and paginate
        $data = Inquiry::with('projectType')
            ->where('project_type_id', $id)
            ->orderBy('id', 'desc')
            ->paginate(40);

        // Optionally, fetch the project type title for display
        $projectType = ProjectType::find($id);

        // Pass data and projectType to the view
        return view('inquiry-by-type', compact('data', 'projectType'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $projectType = ProjectType::all();

        return view('add-inquiry', compact('projectType'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $InquiryData = new Inquiry();
        $InquiryData->name = $request->input('name');
        $InquiryData->phone = $request->input('phone');
        $InquiryData->email = $request->input('email') ?: 'admin@email.com';
        $InquiryData->project_type_id = $request->input('project_type');
        $InquiryData->description = $request->input('project_detail');
        $InquiryData->location = $request->input('location');
        $InquiryData->status = $request->input('status');
        $InquiryData->source = $request->input('source'); // <-- Add this line
        $InquiryData->date = $request->input('inquiry_date');
        $InquiryData->response = $request->input('response') ?: 'Not contacted Yet.';
        $InquiryData->credibility = $request->input('credibility', 50); // <-- Add this line

        // Handle Quotation PDF
        if ($request->hasFile('quotation')) {
            $file = $request->file('quotation');
            if ($file->getClientOriginalExtension() === 'pdf') {
                $filename = time().'_quotation_'.$file->getClientOriginalName();
                $file->move(public_path('quotations'), $filename);
                $InquiryData->quotation = $filename;
            } else {
                $InquiryData->quotation = 'nofile.pdf';
            }
        } else {
            $InquiryData->quotation = 'nofile.pdf';
        }

        // Handle Client Documents PDF
        if ($request->hasFile('client_documents')) {
            $clientFile = $request->file('client_documents');
            if ($clientFile->getClientOriginalExtension() === 'pdf') {
                $clientFilename = time().'_client_'.$clientFile->getClientOriginalName();
                $clientFile->move(public_path('documents'), $clientFilename);
                $InquiryData->document = $clientFilename; // Use 'document' here
            }
        }

        $InquiryData->save();

        return redirect('inquiries')->with('success', 'Inquiry saved successfully!');
    }

    /**
     * Display the specified resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $inquiry = Inquiry::with(['projectType', 'followups' => function ($query) {
            $query->orderBy('followup_date', 'desc')->take(10);
        }])->findOrFail($id);

        return view('view-inquiry', compact('inquiry'));
    }

    /**
     * Client details for the quotation builders, looked up by inquiry number.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function quotationClient($id)
    {
        $inquiry = Inquiry::with('projectType')->find($id);

        if (!$inquiry) {
            return response()->json(['message' => 'Inquiry not found'], 404);
        }

        return response()->json([
            'id' => $inquiry->id,
            'name' => $inquiry->name,
            'location' => $inquiry->location,
            'project_type' => optional($inquiry->projectType)->title,
            'description' => $inquiry->description,
            'hints' => (object) InquiryHints::read($inquiry->description, $inquiry->location),
        ]);
    }

    /**
     * Prepare Quotation: open the quotation page for this inquiry — the one picked (?page=house|plaza|hospital),
     * else the one its project category maps to, else a page asking which one to use.
     */
    public function prepareQuotation(Request $request, $id)
    {
        $inquiry = Inquiry::with('projectType')->findOrFail($id);
        $page = $request->query('page');
        if (!QuotationPages::exists($page)) {
            $page = QuotationPages::forCategory(optional($inquiry->projectType)->title);
        }
        if ($page) {
            return redirect(QuotationPages::urlFor($page, $inquiry->id));
        }

        return view('prepare-quotation', ['inquiry' => $inquiry, 'pages' => QuotationPages::PAGES]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $id)
    {
        $projectType = ProjectType::all();
        $data = Inquiry::findorfail($id);

        return view('update-inquiry', compact('projectType', 'data'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Inquiry $inquiry)
    {
        $id = $request->input('id');
        $Inquiry = Inquiry::findorfail($id);

        $Inquiry->name = $request->input('name');
        $Inquiry->phone = $request->input('phone');
        $Inquiry->email = $request->input('email');
        $Inquiry->project_type_id = $request->input('project_type');
        $Inquiry->description = $request->input('project_detail');
        $Inquiry->location = $request->input('location');
        $Inquiry->status = $request->input('status');
        $Inquiry->source = $request->input('source'); // <-- Add this line
        $Inquiry->date = $request->input('inquiry_date');
        $Inquiry->response = $request->input('response') ?: 'Not contacted Yet.';
        $Inquiry->credibility = $request->input('credibility', 50); // <-- Add this line

        // Handle Quotation PDF
        if ($request->hasFile('quotation')) {
            $file = $request->file('quotation');
            if ($file->getClientOriginalExtension() === 'pdf') {
                $filename = time().'_quotation_'.$file->getClientOriginalName();
                $file->move(public_path('quotations'), $filename);
                $Inquiry->quotation = $filename;
            }
        }

        // Handle Client Documents PDF
        if ($request->hasFile('client_documents')) {
            $clientFile = $request->file('client_documents');
            if ($clientFile->getClientOriginalExtension() === 'pdf') {
                $clientFilename = time().'_client_'.$clientFile->getClientOriginalName();
                $clientFile->move(public_path('documents'), $clientFilename);
                $Inquiry->document = $clientFilename; // Use 'document' here
            }
        }

        $Inquiry->save();

        return redirect('inquiries')->with('success', 'Inquiry updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $inquiry = Inquiry::findOrFail($id);

        // Delete associated files if they exist and are not the default 'nofile.pdf'
        if ($inquiry->quotation && $inquiry->quotation !== 'nofile.pdf') {
            $quotationPath = public_path('quotations/'.$inquiry->quotation);
            if (file_exists($quotationPath)) {
                @unlink($quotationPath);
            }
        }
        if ($inquiry->document && $inquiry->document !== 'nofile.pdf') {
            $documentPath = public_path('documents/'.$inquiry->document);
            if (file_exists($documentPath)) {
                @unlink($documentPath);
            }
        }

        $inquiry->delete();

        return redirect('inquiries')->with('success', 'Inquiry deleted successfully.');
    }

    public function inquiriesByStatus(Request $request)
    {
        $status = $request->input('status');
        $query = Inquiry::with('projectType');

        if ($status) {
            $query->where('status', $status);
        }

        $data = $query->orderBy('id', 'desc')->paginate(25)->withQueryString();

        return view('inquiry-by-status', [
            'data' => $data,
            'selectedStatus' => $status,
            'projectType' => null, // or pass as needed
        ]);
    }

    public function export()
    {
        $inquiries = Inquiry::with('projectType')->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="inquiries.csv"',
        ];

        $columns = [
            'ID', 'Name', 'Phone', 'Email', 'Project Type', 'Location', 'Detail', 'Status', 'Source', 'Date of Inquiry', 'Response', 'Client Documents', 'Quotation', 'Credibility',
        ];

        $callback = function () use ($inquiries, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($inquiries as $item) {
                fputcsv($file, [
                    // For the main export
                    $item->id,
                    $item->name,
                    "\t".preg_replace('/[^0-9]/', '', $item->phone), // <-- Prepend tab for phone
                    $item->email,
                    $item->projectType->title ?? '',
                    $item->location,
                    $item->description,
                    $item->status,
                    $item->source, // <-- Add this line
                    \Carbon\Carbon::parse($item->date)->format('d F, Y'),
                    $item->response,
                    $item->document,
                    $item->quotation,
                    $item->credibility,
                ]);
            }
            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    public function exportDateForm()
    {
        return view('export-date');
    }

    public function exportDate(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $start = $request->start_date;
        $end = $request->end_date;

        $inquiries = Inquiry::whereBetween('date', [$start, $end])->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="phone_numbers_'.$start.'_to_'.$end.'.csv"',
        ];

        $columns = ['Phone Number'];

        $callback = function () use ($inquiries, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($inquiries as $item) {
                fputcsv($file, [
                    "\t".preg_replace('/[^0-9]/', '', $item->phone), // <-- Prepend tab for phone
                ]);
            }
            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }
    
        public function exportProjectTypeForm()
    {
        $projectTypes = ProjectType::all();

        return view('export-project-type', compact('projectTypes'));
    }

    public function exportProjectType(Request $request)
    {
        $request->validate([
            'project_type' => 'required|integer|exists:project_types,id',
        ]);

        $projectType = ProjectType::find($request->project_type);

        $inquiries = Inquiry::with('projectType')
            ->where('project_type_id', $request->project_type)
            ->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="inquiries_'.($projectType->title ?? 'project').'.csv"',
        ];

        $columns = [
            'ID', 'Name', 'Phone', 'Email', 'Project Type', 'Location', 'Detail', 'Status', 'Source', 'Date of Inquiry', 'Response', 'Client Documents', 'Quotation', 'Credibility',
        ];

        $callback = function () use ($inquiries, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($inquiries as $item) {
                fputcsv($file, [
                    $item->id,
                    $item->name,
                    "\t".preg_replace('/[^0-9]/', '', $item->phone),
                    $item->email,
                    $item->projectType->title ?? '',
                    $item->location,
                    $item->description,
                    $item->status,
                    $item->source,
                    \Carbon\Carbon::parse($item->date)->format('d F, Y'),
                    $item->response,
                    $item->document,
                    $item->quotation,
                    $item->credibility,
                ]);
            }
            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    public function todayFollowups()
    {
        // Get today's date (Y-m-d)
        $today = now()->toDateString();

        // Get all followups for today, eager load inquiry (id, name, project_type_id)
        $followups = \App\Models\Followup::with(['inquiry.projectType:id,title'])
            ->whereDate('followup_date', $today)
            ->orderBy('followup_date', 'desc')
            ->get();

        return view('today-followup', compact('followups'));
    }
    
    public function mostImportant()
    {
        $data = Inquiry::with('projectType')
            ->where('credibility', '>=', 80)
            ->where('credibility', '<=', 100)
            ->whereNotIn('status', ['Completed', 'In Progress'])
            ->orderBy('credibility', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(20);

        return view('most-important', compact('data'));
    }
    public function exportStatusForm()
    {
        return view('export-status');
    }

    public function exportStatus(Request $request)
    {
        $request->validate([
            'status' => 'required|string',
        ]);

        $status = $request->status;

        $inquiries = Inquiry::with('projectType')
            ->where('status', $status)
            ->get();

        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\InquiriesByStatusExport($inquiries, $status),
            'Inquiries_'.$status.'.xlsx'
        );
    }
}
