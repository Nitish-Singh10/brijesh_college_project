<?php

namespace App\Http\Controllers;

use App\Models\Resume;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        if (!auth()->check()) {
            return redirect('/');
        }

        // Fetch resumes for logged-in user
        $resumes = Resume::where('user_id', auth()->id())->get();

        return view('dashboard', compact('resumes'));
    }

    public function resume()
    {
        if (!auth()->check()) {
            return redirect('/');
        }

        return view('createresume');
    }

    public function submitresume(Request $request)
    {
        if (!auth()->check()) {
            return redirect('/');
        }

        // Create resume linked with the logged-in user
        $resume = Resume::create([
            'user_id' => auth()->id(),
            'fname' => $request->fname,
            'lname' => $request->lname,
            'phoneno' => $request->phoneno,
            'address' => $request->address,
            'email' => $request->email,
            'about' => $request->about,
            'school_name' => $request->school_name,
            'school_board' => $request->school_board,
            'school_year' => $request->school_year,
            'school_marks' => $request->school_marks,
            'college_name' => $request->college_name,
            'college_board' => $request->college_board,
            'college_stream' => $request->college_stream,
            'college_year' => $request->college_year,
            'college_marks' => $request->college_marks,
            'grad_university' => $request->grad_university,
            'grad_degree' => $request->grad_degree,
            'grad_stream' => $request->grad_stream,
            'grad_year' => $request->grad_year,
            'grad_marks' => $request->grad_marks,
            'company' => $request->company,
            'role' => $request->role,
            'duration' => $request->duration,
            'description' => $request->description,
            'skills' => $request->skills,
            'certificate_name' => $request->certificate_name,
            'certificate_org' => $request->certificate_org,
            'certificate_year' => $request->certificate_year,
            'certificate_url' => $request->certificate_url,
        ]);

        return redirect('/dashboard')->with('success', 'Resume submitted successfully!');
    }

    public function print($id)
    {
        $resume = Resume::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $pdf = Pdf::loadView('print', compact('resume'));

        return $pdf->download('resume.pdf');
    }
}
