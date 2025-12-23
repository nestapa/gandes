<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Halaman Beranda (hal1)
     */
    public function index()
    {
        $services = \App\Models\Service::whereNotNull('slug')->where('slug', '!=', '')->latest()->take(3)->get();
        $projects = \App\Models\Project::whereNotNull('slug')->where('slug', '!=', '')->latest()->take(5)->get();
        $companyProfile = \App\Models\CompanyProfile::first();
        $testimonials = \App\Models\Testimonial::latest()->get();

        return view('index', compact('services', 'projects', 'companyProfile', 'testimonials'));
    }

    public function about()
    {
        $companyProfile = \App\Models\CompanyProfile::firstOrCreate(['id' => 1], [
            'header_title' => 'Solusi konstruksi inovatif',
            'header_content' => '<p>Perusahaan konstruksi terpercaya dengan pengalaman puluhan tahun mengerjakan berbagai proyek berskala nasional.</p>',
            'vision_content' => '<p>Kami berkomitmen memberikan hasil terbaik dengan standar keamanan dan kualitas tinggi. Kepuasan klien adalah prioritas utama kami.</p>',
        ]);
        
        $teams = \App\Models\Team::all();
        $testimonials = \App\Models\Testimonial::latest()->get();

        return view('about', compact('companyProfile', 'teams', 'testimonials'));
    }

    public function service(Request $request)
    {
        $query = \App\Models\Service::query();

        // Ensure valid slug
        $query->whereNotNull('slug')->where('slug', '!=', '');

        // Search
        if ($request->filled('q')) {
            $keyword = '%' . $request->q . '%';
            $query->where(function($q) use ($keyword) {
                $q->where('title', 'like', $keyword)
                  ->orWhere('excerpt', 'like', $keyword)
                  ->orWhere('content', 'like', $keyword);
            });
        }

        $services = $query->latest()->paginate(6);
        
        // Use Recent Projects as sidebar filler for now, until Service specifics are needed
        // Or fetch services themselves if we want a "Recent Services" list
        $recent_services = \App\Models\Service::whereNotNull('slug')->where('slug', '!=', '')->latest()->take(4)->get();

        return view('service', compact('services', 'recent_services'));
    }

    public function project(Request $request)
    {
        $query = \App\Models\Project::query();

        // Ensure valid slug
        $query->whereNotNull('slug')->where('slug', '!=', '');

        // Search
        if ($request->filled('q')) {
            $keyword = '%' . $request->q . '%';
            $query->where(function($q) use ($keyword) {
                $q->where('title', 'like', $keyword)
                  ->orWhere('overview', 'like', $keyword)
                  ->orWhere('challenge', 'like', $keyword)
                  ->orWhere('solution', 'like', $keyword)
                  ->orWhere('category', 'like', $keyword);
            });
        }

        // Category Filter
        if ($request->has('category')) {
            $query->where('category', $request->category);
        }

        $projects = $query->latest()->paginate(6);

        // Sidebar Data
        $recent_projects = \App\Models\Project::whereNotNull('slug')->where('slug', '!=', '')->latest()->take(4)->get();
        // Group by category and count
        $categories = \App\Models\Project::whereNotNull('slug')->where('slug', '!=', '')
                     ->select('category', \Illuminate\Support\Facades\DB::raw('count(*) as total'))
                     ->groupBy('category')
                     ->get();

        return view('project', compact('projects', 'recent_projects', 'categories'));
    }

    public function blog(Request $request)
    {
        $query = \App\Models\Blog::query();

        // Ensure valid slug
        $query->whereNotNull('slug')->where('slug', '!=', '');

        // Search
        if ($request->filled('q')) {
            $keyword = '%' . $request->q . '%';
            $query->where(function($q) use ($keyword) {
                $q->where('title', 'like', $keyword)
                  ->orWhere('content', 'like', $keyword)
                  ->orWhere('category', 'like', $keyword);
            });
        }

        // Category Filter
        if ($request->has('category')) {
            $query->where('category', $request->category);
        }

        $blogs = $query->latest()->paginate(5);

        // Sidebar Data
        $recent_posts = \App\Models\Blog::whereNotNull('slug')->where('slug', '!=', '')->latest()->take(4)->get();
        // Group by category and count
        $categories = \App\Models\Blog::whereNotNull('slug')->where('slug', '!=', '')
                     ->select('category', \Illuminate\Support\Facades\DB::raw('count(*) as total'))
                     ->groupBy('category')
                     ->get();

        return view('blog', compact('blogs', 'recent_posts', 'categories'));
    }

    public function singleBlog($slug)
    {
        $blog = \App\Models\Blog::where('slug', $slug)->firstOrFail();
        $blog->increment('views');
        
        $recent_posts = \App\Models\Blog::whereNotNull('slug')->where('slug', '!=', '')->latest()->take(4)->get();
        $categories = \App\Models\Blog::whereNotNull('slug')->where('slug', '!=', '')
                     ->select('category', \Illuminate\Support\Facades\DB::raw('count(*) as total'))
                     ->groupBy('category')
                     ->get();
        
        $prev = \App\Models\Blog::where('id', '<', $blog->id)->orderBy('id', 'desc')->first();
        $next = \App\Models\Blog::where('id', '>', $blog->id)->orderBy('id', 'asc')->first();

        return view('single-blog', compact('blog', 'recent_posts', 'categories', 'prev', 'next'));
    }

    public function subscribe(Request $request)
    {
        $request->validate(['email' => 'required|email|unique:subscribers,email']);
        
        \Illuminate\Support\Facades\DB::table('subscribers')->insert([
            'email' => $request->email,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Thank you for subscribing!');
    }

    public function projectDetail($slug)
    {
        $project = \App\Models\Project::where('slug', $slug)->firstOrFail();
        
        // Sidebar Data
        $recent_projects = \App\Models\Project::whereNotNull('slug')->where('slug', '!=', '')->latest()->take(4)->get();
        $categories = \App\Models\Project::whereNotNull('slug')->where('slug', '!=', '')
                     ->select('category', \Illuminate\Support\Facades\DB::raw('count(*) as total'))
                     ->groupBy('category')
                     ->get();

        return view('project-details', compact('project', 'recent_projects', 'categories'));
    }

    public function serviceDetail($slug)
    {
        $service = \App\Models\Service::where('slug', $slug)->firstOrFail();

        // Sidebar Data: Recent Services
        $recent_services = \App\Models\Service::whereNotNull('slug')->where('slug', '!=', '')->latest()->take(4)->get();

        return view('service-details', compact('service', 'recent_services'));
    }

    public function contact()
    {
        $companyProfile = \App\Models\CompanyProfile::first();
        return view('contact', compact('companyProfile'));
    }

    public function storeContact(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        \App\Models\Contact::create($data);

        return redirect()->back()->with('success', 'Pesan Anda telah terkirim!');
    }
}
