<?php

namespace App\Http\Controllers;

use App\Models\Career;
use App\Models\JobApplication;
use Illuminate\Http\Request;

class CareerController extends Controller
{
    
    public function index()
    {
        $data = Career::all();

        return view('careers.index', compact('data'));

    }

    public function store(Request $request)
    {
        $request->validate([
            'designation' => 'required|string|max:255',
            'description' => 'nullable|string|max:5000',
            'status' => 'required|numeric|in:1,0'
        ]);

        if(!empty($request->id)){
            $career = Career::where('id', $request->id)->first();
        }else{
            $career = new Career();
        }

        $career->designation = $request->designation;
        $career->description = $request->description;
        $career->status = $request->status;

        if($career->save()){  
            if(!empty($request->id)){
                return response()->json(['status'=>true, 'message'=>'Job Updated!']);
            }else{
                return response()->json(['status'=>true, 'message'=>'Job Created!']);
            }
        }else{
            if(!empty($request->id)){
                return response()->json(['status'=>false, 'message'=>'Failed to Update!']);
            }else{
                return response()->json(['status'=>false, 'message'=>'Failed to Create!']);
            }
        }

    }

    public function edit(Request $request)
    {
        
        $career = Career::find($request->id);
        if($career){
            return response()->json(['status'=>true, 'message'=>'data fetched', 'data'=>$career]);
        }

        return response()->json(['status'=>false, 'message'=>'data not found']);


    }

    public function delete(Request $request)
    {
        $career = Career::find($request->id);
        if($career){
            $career->delete();
            return response()->json([
                'status' => true,
                'message' => 'Job Deleted'
            ]);
        }

        return response()->json([
            'status' => false,
            'message' => 'Job Not Deleted'
        ]);

    }

    public function career_front()
    {

        $data = Career::where('status', 1)->get();

        return view('website.career', compact('data'));   
    }

    public function applyJob(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|numeric|digits_between:10,15',
            'resume' => 'file',
            'job' => 'required|exists:careers,id',
            'notice_period' => 'required|string|max:255',
            'current_ctc' => 'required|string|max:255',
            'expected_ctc' => 'required|string|max:255',
            'message' => 'required|string',            
        ]);

        $job_application = new JobApplication();

        $resume = null;

        if ($request->hasFile('resume')) {
            $image = $request->file('resume');
            $imageName = time() . '-' . uniqid() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('uploads/resume');
            $image->move($destinationPath, $imageName);
            $resume = 'uploads/resume/' . $imageName;
        }

        $job_application->career_id = $request->job;
        $job_application->name = $request->name;
        $job_application->email = $request->email;
        $job_application->phone = $request->phone;
        $job_application->resume = $resume;
        $job_application->notice_period = $request->notice_period;
        $job_application->current_ctc = $request->current_ctc;
        $job_application->expected_ctc = $request->expected_ctc;
        $job_application->message = $request->message;

        if($job_application->save()){
            return response()->json([
                'status' => true,
                'message' => 'Successflly applied to this job',                
            ]);
        }else{
            return response()->json([
                'status' => false,
                'message' => 'Failed to apply on job',                
            ]);
        }

    }

    public function job_applications()
    {
        $data = JobApplication::with('job:id,designation')->get();

        return view('careers.applications', compact('data'));
    }

    public function delete_application(Request $request)
    {
        $application = JobApplication::find($request->id);
        if($application){
            $application->delete();
            return response()->json([
                'status' => true,
                'message' => 'Application Deleted'
            ]);
        }

        return response()->json([
            'status' => false,
            'message' => 'Application Not Deleted'
        ]);
    }

}
