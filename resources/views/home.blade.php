@extends('layouts.app')

@section('content')

<!-- HERO SECTION -->
<section class="min-h-screen flex flex-col justify-center items-center text-center px-6">
    <h1 class="text-4xl md:text-6xl font-bold leading-tight">
        Design Portfolio A <br> Journey In Art & Innovation
    </h1>

    <div class="mt-6 flex gap-4">
        <button class="bg-secondary px-6 py-3 rounded-lg font-semibold hover:bg-blue-600 transition">
            Explore
        </button>
        <button class="border border-white px-6 py-3 rounded-lg hover:bg-white hover:text-primary transition">
            Contact
        </button>
    </div>
</section>


<!-- POPULAR PROJECTS -->
<section class="py-20 px-6 bg-[#0e2748]">
    <h2 class="text-3xl font-bold text-center mb-12">Popular Projects</h2>

    <div class="grid md:grid-cols-2 gap-8">
        <div class="bg-primary p-6 rounded-xl shadow-lg">
            <img src="{{asset('/p1.jpg')}}" class="rounded-lg mb-4">
            <h3 class="text-xl font-semibold">Brand Identity Website</h3>
        </div>

        <div class="bg-primary p-6 rounded-xl shadow-lg">
            <img src="{{asset('/p2.jpg')}}" class="rounded-lg mb-4">
            <h3 class="text-xl font-semibold">Modern SaaS Dashboard</h3>
        </div>
    </div>
</section>


<!-- STATS SECTION -->
<section class="py-16 px-6">
    <div class="grid md:grid-cols-4 gap-6 text-center">

        <div class="bg-[#0e2748] p-6 rounded-xl">
            <h3 class="text-3xl font-bold text-secondary">4.9</h3>
            <p>Rating</p>
        </div>

        <div class="bg-[#0e2748] p-6 rounded-xl">
            <h3 class="text-3xl font-bold text-secondary">3,500+</h3>
            <p>Clients</p>
        </div>

        <div class="bg-[#0e2748] p-6 rounded-xl">
            <h3 class="text-3xl font-bold text-secondary">$45M+</h3>
            <p>Revenue</p>
        </div>

        <div class="bg-[#0e2748] p-6 rounded-xl">
            <h3 class="text-3xl font-bold text-secondary">500+</h3>
            <p>Projects</p>
        </div>

    </div>
</section>


<!-- SERVICES SECTION -->
<section class="py-20 px-6 bg-[#0e2748]">
    <h2 class="text-3xl font-bold text-center mb-12">Our Expertise</h2>

    <div class="grid md:grid-cols-3 gap-8">

        <div class="bg-primary p-6 rounded-xl">
            <h3 class="text-xl font-semibold mb-2">Web Design</h3>
            <p class="text-gray-300">Modern, responsive and scalable websites.</p>
        </div>

        <div class="bg-primary p-6 rounded-xl">
            <h3 class="text-xl font-semibold mb-2">Mobile Apps</h3>
            <p class="text-gray-300">Cross-platform mobile applications.</p>
        </div>

        <div class="bg-primary p-6 rounded-xl">
            <h3 class="text-xl font-semibold mb-2">Digital Marketing</h3>
            <p class="text-gray-300">SEO & social growth strategies.</p>
        </div>

    </div>
</section>


<!-- PRICING SECTION -->
<section class="py-20 px-6">
    <h2 class="text-3xl font-bold text-center mb-12">Choose Your Plan</h2>

    <div class="grid md:grid-cols-2 gap-8 max-w-4xl mx-auto">

        <div class="bg-[#0e2748] p-8 rounded-xl">
            <h3 class="text-2xl font-bold mb-4">Basic</h3>
            <p class="text-4xl font-bold mb-6">$9<span class="text-lg">/month</span></p>
            <button class="w-full bg-secondary py-3 rounded-lg">
                Buy Now
            </button>
        </div>

        <div class="bg-secondary text-primary p-8 rounded-xl">
            <h3 class="text-2xl font-bold mb-4">Pro</h3>
            <p class="text-4xl font-bold mb-6">$19<span class="text-lg">/month</span></p>
            <button class="w-full bg-primary text-white py-3 rounded-lg">
                Buy Now
            </button>
        </div>

    </div>
</section>


<!-- CONTACT -->
<section class="py-20 px-6 bg-[#0e2748] text-center">
    <h2 class="text-3xl font-bold mb-6">Get In Touch</h2>
    <p class="text-gray-300 mb-6">Let’s work together on your next project.</p>
    <button class="bg-secondary px-8 py-3 rounded-lg">
        Contact Us
    </button>
</section>

@endsection