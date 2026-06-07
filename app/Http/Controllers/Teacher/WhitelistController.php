<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\StudentWhitelist;
use App\Models\School;
use App\Models\User;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Auth;

class WhitelistController extends Controller
{
    /**
     * Display the whitelist management page
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        // Only teachers can access
        if ($user->role !== 'teacher') {
            abort(403);
        }

        // Check if teacher has a school assigned
        if (!$user->school_id) {
            return view('teacher.whitelist.index', [
                'whitelist' => collect(),
                'stats' => ['total' => 0, 'active' => 0, 'inactive' => 0],
                'no_school' => true,
            ]);
        }

        // Get the school ID
        $schoolId = $user->school_id;

        // Get whitelist entries for the school with search
        $query = StudentWhitelist::where('school_id', $schoolId)
            ->with(['school', 'addedBy']);

        // Search by LRN or name
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('lrn', 'like', "%{$search}%")
                  ->orWhere('full_name', 'like', "%{$search}%")
                  ->orWhere('section', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->has('status') && $request->status !== '') {
            $isActive = $request->status === 'active';
            $query->where('is_active', $isActive);
        }

        $whitelist = $query->orderBy('created_at', 'desc')->paginate(20);
        $stats = [
            'total' => StudentWhitelist::where('school_id', $schoolId)->count(),
            'active' => StudentWhitelist::where('school_id', $schoolId)->where('is_active', true)->count(),
            'inactive' => StudentWhitelist::where('school_id', $schoolId)->where('is_active', false)->count(),
        ];

        return view('teacher.whitelist.index', compact('whitelist', 'stats'));
    }

    /**
     * Show CSV upload form
     */
    public function uploadForm()
    {
        if (Auth::user()->role !== 'teacher') {
            abort(403);
        }

        return view('teacher.whitelist.upload');
    }

    /**
     * Handle CSV/Excel file upload
     */
    public function upload(Request $request)
    {
        $user = Auth::user();
        
        if ($user->role !== 'teacher') {
            abort(403);
        }

        // Check if teacher has a school assigned
        if (!$user->school_id) {
            return back()->with('error', 'Your account must be assigned to a school before you can upload student whitelists. Please contact your administrator.');
        }

        $request->validate([
            'file' => 'required|file|mimes:csv,xlsx,xls|max:5120', // 5MB max
        ]);

        try {
            $file = $request->file('file');
            $data = Excel::toArray([], $file);
            
            if (empty($data) || empty($data[0])) {
                return back()->with('error', 'File is empty or invalid format.');
            }

            $rows = $data[0];
            $headers = array_shift($rows); // First row is headers

            // Find column indices
            $lrnIndex = null;
            $nameIndex = null;
            $sectionIndex = null;
            $gradeIndex = null;
            $strandIndex = null;

            foreach ($headers as $index => $header) {
                $header = strtolower(trim($header));
                // More flexible header matching
                if (strpos($header, 'lrn') !== false) $lrnIndex = $index;
                if (strpos($header, 'name') !== false) $nameIndex = $index;
                if (strpos($header, 'section') !== false || strpos($header, 'class') !== false) $sectionIndex = $index;
                if (strpos($header, 'grade') !== false) $gradeIndex = $index;
                if (strpos($header, 'strand') !== false || strpos($header, 'track') !== false) $strandIndex = $index;
            }

            // Validate required columns
            if ($lrnIndex === null || $nameIndex === null || $sectionIndex === null) {
                $detectedHeaders = [];
                foreach ($headers as $index => $header) {
                    $detectedHeaders[] = "\"{$header}\" (Column " . ($index + 1) . ")";
                }
                $headersList = implode(', ', $detectedHeaders);
                return back()->with('error', 'File must contain LRN, Name, and Section columns. Detected headers: ' . $headersList);
            }

            $imported = 0;
            $skipped = 0;
            $errors = [];

            foreach ($rows as $rowIndex => $row) {
                try {
                    $lrn = isset($row[$lrnIndex]) ? trim($row[$lrnIndex]) : null;
                    $name = isset($row[$nameIndex]) ? trim($row[$nameIndex]) : null;
                    $section = isset($row[$sectionIndex]) ? trim($row[$sectionIndex]) : null;
                    $grade = isset($row[$gradeIndex]) ? trim($row[$gradeIndex]) : null;
                    $strand = isset($row[$strandIndex]) ? trim($row[$strandIndex]) : null;

                    // Validate LRN format
                    if (!$lrn || !StudentWhitelist::validateLRN($lrn)) {
                        $skipped++;
                        $errors[] = "Row " . ($rowIndex + 2) . ": Invalid LRN format (must be 12 digits). LRN: {$lrn}";
                        continue;
                    }

                    // Check if LRN already exists
                    $exists = StudentWhitelist::where('lrn', $lrn)
                        ->where('school_id', $user->school_id)
                        ->exists();

                    if ($exists) {
                        $skipped++;
                        $errors[] = "Row " . ($rowIndex + 2) . ": LRN already exists. LRN: {$lrn}";
                        continue;
                    }

                    // Create whitelist entry
                    StudentWhitelist::create([
                        'lrn' => $lrn,
                        'full_name' => $name,
                        'section' => $section,
                        'grade_level' => $grade,
                        'strand' => $strand,
                        'school_id' => $user->school_id,
                        'added_by' => $user->id,
                        'is_active' => true,
                    ]);

                    $imported++;
                } catch (\Exception $e) {
                    $skipped++;
                    $errors[] = "Row " . ($rowIndex + 2) . ": " . $e->getMessage();
                }
            }

            $message = "Import completed: {$imported} students imported";
            if ($skipped > 0) {
                $message .= ", {$skipped} rows skipped.";
            }

            return redirect()
                ->route('teacher.whitelist.index')
                ->with('success', $message)
                ->with('errors', $errors);
        } catch (\Exception $e) {
            return back()->with('error', 'Error processing file: ' . $e->getMessage());
        }
    }

    /**
     * Show form to manually add a single student
     */
    public function createForm()
    {
        if (Auth::user()->role !== 'teacher') {
            abort(403);
        }

        return view('teacher.whitelist.create');
    }

    /**
     * Store a manually added student
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        
        if ($user->role !== 'teacher') {
            abort(403);
        }

        // Check if teacher has a school assigned
        if (!$user->school_id) {
            return back()->with('error', 'Your account must be assigned to a school before you can add students to the whitelist. Please contact your administrator.');
        }

        $validated = $request->validate([
            'lrn' => 'required|digits:12|unique:student_whitelist,lrn,NULL,id,school_id,' . $user->school_id,
            'full_name' => 'required|string|max:100',
            'section' => 'required|string|max:20',
            'grade_level' => 'nullable|string|max:10',
            'strand' => 'nullable|string|max:20',
        ], [
            'lrn.digits' => 'LRN must be exactly 12 digits',
            'lrn.unique' => 'This LRN is already in the whitelist',
        ]);

        StudentWhitelist::create([
            'lrn' => $validated['lrn'],
            'full_name' => $validated['full_name'],
            'section' => $validated['section'],
            'grade_level' => $validated['grade_level'],
            'strand' => $validated['strand'],
            'school_id' => $user->school_id,
            'added_by' => $user->id,
            'is_active' => true,
        ]);

        return redirect()
            ->route('teacher.whitelist.index')
            ->with('success', 'Student added to whitelist successfully!');
    }

    /**
     * Delete a whitelist entry
     */
    public function destroy(StudentWhitelist $whitelist)
    {
        $user = Auth::user();
        
        // Check authorization
        if ($user->role !== 'teacher' || $whitelist->school_id !== $user->school_id) {
            abort(403);
        }

        $lrn = $whitelist->lrn;
        $studentName = $whitelist->full_name;
        
        // Delete from whitelist
        $whitelist->delete();

        // Also deactivate the student account (set to view-only mode)
        $student = User::find($whitelist->student_id);
        if ($student) {
            $student->is_active = false;
            $student->save();
        }

        return back()->with('success', "Student ({$studentName}) removed from whitelist and account deactivated.");
    }

    /**
     * API endpoint: Check if LRN exists in whitelist
     */
    public function checkLRN(Request $request)
    {
        $lrn = $request->input('lrn');

        if (!StudentWhitelist::validateLRN($lrn)) {
            return response()->json(['valid' => false, 'message' => 'Invalid LRN format']);
        }

        // Check if already registered
        $user = \App\Models\User::where('lrn', $lrn)->first();
        if ($user) {
            return response()->json([
                'valid' => false,
                'message' => 'Account already exists. Please login instead.',
                'exists' => true
            ]);
        }

        // Get school from auth user (for student registration)
        $schoolId = Auth::check() ? Auth::user()->school_id : null;

        $whitelist = StudentWhitelist::isWhitelisted($lrn, $schoolId);

        if ($whitelist) {
            return response()->json([
                'valid' => true,
                'message' => "Welcome, {$whitelist->full_name}!",
                'student' => [
                    'name' => $whitelist->full_name,
                    'section' => $whitelist->section,
                    'lrn' => $whitelist->lrn,
                    'grade_level' => $whitelist->grade_level,
                    'strand' => $whitelist->strand,
                    'school_id' => $whitelist->school_id,
                ]
            ]);
        }

        return response()->json([
            'valid' => false,
            'message' => 'LRN not found in whitelist. Please contact your teacher.',
        ]);
    }

    /**
     * Download template for whitelist import
     */
    public function downloadTemplate()
    {
        $user = Auth::user();
        
        // Only teachers can download
        if ($user->role !== 'teacher') {
            abort(403);
        }

        // Return a CSV file with proper formatting
        $filename = "whitelist_template_" . date('Y-m-d') . ".csv";
        
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () {
            $handle = fopen('php://output', 'w');
            
            // Write BOM for Excel UTF-8 support
            fwrite($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));
            
            // Write headers
            fputcsv($handle, ['LRN', 'Name', 'Section', 'Grade Level', 'Strand'], ',');
            
            // Write sample rows
            fputcsv($handle, ['123456789012', 'John Doe', '11-A', 'Grade 11', 'STEM'], ',');
            fputcsv($handle, ['123456789013', 'Jane Smith', '12-B', 'Grade 12', 'ABM'], ',');
            fputcsv($handle, ['123456789014', 'Mark Johnson', '10-C', 'Grade 10', 'STEM'], ',');
            fputcsv($handle, ['123456789015', 'Sarah Williams', '11-D', 'Grade 11', 'HUMSS'], ',');
            
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}
