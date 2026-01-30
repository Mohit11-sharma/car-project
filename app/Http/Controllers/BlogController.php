<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Blog;
use App\Models\Logo;
use App\Models\User;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $blogs = Blog::where('status', 'publish')
            ->latest()
            ->take(5)
            ->get();

        $users = User::where('role', 'user')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('admin.admindashboard', compact('blogs', 'users'));
    }

    public function userblogs(User $user)
    {
        $blogs = $user->blogs()
            ->select('id', 'title', 'status', 'created_at')
            ->latest()
            ->paginate(10);

        return view('adminblogaction.blogview', compact('blogs'));
    }

    public function adminblogs($id)
    {

        $blog = Blog::findOrFail($id);
        // dd($blog);

        return view('adminblogaction.oneblogview', compact('blog'));
    }

    public function bloglist()
    {
        $blogs = Blog::paginate(10);
        // $blogs = Blog::with('user')
        //     ->whereHas('user', function ($q) {
        //         $q->where('role', 'user');
        //     })
        //     ->paginate(10);
        //     dd($blogs);

        return view('adminblogaction.allblog', compact('blogs'));
    }

    public function allbloglist()
    {
        $banners = Banner::latest()->paginate(10);

        return view('newchanges.banner.bannerdashboard', compact('banners'));
    }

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
    public function view(Blog $blog)
    {
        return view('userblog.usercreateblog');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif',
        ]);
        $image = $request->file('image');
        $imageName = time().'_'.$image->getClientOriginalName();
        $image->move(public_path('assets/userblogimage'), $imageName);
        $imagePath = 'assets/userblogimage/'.$imageName;

        Blog::create([
            'title' => $request->title,
            'content' => $request->content,
            'image' => $imagePath,
            'status' => $request->has('draft') ? 'draft' : 'publish',
            'user_id' => auth()->id(),
        ]);
        $user = auth()->user();

        return redirect()->route('userblog.userdashboard')->with('success', 'Created Successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Blog $blog)
    {
        $blogs = Blog::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(5);

        return view('userblog.userdashboard', compact('blogs'));
    }

    public function fetch($id)
    {
        $blog = Blog::where('user_id', auth()->id())
            ->where('id', $id)
            ->firstOrFail();

        return view('userblog.userblogview', compact('blog'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $blog = Blog::where('user_id', auth()->id())
            ->where('id', $id)
            ->firstOrFail();

        return view('userblog.userupdateblog', compact('blog'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $blog = Blog::where('user_id', auth()->id())->findOrFail($id);
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'status' => 'required|in:publish,draft',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        if ($request->hasFile('image')) {
            $imageName = time().'_'.$request->image->getClientOriginalName();
            $request->image->move(public_path('assets/userblogimage'), $imageName);
            $blog->image = 'assets/userblogimage/'.$imageName;
        }

        $blog->title = $request->title;
        $blog->content = $request->content;
        $blog->status = $request->status;
        $blog->save();

        $user = auth()->user();

        return redirect()->route('userblog.userdashboard')->with('success', 'Updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $blog = Blog::where('user_id', auth()->id())->findOrFail($id);
        if ($blog->image && file_exists(public_path($blog->image))) {
            unlink(public_path($blog->image));
        }
        $blog->delete();

        $user = auth()->user();

        return redirect()->route('userblog.userdashboard')->with('success', 'Deleted successfully!');
    }

    public function oneblogdelete($id)
    {
        $blog = Blog::findOrFail($id);
        if ($blog->image && file_exists(public_path($blog->image))) {
            unlink(public_path($blog->image));
        }
        $blog->delete();

        $user = auth()->user();

        return redirect()->route('adminblogaction.allblog')->with('success', 'Deleted successfully!');
    }

    public function logo()
    {
        $logo = Logo::first();

        return view('newchanges.logo.updatelogo', compact('logo'));
    }

    public function updatelogo(Request $request)
    {
        $request->validate([
            'image' => 'nullable|mimes:png,jpg,jpeg,svg,webp',
        ]);
        $logo = Logo::find(1);
        if (! $logo) {
            return redirect()->route('logo')->with('error', 'Logo record not found!');
        }
        if ($request->hasFile('image')) {

            if ($logo->image && Logo::exists(public_path($logo->image))) {
                unlink(public_path($logo->image));
            }
            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('assets/updatelogo/'), $imageName);
            $logo->image = 'assets/updatelogo/'.$imageName;
        }
        $logo->save();

        return redirect()->route('userblog.userdashboard')->with('success', 'Logo Updated successfully!');
    }

    public function storebanner(Request $request)
    {
        $request->validate([
            'image' => 'nullable|mimes:png,jpg,jpeg,svg,webp|max:2048',
        ]);
        $image = $request->file('image');
        $imageName = time().'_'.$image->getClientOriginalName();
        $image->move(public_path('assets/carasoulimage'), $imageName);
        $imagePath = 'assets/carasoulimage/'.$imageName;

        $user = Banner::create([
            'image' => $imagePath,
        ]);

        // dd($request->all());
        return redirect()->route('bannermade')->with('success', 'Banner Created Successfully!');

    }

    public function updatebanner(Request $request, $id)
    {
        $request->validate([
            'image' => 'nullable|mimes:png,jpg,jpeg,svg,webp|max:2048',
        ]);

        $banner = Banner::findOrFail($id);

        if ($request->hasFile('image')) {
            if ($banner->image && file_exists(public_path($banner->image))) {
                unlink(public_path($banner->image));
            }
            $imageName = time().'_'.$request->image->getClientOriginalName();
            $request->image->move(public_path('assets/carasoulimage'), $imageName);
            $banner->image = 'assets/carasoulimage/'.$imageName;
        }
        $banner->save();

        return redirect()->route('bannermade')->with('success', 'Banner Updated Successfully!');
    }

    public function editbanner($id)
    {
        $banner = Banner::findOrFail($id);

        return view('newchanges.banner.editbanner', compact('banner'));
    }

    public function destroybanner(string $id)
    {
        $banner = Banner::findOrFail($id);
        if ($banner->image && file_exists(public_path($banner->image))) {
            unlink(public_path($banner->image));
        }
        $banner->delete();

        return redirect()->route('bannermade')->with('success', 'Banner Deleted successfully!');
    }
}
