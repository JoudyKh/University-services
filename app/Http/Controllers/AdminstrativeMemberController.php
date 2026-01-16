<?php

namespace App\Http\Controllers;

use App\Models\AdminstrativeMember;
use App\Http\Requests\AdminstrativeMember\UpdateAdministrativeMemberRequest;
use App\Http\Requests\AdminstrativeMember\CreateAdministrativeMemberRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Constants\Constants;
use App\Models\User;
use App\Models\Role;
use App\Models\Employee;

class AdminstrativeMemberController extends Controller
{
    public function index()
    {
        $adminstrativeMembers = AdminstrativeMember::paginate();
        return view('adminstrativeMembers.index', compact('adminstrativeMembers'));
    }
    public function create()
    {
        return view('adminstrativeMembers.create');
    }
    public function store(CreateAdministrativeMemberRequest $request)
    {
        $user = User::create([
            'username' => $request->name,
            'name' => $request->name,
            'password' => Hash::make($request->password),
            'role_id' => Role::where('name', Constants::ADMINSTRATIVE_ROLE)->first()->id
        ]);
        $data = $request->validated();
        $data['user_id'] = $user->id;
        $employee = Employee::create($data);
        $data['employee_id'] = $employee->id;
        AdminstrativeMember::create($data);
        return redirect()->route('adminstrative-members.index');
    }
    public function edit(string $id)
    {
        $user = User::where('id', $id)->first();
        return view('adminstrativeMembers.edit', compact('user'));
    }
    public function update(UpdateAdministrativeMemberRequest $request,string $id)
    {
        $user = User::where('id', $id)->first();
        $user->update([
            'username' => $request->name,
            'name' => $request->name,
        ]);

        if ($request->password) {
            $request->validate([
                'password' => 'regex:/[a-z]/|regex:/[A-Z]/|regex:/[0-9]/|min:8',
            ]);
            $user->password = Hash::make($request->password);
            $user->save();
        }

        $data = $request->validated();
        $employee = Employee::where('user_id', $id)->first();
        $employee->update($data);

        AdminstrativeMember::where('employee_id', $employee->id)->first()->update($data);
    }

    public function show(){
        return redirect()->route('adminstrative-members.index');
    }
}
