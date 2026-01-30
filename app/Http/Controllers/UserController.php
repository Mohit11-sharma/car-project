<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

// use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Display a listing of the only logged in users.
     */
    public function index()
    {
        $user = Auth::user();
        if (! $user) {
            return redirect()->route('login')->with('error', 'Invalid Credentials');
        }

        return view('users.userprofile', compact('user'));

    }

    public function bloglisting()
    {
        $users = User::withCount('blogs')
            ->where('role', 'user')
            ->paginate(10);

        return view('admin.allusers', compact('users'));
    }

    /**
     * Display a listing for admin dashboard page.
     */
    // public function foradmindashboard()
    // {
    //     $users = User::where('role', 'user')
    //         ->orderBy('created_at', 'desc')
    //         ->take(5)
    //         ->get();
    //         // dd($users);

    //     return view('admin.admindashboard', compact('users'));
    // }

    /**
     * Display a listing for admin profile page.
     */
    // public function foradminprofile()
    // {
    //     $admin = Auth::user();

    //     return view('admin.adminprofile', compact('admin'));
    // }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|regex:/^[A-Za-z\s]+$/',
            'email' => 'required|email|unique:users',
            'contact' => 'required|numeric|digits:10',
            'password' => 'required|confirmed',
        ], [
            'email.unique' => 'This email is already registered',
        ]);
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'contact' => $request->contact,
            'password' => bcrypt($request->password),
            'image' => 'assets/defaultimages/3.jpg',
            'remember_token' => Str::random(60),
        ]);

        // dd($req->all());
        return redirect()->route('login')->with('success', 'Account created successfully!');
    }

    public function verify(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        if (! Auth::attempt($credentials)) {
            return back()->with('error', 'Invalid Credentials');
        }
        $request->session()->regenerate();

        return Auth::user()->role === 'admin'
        ? redirect()->route('admindashboard')
        : redirect()->route('userblog.userdashboard');
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        $user = Auth::user();

        return view('users.userprofileedit', compact('user'));
    }

    /**
     * Show the form for changing password.
     */
    public function userchangepassword(User $user)
    {
        $user = Auth::user();

        return view('users.userchangepassword', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $oldname = $user->name;

        $request->validate([
            'name' => 'required',
            'contact' => 'required|numeric|digits:10',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif',
        ]);

        $user->name = $request->name;
        $user->contact = $request->contact;

        if ($request->hasFile('image')) {

            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('assets/usersignupimage/'), $imageName);

            $user->image = 'assets/usersignupimage/'.$imageName;
        }

        $user->save();

        return redirect()->route('userprofile')->with('success', 'Profile Updated successfully!');
    }

    public function passwordupdate(Request $request)
    {
        $user = Auth::user();

        // $oldname = $user->name;

        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|confirmed',
        ]);

        if (! \Hash::check($request->current_password, $user->password)) {
            return redirect()->back()->withErrors([
                'current_password' => 'Password do not match']);
        }

        $user->password = bcrypt($request->new_password);
        $user->save();

        return redirect()->route('userprofile')->with('success', 'Password Updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('admin.allusers')->with('success', 'user deleted successfully');

    }

    public function logout()
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();
        // dd(Auth::check());

        return redirect()->route('login');
    }
}
