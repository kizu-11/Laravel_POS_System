<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class StaffController extends Controller
{
    public function index()
    {
        $staff = User::withCount('sales')->orderBy('full_name')->paginate(12);

        return view('staff.index', compact('staff'));
    }

    public function create()
    {
        return view('staff.form', ['user' => new User()]);
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request);
        $data['password'] = Hash::make($data['password']);

        if ($request->hasFile('avatar')) {
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        User::create($data);

        return redirect()->route('staff.index')->with('success', 'Staff account added.');
    }

    public function edit(User $user)
    {
        return view('staff.form', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $this->validatedData($request, $user);
        $oldAvatar = $user->avatar;

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        } else {
            $data['password'] = Hash::make($data['password']);
        }

        if ($request->hasFile('avatar')) {
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user->update($data);

        if ($request->hasFile('avatar') && $oldAvatar) {
            Storage::disk('public')->delete($oldAvatar);
        }

        return redirect()->route('staff.index')->with('success', 'Staff account updated.');
    }

    public function destroy(User $user)
    {
        if ($user->is(auth()->user())) {
            return back()->withErrors(['staff' => 'You cannot delete the account currently signed in.']);
        }

        if (User::count() <= 1) {
            return back()->withErrors(['staff' => 'At least one staff account must remain.']);
        }

        if ($user->sales()->exists()) {
            return back()->withErrors(['staff' => 'This staff member has recorded sales and cannot be deleted.']);
        }

        $avatar = $user->avatar;
        $user->delete();

        if ($avatar) {
            Storage::disk('public')->delete($avatar);
        }

        return redirect()->route('staff.index')->with('success', 'Staff account deleted.');
    }

    private function validatedData(Request $request, ?User $user = null): array
    {
        $usernameRules = ['required', 'string', 'max:50'];
        $usernameRules[] = $user
            ? Rule::unique('users', 'username')->ignore($user->id)
            : Rule::unique('users', 'username');

        return $request->validate([
            'username' => $usernameRules,
            'full_name' => ['required', 'string', 'max:100'],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:8', 'max:255'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }
}
