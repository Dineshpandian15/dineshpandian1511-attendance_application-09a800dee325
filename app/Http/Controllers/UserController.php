<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\User;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (request()->ajax()) {
            $users = User::where('name', '!=', 'admin')->select('*');
            return Datatables::of($users)
                ->addIndexColumn()
                ->addColumn('action', 'admin.action')
                ->addColumn('action', function ($id) {
                    $showButton = '<div class="d-flex"><div class="p-1"><a href="' . route("users.show", $id->id) . '" class="btn btn-sm btn-secondary">Show</a></div>';
                    return $showButton;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('admin.index');
    }


    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $user = User::find($id);
        return view('admin.show', compact('user'));
    }


}
