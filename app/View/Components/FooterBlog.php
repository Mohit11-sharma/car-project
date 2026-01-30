<?php

namespace App\View\Components;

use App\Models\Blog;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class FooterBlog extends Component
{
    /**
     * Create a new component instance.
     */
    public $blogs;
    public function __construct(Blog $blog)
    {
        $this->blogs = Blog::where('user_id', $blog->user_id)
            ->where('id', '!=', $blog->id)
            ->latest()->take(3)->get();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.footer-blog');
    }
}
