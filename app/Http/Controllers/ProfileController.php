<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\AppUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
  
    public function index()
    {
        $profiles = Profile::with('user')->get();
        return view('profiles.index', compact('profiles'));
    }

    public function create()
    {
        $users = AppUser::doesntHave('profile')->get();
        return view('profiles.create', compact('users'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:app_users,id|unique:profiles,user_id',
            'date_of_birth' => 'nullable|date',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'city' => 'nullable|string|max:100',
            'neighborhood' => 'nullable|string|max:100',
            'street' => 'nullable|string|max:100'
        ]);

        $data = $request->all();
        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('avatars', 'public');
            $data['avatar'] = $path;
        }

        Profile::create($data);

        return redirect()->route('profiles.index')->with('success', 'تم إنشاء الملف الشخصي بنجاح');
    }

    public function show(Profile $profile)
    {
        $profile->load('user.properties', 'user.contracts');
        return view('profiles.show', compact('profile'));
    }

    public function edit(Profile $profile)
    {
        if (auth()->id() !== $profile->user_id && auth()->user()->role !== 'admin') {
            abort(403, 'غير مصرح لك بهذا الإجراء');
        }

        return view('profiles.edit', compact('profile'));
    }

    public function update(Request $request, Profile $profile)
    {
        if (auth()->id() !== $profile->user_id && auth()->user()->role !== 'admin') {
            abort(403, 'غير مصرح لك بهذا الإجراء');
        }

        $request->validate([
            'date_of_birth' => 'nullable|date',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'city' => 'nullable|string|max:100',
            'neighborhood' => 'nullable|string|max:100',
            'street' => 'nullable|string|max:100'
        ]);

        $data = $request->all();

        if ($request->hasFile('avatar')) {
            if ($profile->avatar) {
                Storage::disk('public')->delete($profile->avatar);
            }
            
            $path = $request->file('avatar')->store('avatars', 'public');
            $data['avatar'] = $path;
        }

        $profile->update($data);

        return redirect()->route('profiles.show', $profile)->with('success', 'تم تحديث الملف الشخصي بنجاح');
    }

    public function destroy(Profile $profile)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'غير مصرح لك بهذا الإجراء');
        }
        if ($profile->avatar) {
            Storage::disk('public')->delete($profile->avatar);
        }

        $profile->delete();

        return redirect()->route('profiles.index')->with('success', 'تم حذف الملف الشخصي بنجاح');
    }

    public function myProfile()
    {
        $user = auth()->user();
        $profile = $user->profile;
        
        if (!$profile) {
            $profile = Profile::create(['user_id' => $user->id]);
        }

        return view('profiles.my-profile', compact('profile'));
    }

    public function updateMyProfile(Request $request)
    {
        $user = auth()->user();
        $profile = $user->profile;

        $request->validate([
            'date_of_birth' => 'nullable|date',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'city' => 'nullable|string|max:100',
            'neighborhood' => 'nullable|string|max:100',
            'street' => 'nullable|string|max:100'
        ]);

        $data = $request->all();
        if ($request->hasFile('avatar')) {
            if ($profile->avatar) {
                Storage::disk('public')->delete($profile->avatar);
            }
            
            $path = $request->file('avatar')->store('avatars', 'public');
            $data['avatar'] = $path;
        }

        $profile->update($data);

        return redirect()->route('profiles.my-profile')->with('success', 'تم تحديث الملف الشخصي بنجاح');
    }
}