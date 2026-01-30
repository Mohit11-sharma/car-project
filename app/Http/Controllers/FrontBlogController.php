<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Blog;
use App\Models\Logo;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class FrontBlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $mostViewedBlogs = Blog::orderByDesc('views_count')->take(4)->get();
        $blogs = Blog::latest()->paginate(4);
        $logo = Logo::first();
        $banner = Banner::latest()->take(4)->get();

        return view('frontend.index', compact('blogs', 'mostViewedBlogs', 'logo', 'banner'));
    }

    // public function headerlogo()
    // {
    //     $logo = Logo::first();

    //     return view('includes.userheader', compact('logo'));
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
    // public function storebanner(Request $request)
    // {
    //     $request->validate([
    //         'image' => 'nullable|mimes:png,jpg,jpeg,svg,webp|max:2048',
    //     ]);
    //     $image = $request->file('image');
    //     $imageName = time().'_'.$image->getClientOriginalName();
    //     $image->move(public_path('assets/carasoulimage'), $imageName);
    //     $imagePath = 'assets/carasoulimage/'.$imageName;

    //     $user = Banner::create([
    //         'image' => $imagePath,
    //     ]);

    //     // dd($request->all());
    //     return redirect()->route('bannermade')->with('success', 'Banner Created Successfully!');

    // }

    // public function allbloglist()
    // {
    //     $banners = Banner::latest()->paginate(10);

    //     // dd($blogs);

    //     return view('newchanges.banner.bannerdashboard', compact('banners'));
    // }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {

        $blog = Blog::findOrFail($id);

        $blog->increment('views_count');

        $qrCode = QrCode::size(300)->generate(
            route('blogs.show', $blog->id)
        );

        return view('frontend.viewblog', compact('blog', 'qrCode'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    // public function edit($id)
    // {
    //     $banner = Banner::findOrFail($id);

    //     return view('newchanges.banner.editbanner', compact('banner'));
    // }

    // public function logo()
    // {
    //     $logo = Logo::first();

    //     return view('newchanges.logo.updatelogo', compact('logo'));
    // }

    // public function homelogo()
    // {
    //     $logo = Logo::first();

    //     return view('frontend.index', compact('logo'));
    // }

    /**
     * Update the specified resource in storage.
     */
    // public function updatelogo(Request $request)
    // {
    //     $request->validate([
    //         'image' => 'nullable|mimes:png,jpg,jpeg,svg,webp|max:2048',
    //     ]);
    //     $logo = Logo::find(1);
    //     if (! $logo) {
    //         return redirect()->route('logo')->with('error', 'Logo record not found!');
    //     }
    //     if ($request->hasFile('image')) {

    //         if ($logo->image && Logo::exists(public_path($logo->image))) {
    //             unlink(public_path($logo->image));
    //         }
    //         $imageName = time().'.'.$request->image->extension();
    //         $request->image->move(public_path('assets/updatelogo/'), $imageName);
    //         $logo->image = 'assets/updatelogo/'.$imageName;
    //     }
    //     $logo->save();

    //     return redirect()->route('userblog.userdashboard')->with('success', 'Logo Updated successfully!');
    // }

    // public function updatebanner(Request $request, $id)
    // {
    //     $request->validate([
    //         'image' => 'nullable|mimes:png,jpg,jpeg,svg,webp|max:2048',
    //     ]);

    //     $banner = Banner::findOrFail($id);

    //     if ($request->hasFile('image')) {
    //         if ($banner->image && file_exists(public_path($banner->image))) {
    //             unlink(public_path($banner->image));
    //         }
    //         $imageName = time().'_'.$request->image->getClientOriginalName();
    //         $request->image->move(public_path('assets/carasoulimage'), $imageName);
    //         $banner->image = 'assets/carasoulimage/'.$imageName;
    //     }
    //     $banner->save();

    //     return redirect()->route('bannermade')->with('success', 'Banner Updated Successfully!');
    // }

    /**
     * Remove the specified resource from storage.
     */
    // public function destroy(string $id)
    // {
    //     $banner = Banner::findOrFail($id);
    //     if ($banner->image && file_exists(public_path($banner->image))) {
    //         unlink(public_path($banner->image));
    //     }
    //     $banner->delete();

    //     return redirect()->route('bannermade')->with('success', 'Banner Deleted successfully!');
    // }
}
