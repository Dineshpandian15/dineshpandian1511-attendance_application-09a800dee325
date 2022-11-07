<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAttendanceRequest;
use App\Models\Attendance;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Mockery\Exception;
use Yajra\DataTables\DataTables;

class AttendanceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (Auth::user()->name == 'admin') {
            if (request()->ajax()) {
                $value = Attendance::with('user')->get();
                return datatables()->of($value)
                    ->addColumn('action', function ($value) {
                        return view('admin.action', compact('value'));
                    })
                    ->rawColumns(['action'])
                    ->toJson();
            }
            return view('attendance.index');
        } else {
            if (request()->ajax()) {
                $value = Attendance::with('user')->where('user_id', Auth::id())->get();
                return datatables()
                    ->of($value)
                    ->addColumn('action', function ($value) {
                        return view('admin.action', compact('value'));
                    })
                    ->rawColumns(['action'])
                    ->toJson();
            }
            return view('attendance.index');
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('attendance.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreAttendanceRequest $request)
    {
        $value = $request->all();
        $value['user_id'] = Auth::id();
        Attendance::create($value);
        return redirect()->route('attendance.index')->with('success', 'Attendance entry successfully added.');

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        try {
            $value = Attendance::findOrFail($id);
        } catch (ModelNotFoundException $exception) {
            return redirect('/attendance')->with('error', 'Attendance entry id not found');
        } catch (\Exception $exception) {
            Log::error('something went wrong ' . $exception->getMessage());
            return redirect('/attendance')->with('error', 'Something went wrong');
        }
        return view('attendance.edit', compact('value'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(StoreAttendanceRequest $request, $id)
    {
        $value = Attendance::find($id);
        $value->update($request->all());
        return redirect()->route('attendance.index')->with('success', 'Attendance entry successfully updated.');
    }

    /**
     * @param $id
     * @return \Illuminate\Http\RedirectResponse
     * Attendance approved status
     */
    public function approveStatus($id)
    {
        try {
            $value = Attendance::findOrFail($id);
            $value->status = 1;
            $value->save();
        } catch (ModelNotFoundException $exception) {
            return redirect('/attendance')->with('error', 'Attendance approve id not found');
        } catch (\Exception $exception) {
            Log::error('something went wrong ' . $exception->getMessage());
            return redirect('/attendance')->with('error', 'Something went wrong');
        }
        return redirect()->route('attendance.index')->with('success', 'Attendance entry successfully approved.');
    }

    /*
     * Attendance approve status for all
     */
    public function approveAll()
    {
        $entries = Attendance::with('user')->get();
        foreach ($entries as $entry) {
            $entry->status = 1;
            $entry->save();
        }
        return redirect()->route('attendance.index')->with('success', 'Attendance entries successfully approved.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            $value = Attendance::findOrFail($id);
            $value->delete();
        } catch (ModelNotFoundException $exception) {
            return redirect('/attendance')->with('error', 'Attendance delete id not found');
        } catch (\Exception $exception) {
            Log::error('something went wrong ' . $exception->getMessage());
            return redirect('/attendance')->with('error', 'Something went wrong');
        }
        return redirect()->route('attendance.index')->with('success', 'Attendance entry successfully deleted.');
    }
}
