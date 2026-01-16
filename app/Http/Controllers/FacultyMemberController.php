<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\FacultyMember;
use App\Models\User;
use App\Models\Role;
use App\Models\Employee;
use App\Constants\Constants;
use App\Http\Requests\FacultyMember\CreateFacultyMemberRequest;
use App\Http\Requests\FacultyMember\UpdateFacultyMemberRequest;

class FacultyMemberController extends Controller
{
    public function index()
    {
        $facultyMembers = FacultyMember::paginate();
        return view('facultyMembers.index', compact('facultyMembers'));
    }
    public function create()
    {
        return view('facultyMembers.create');
    }
    public function store(CreateFacultyMemberRequest $request)
    {
        $data = $request->validated();
        $user = User::create([
            'username' => $data['name'],
            'name' => $data['name'],
            'password' => Hash::make($data['password']),
            'role_id' => Role::where('name', Constants::FACULTYMEMBER_ROLE)->first()->id
        ]);
        
        $data['user_id'] = $user->id;
        $employee = Employee::create($data);
        FacultyMember::create(['employee_id' => $employee->id]);
        return redirect()->route('faculty-members.index');
    }
    public function edit(string $id)
    {
        $user = User::where('id', $id)->first();
        return view('facultyMembers.edit', compact('user'));
    }
    public function update(UpdateFacultyMemberRequest $request,string $id)
    {
        $data = $request->validated();
        $user = User::where('id', $id)->first();
        $user->update([
            'username' => $data['name'],
            'name' => $data['name'],
        ]);

        if ($request->password) {
            $request->validate([
                'password' => 'regex:/[a-z]/|regex:/[A-Z]/|regex:/[0-9]/|min:8',
            ]);
            $user->password = Hash::make($request->password);
            $user->save();
        }

       
        Employee::where('user_id', $id)->first()->update($data);   
    }
    
    public function show(){
        return redirect()->route('faculty-members.index');
    }
}
