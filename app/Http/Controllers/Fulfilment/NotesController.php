<?php

namespace App\Http\Controllers\Fulfilment;

use App\Models\Notes;
use App\Services\Traits\Logger;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;
use App\Models\Cases;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Database\Eloquent\Builder;

class NotesController extends Controller
{
    use Logger;
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create($id)
    {
        $userName = Auth::user();
        $cases = Cases::with('notes')->where('id', $id)->first();

        return Inertia::render('Fulfilment/Notes/Create', [
            'cases' => $cases,
            'userName' => $userName
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'comment' => ['required'],
        ]);

        $cases = Cases::find($request->get('case_id'));

        $cases->notes()->create([
            'company_id' => Auth::user() ? Auth::user()->company_id : '',
            'user_id' => Auth::user()->id,
            'comment' => $request->comment,
        ]);

        $lastRecorde = Notes::orderBy('id', 'DESC')->first();
        $message = 'Store';
        $this->logable($lastRecorde, $message);

        return Redirect::route('case.show', $lastRecorde->notesable_id)->with('success', 'Notes created successfully');
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        $userName = Auth::user();
        $notes = Notes::where('id', $id)->first();
        $caseId = Cases::where('id', $notes->notesable_id)->first();
        $message = 'Delete';
        $this->logable($notes, $message);
        return Inertia::render('Fulfilment/Notes/Create', [
            'notes' => $notes,
            'userName' => $userName,
            'caseId' => $caseId
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        $notes = Notes::find($request->get('id'));
        $notes->company_id = $request->company_id;
        $notes->user_id = Auth::user()->id;
        $notes->comment = $request->comment;
        $notes->comment = $request->comment;
        $notes->save();
        $message = 'Update';
        $this->logable($notes, $message);
        $lastRecorde = Notes::orderBy('updated_at', 'desc')->first();
        $slice = Str::afterLast($lastRecorde->notesable_type, '\\');
        $converted = Str::snake($slice);

        return Redirect::route($converted . '.show', $lastRecorde->notesable_id)->with('success', 'Notes created successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $notes = Notes::findOrFail($id);
        $notes->delete();
        $message = 'Delete';
        $this->logable($notes, $message);
        return Redirect::back();
    }

    public function logable($module, $message)
    {
        $request = [
            'company_id'=> Auth::user()->company_id,
            'user_id'=> Auth::user()->id,
            'module' => $module,
            'activity' => $message,
            'description' => Auth::user()->name.' '. $message. ' ' .'this notes',
        ];

        $this->log($request);
    }

}
