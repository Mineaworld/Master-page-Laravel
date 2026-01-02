<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PagesController extends Controller
{
    /**
     * Display the homepage.
     *
     * @return \Illuminate\View\View
     */
    public function home()
    {
        return view('home');
    }

    /**
     * Display the about page.
     *
     * @return \Illuminate\View\View
     */
    public function about()
    {
        return view('about');
    }

    /**
     * Display the contact page.
     *
     * @return \Illuminate\View\View
     */
    public function contact()
    {
        return view('contact');
    }

    /**
     * Display the blog page.
     *
     * @return \Illuminate\View\View
     */
    public function blog()
    {
        return view('blog');
    }

    /**
     * Handle contact form submission.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function storeContact(Request $request)
    {
        // Validate the request data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'company' => 'nullable|string|max:255',
            'service' => 'nullable|string|in:web-development,business-consulting,digital-marketing,other',
            'message' => 'required|string|min:10',
        ], [
            'name.required' => 'Please enter your name.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'message.required' => 'Please enter your message.',
            'message.min' => 'Your message must be at least 10 characters long.',
        ]);

        // In a real application, you would typically:
        // 1. Save to database
        // 2. Send email notification
        // 3. Integrate with CRM system
        // 4. Set up automated responses

        // For now, we'll just redirect with success message
        // You can add email functionality later like this:
        // Mail::to('info@minea.com')->send(new ContactFormMail($validated));

        return redirect()->to('/contact#contact-form')
            ->with('success', 'Thank you for reaching out to IndieHacker! We\'ve received your message and will get back to you within 24 hours. Welcome to the community!');
    }
}