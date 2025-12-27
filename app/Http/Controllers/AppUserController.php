<?php

namespace App\Http\Controllers;

use App\Models\AppUser;
use App\Models\Profile;
use Illuminate\Http\Request;

class AppUserController extends Controller
{
    
    public function index()
    {
      
        $users = AppUser::with('profile')
            ->where('id', '!=', auth()->id()) 
            ->get();

        return view('app_users.index', compact('users'));
    }
    
    public function create()
    {
        return view('app_users.create');
    }

   public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:app_users,email',
        'password' => 'required|string|min:8|confirmed',
        'phone' => 'required|string',
        'role' => 'required|in:admin,owner,tenant'
    ]);

    $authUser = auth()->user();

    if ($request->role === 'admin') {
        if (!$authUser->canManageAdmins()) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'ليس لديك صلاحية إنشاء مدير جديد');
        }
    }
    
  
    $userData = [
        'name' => $request->name,
        'email' => $request->email,
        'password' => bcrypt($request->password),
        'phone' => $request->phone,
        'role' => $request->role
    ];
    
    if ($authUser) {

        $userData['created_by_admin_id'] = $authUser->id;
        if ($request->role === 'admin') {
            $userData['is_trusted'] = $authUser->isSuperAdmin() 
                ? ($request->is_trusted ?? false) 
                : false;
        }

        $userData['is_active'] = true;
    }
    
    $user = AppUser::create($userData);

    Profile::create([
        'user_id' => $user->id
    ]);

    return redirect()->route('users.index')->with('success', 'تم إنشاء المستخدم بنجاح');
}

       public function show(AppUser $user) 
    {
        $user->load('profile', 'properties', 'contracts', 'maintenanceRequests');
        return view('app_users.show', compact('user'));
    }

   public function edit(AppUser $user) 
    {
        if (auth()->id() !== $user->id && auth()->user()->role !== 'admin') {
            abort(403, 'غير مصرح لك بهذا الإجراء');
        }
        
        return view('app_users.edit', compact('user'));
    }

public function update(Request $request, AppUser $user)
{
    if (auth()->id() !== $user->id && auth()->user()->role !== 'admin') {
        abort(403, 'غير مصرح لك بهذا الإجراء');
    }

    $authUser = auth()->user();
    
    if ($user->role === 'admin') {

        if (!$authUser->canEditUser($user)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'لا يمكنك تعديل أي بيانات لمدير آخر. المدراء متساوون.');
        }

        if ($request->has('is_trusted') && !$authUser->canEditAdminRole($user)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'لا يمكنك تغيير نوع مدير آخر.');
        }

        if ($request->role !== 'admin' && !$authUser->canEditAdminRole($user)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'لا يمكنك تغيير دور مدير آخر.');
        }
    }

    $request->validate([
        'name' => 'required|string|max:255',
        'phone' => 'required|string',
        'role' => 'sometimes|in:admin,owner,tenant'
    ]);

    $data = $request->only(['name', 'phone']);
    
    if (auth()->user()->role === 'admin' && $request->has('role')) {
        $data['role'] = $request->role;
    }

    if ($request->has('is_trusted') && $authUser->canEditAdminRole($user)) {
        $data['is_trusted'] = $request->is_trusted == '1';
    }

    $user->update($data);

    return redirect()->route('users.show', $user)->with('success', 'تم تحديث المستخدم بنجاح');
}

  public function destroy(AppUser $user)
{

    if (auth()->user()->role !== 'admin') {
        abort(403, 'غير مصرح لك بهذا الإجراء');
    }
    
    $authUser = auth()->user();

    if (!$authUser->canDeleteUser($user)) {
        return redirect()->route('users.index')
            ->with('error', 'ليس لديك صلاحية حذف هذا المستخدم');
    }

    if ($user->properties()->exists() || $user->contracts()->exists()) {
        return redirect()->route('users.index')->with('error', 'لا يمكن حذف المستخدم لأنه مرتبط بعقارات أو عقود');
    }
    
    $user->delete();

    return redirect()->route('users.index')->with('success', 'تم حذف المستخدم بنجاح');
}

    public function profile()
    {
        $user = auth()->user();
        $user->load('profile');
        return view('app_users.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string',
            'date_of_birth' => 'nullable|date',
            'city' => 'nullable|string',
            'neighborhood' => 'nullable|string',
            'street' => 'nullable|string'
        ]);

        $user->update($request->only(['name', 'phone']));
        

        $user->profile()->updateOrCreate(
            ['user_id' => $user->id],
            $request->only(['date_of_birth', 'city', 'neighborhood', 'street'])
        );

        return back()->with('success', 'تم تحديث الملف الشخصي بنجاح');
    }
}

