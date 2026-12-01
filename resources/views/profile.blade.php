@extends('layouts.app')

@section('title', 'Profile - Resume')

@section('content')
    <div class="relative max-w-5xl mx-auto group">
        <!-- Subtle gradient background blur -->
        <div
            class="absolute -inset-1 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-2xl blur opacity-20 group-hover:opacity-30 transition duration-1000 group-hover:duration-500">
        </div>

        <div class="relative bg-white rounded-2xl shadow-xl border border-gray-100 p-8 md:p-12 overflow-hidden">

            <!-- Decorative Top Gradient Line -->
            <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-blue-500 via-indigo-500 to-purple-500"></div>

            <!-- Header -->
            <div
                class="border-b border-gray-100 pb-10 mb-10 text-center md:text-left flex flex-col md:flex-row justify-between items-center gap-6">
                <div>
                    <h1
                        class="text-5xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-blue-700 to-indigo-600 mb-4 tracking-tight">
                        John Doe</h1>
                    <p
                        class="text-gray-600 flex flex-wrap justify-center md:justify-start gap-2 md:gap-3 items-center text-sm md:text-base font-medium">
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                </path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            Jakarta, Indonesia
                        </span>
                        <span class="text-gray-300 hidden md:inline">|</span>
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                </path>
                            </svg>
                            +62 812-3456-7890
                        </span>
                        <span class="text-gray-300 hidden md:inline">|</span>
                        <a href="mailto:johndoe@email.com"
                            class="flex items-center gap-1 text-gray-600 hover:text-blue-600 transition-colors">
                            <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                </path>
                            </svg>
                            johndoe@email.com
                        </a>
                        <span class="text-gray-300 hidden md:inline">|</span>
                        <a href="#" class="flex items-center gap-1 text-gray-600 hover:text-blue-600 transition-colors">
                            <svg class="w-4 h-4 text-blue-500" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z" />
                            </svg>
                            linkedin.com/in/johndoe
                        </a>
                    </p>
                </div>
            </div>

            <!-- Professional Summary -->
            <div class="mb-12 group/section">
                <h2 class="text-xl font-bold text-gray-900 mb-5 tracking-wider uppercase flex items-center gap-3">
                    <span
                        class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 group-hover/section:bg-blue-600 group-hover/section:text-white transition-colors duration-300">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </span>
                    Professional Summary
                </h2>
                <div class="bg-gray-50/70 rounded-xl p-6 md:p-8 border border-gray-100">
                    <p class="text-gray-700 leading-relaxed text-lg">
                        A highly motivated and detail-oriented <span class="font-semibold text-gray-900">Software
                            Engineer</span> with 5 years of experience in web development. Proven track record of increasing
                        website traffic by <span class="text-blue-600 font-bold">40%</span> and managing cross-functional
                        teams. Seeking to leverage expertise in full-stack development to contribute to <span
                            class="font-semibold text-gray-900">Tech Innovations Inc.</span>
                    </p>
                </div>
            </div>

            <!-- Work Experience (Timeline) -->
            <div class="mb-12 group/section">
                <h2 class="text-xl font-bold text-gray-900 mb-8 tracking-wider uppercase flex items-center gap-3">
                    <span
                        class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 group-hover/section:bg-blue-600 group-hover/section:text-white transition-colors duration-300">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                            </path>
                        </svg>
                    </span>
                    Work Experience
                </h2>

                <div
                    class="space-y-8 relative before:absolute before:inset-0 before:ml-5 before:-translate-x-px md:before:mx-auto md:before:translate-x-0 before:h-full before:w-0.5 before:bg-gradient-to-b before:from-blue-200 before:via-indigo-200 before:to-transparent">

                    <!-- Job 1 -->
                    <div
                        class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group/job">
                        <!-- Icon -->
                        <div
                            class="flex items-center justify-center w-10 h-10 rounded-full border-4 border-white bg-blue-100 text-blue-600 shadow-sm shrink-0 md:order-1 md:group-odd/job:-translate-x-1/2 md:group-even/job:translate-x-1/2 z-10 transition-all duration-300 group-hover/job:scale-125 group-hover/job:bg-blue-600 group-hover/job:text-white group-hover/job:shadow-md">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                </path>
                            </svg>
                        </div>

                        <!-- Content -->
                        <div
                            class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] p-6 rounded-2xl bg-white border border-gray-100 shadow-sm hover:shadow-lg hover:border-blue-100 transition-all duration-300 hover:-translate-y-1">
                            <div class="flex flex-col mb-3">
                                <h3 class="text-xl font-bold text-gray-900">Senior Software Engineer</h3>
                                <p class="text-blue-600 font-semibold text-sm">Tech Solutions Ltd, Jakarta</p>
                            </div>
                            <span
                                class="inline-block px-3 py-1 mb-4 text-xs font-bold text-indigo-700 bg-indigo-50 rounded-full border border-indigo-100">Jan
                                2021 – Present</span>
                            <ul class="text-gray-700 space-y-3 mt-2">
                                <li class="flex items-start gap-3">
                                    <svg class="w-5 h-5 mt-0.5 text-green-500 shrink-0" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <span>Led a team of 5 to successfully deliver the Corporate Dashboard, resulting in a
                                        <strong class="text-gray-900">30% increase</strong> in efficiency.</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <svg class="w-5 h-5 mt-0.5 text-green-500 shrink-0" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <span>Managed daily operations of the backend team and optimized processes to reduce
                                        turnaround time by <strong class="text-gray-900">15 days</strong>.</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <svg class="w-5 h-5 mt-0.5 text-green-500 shrink-0" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <span>Developed and implemented a caching strategy that directly solved severe server
                                        load challenges.</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Job 2 -->
                    <div
                        class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group/job">
                        <!-- Icon -->
                        <div
                            class="flex items-center justify-center w-10 h-10 rounded-full border-4 border-white bg-blue-100 text-blue-600 shadow-sm shrink-0 md:order-1 md:group-odd/job:-translate-x-1/2 md:group-even/job:translate-x-1/2 z-10 transition-all duration-300 group-hover/job:scale-125 group-hover/job:bg-blue-600 group-hover/job:text-white group-hover/job:shadow-md">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                </path>
                            </svg>
                        </div>

                        <!-- Content -->
                        <div
                            class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] p-6 rounded-2xl bg-white border border-gray-100 shadow-sm hover:shadow-lg hover:border-blue-100 transition-all duration-300 hover:-translate-y-1">
                            <div class="flex flex-col mb-3">
                                <h3 class="text-xl font-bold text-gray-900">Web Developer</h3>
                                <p class="text-blue-600 font-semibold text-sm">Creative Digital Agency, Bandung</p>
                            </div>
                            <span
                                class="inline-block px-3 py-1 mb-4 text-xs font-bold text-indigo-700 bg-indigo-50 rounded-full border border-indigo-100">Jun
                                2018 – Dec 2020</span>
                            <ul class="text-gray-700 space-y-3 mt-2">
                                <li class="flex items-start gap-3">
                                    <svg class="w-5 h-5 mt-0.5 text-green-500 shrink-0" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <span>Collaborated with cross-functional teams to design, test, and deploy <strong
                                            class="text-gray-900">15+ client web applications</strong>.</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <svg class="w-5 h-5 mt-0.5 text-green-500 shrink-0" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <span>Maintained and organized client databases, ensuring a <strong
                                            class="text-gray-900">100% accuracy rate</strong> across all deployments.</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <svg class="w-5 h-5 mt-0.5 text-green-500 shrink-0" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <span>Resolved technical issues promptly, maintaining a <strong
                                            class="text-gray-900">98% customer satisfaction</strong> rating.</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Education -->
            <div class="mb-12 group/section">
                <h2 class="text-xl font-bold text-gray-900 mb-6 tracking-wider uppercase flex items-center gap-3">
                    <span
                        class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 group-hover/section:bg-blue-600 group-hover/section:text-white transition-colors duration-300">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M12 14l9-5-9-5-9 5 9 5z"></path>
                            <path
                                d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z">
                            </path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222">
                            </path>
                        </svg>
                    </span>
                    Education
                </h2>
                <div
                    class="bg-gradient-to-br from-blue-50 to-indigo-50/50 rounded-2xl p-6 md:p-8 border border-blue-100/60 hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
                    <div class="flex flex-col md:flex-row justify-between md:items-start mb-4">
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900">Bachelor of Science in Computer Science</h3>
                            <p class="text-blue-700 font-semibold mt-1">University of Indonesia, Jakarta</p>
                        </div>
                        <span
                            class="inline-block px-4 py-1.5 mt-4 md:mt-0 text-sm font-bold text-blue-700 bg-white rounded-full shadow-sm border border-blue-100">Graduated:
                            2018</span>
                    </div>
                    <div
                        class="flex items-start gap-3 text-gray-800 bg-white/70 p-4 rounded-xl border border-white/40 shadow-sm backdrop-blur-sm">
                        <div class="p-2 bg-amber-100 rounded-lg text-amber-600 shrink-0">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                </path>
                            </svg>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-900 mb-1">Honors & Activities</p>
                            <p class="text-gray-600">Graduated Cum Laude, President of the Student IT Club</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Grid for Skills & Certs -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-10">
                <!-- Key Skills -->
                <div class="group/section">
                    <h2 class="text-xl font-bold text-gray-900 mb-6 tracking-wider uppercase flex items-center gap-3">
                        <span
                            class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 group-hover/section:bg-blue-600 group-hover/section:text-white transition-colors duration-300">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
                            </svg>
                        </span>
                        Key Skills
                    </h2>
                    <div class="space-y-4">
                        <div
                            class="bg-white border border-gray-100 p-5 rounded-2xl shadow-sm hover:shadow-md transition-shadow">
                            <strong class="text-gray-900 block mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01">
                                    </path>
                                </svg>
                                Technical Skills
                            </strong>
                            <div class="flex flex-wrap gap-2">
                                <span
                                    class="bg-blue-50 text-blue-700 border border-blue-100/60 px-4 py-2 rounded-xl text-sm font-semibold hover:bg-blue-100 hover:scale-105 transition-all cursor-default">PHP
                                    / Laravel</span>
                                <span
                                    class="bg-blue-50 text-blue-700 border border-blue-100/60 px-4 py-2 rounded-xl text-sm font-semibold hover:bg-blue-100 hover:scale-105 transition-all cursor-default">JavaScript
                                    / Vue.js</span>
                                <span
                                    class="bg-blue-50 text-blue-700 border border-blue-100/60 px-4 py-2 rounded-xl text-sm font-semibold hover:bg-blue-100 hover:scale-105 transition-all cursor-default">MySQL</span>
                                <span
                                    class="bg-blue-50 text-blue-700 border border-blue-100/60 px-4 py-2 rounded-xl text-sm font-semibold hover:bg-blue-100 hover:scale-105 transition-all cursor-default">Tailwind
                                    CSS</span>
                            </div>
                        </div>

                        <div
                            class="bg-white border border-gray-100 p-5 rounded-2xl shadow-sm hover:shadow-md transition-shadow">
                            <strong class="text-gray-900 block mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.514">
                                    </path>
                                </svg>
                                Soft Skills
                            </strong>
                            <div class="flex flex-wrap gap-2">
                                <span
                                    class="bg-indigo-50 text-indigo-700 border border-indigo-100/60 px-4 py-2 rounded-xl text-sm font-semibold hover:bg-indigo-100 hover:scale-105 transition-all cursor-default">Leadership</span>
                                <span
                                    class="bg-indigo-50 text-indigo-700 border border-indigo-100/60 px-4 py-2 rounded-xl text-sm font-semibold hover:bg-indigo-100 hover:scale-105 transition-all cursor-default">Problem
                                    Solving</span>
                                <span
                                    class="bg-indigo-50 text-indigo-700 border border-indigo-100/60 px-4 py-2 rounded-xl text-sm font-semibold hover:bg-indigo-100 hover:scale-105 transition-all cursor-default">Agile</span>
                            </div>
                        </div>

                        <div
                            class="bg-white border border-gray-100 p-5 rounded-2xl shadow-sm hover:shadow-md transition-shadow">
                            <strong class="text-gray-900 block mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z">
                                    </path>
                                </svg>
                                Tools & Technologies
                            </strong>
                            <div class="flex flex-wrap gap-2">
                                <span
                                    class="bg-purple-50 text-purple-700 border border-purple-100/60 px-4 py-2 rounded-xl text-sm font-semibold hover:bg-purple-100 hover:scale-105 transition-all cursor-default">Git
                                    & GitHub</span>
                                <span
                                    class="bg-purple-50 text-purple-700 border border-purple-100/60 px-4 py-2 rounded-xl text-sm font-semibold hover:bg-purple-100 hover:scale-105 transition-all cursor-default">Docker</span>
                                <span
                                    class="bg-purple-50 text-purple-700 border border-purple-100/60 px-4 py-2 rounded-xl text-sm font-semibold hover:bg-purple-100 hover:scale-105 transition-all cursor-default">AWS</span>
                                <span
                                    class="bg-purple-50 text-purple-700 border border-purple-100/60 px-4 py-2 rounded-xl text-sm font-semibold hover:bg-purple-100 hover:scale-105 transition-all cursor-default">Figma</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Certifications & Languages -->
                <div class="group/section flex flex-col">
                    <h2 class="text-xl font-bold text-gray-900 mb-6 tracking-wider uppercase flex items-center gap-3">
                        <span
                            class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 group-hover/section:bg-blue-600 group-hover/section:text-white transition-colors duration-300">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z">
                                </path>
                            </svg>
                        </span>
                        Certifications & Languages
                    </h2>

                    <div class="space-y-4 flex-grow">
                        <div
                            class="bg-gradient-to-br from-blue-50/50 to-white p-5 rounded-2xl border border-blue-100/60 shadow-sm hover:shadow-md transition-all duration-300 hover:scale-[1.02]">
                            <div class="flex items-start gap-4">
                                <div class="mt-1 bg-blue-100 p-2.5 rounded-xl text-blue-600 shadow-sm">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                                        </path>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-900 text-lg">AWS Certified Developer Associate</h3>
                                    <p class="text-sm text-gray-600 mt-1">Amazon Web Services</p>
                                    <span
                                        class="inline-block mt-2 px-3 py-1 bg-blue-100 text-blue-700 font-bold text-xs rounded-lg">Issued
                                        2022</span>
                                </div>
                            </div>
                        </div>

                        <div
                            class="bg-gradient-to-br from-indigo-50/50 to-white p-6 rounded-2xl border border-indigo-100/60 shadow-sm hover:shadow-md transition-all duration-300 h-full">
                            <h3 class="font-bold text-gray-900 mb-4 flex items-center gap-2 text-lg">
                                <svg class="w-6 h-6 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129">
                                    </path>
                                </svg>
                                Languages
                            </h3>
                            <ul class="space-y-4">
                                <li
                                    class="flex items-center justify-between p-3 bg-white rounded-xl border border-gray-100 shadow-sm">
                                    <span class="text-gray-900 font-bold">Indonesian</span>
                                    <span
                                        class="px-3 py-1 bg-green-100 text-green-700 rounded-lg text-xs font-bold uppercase tracking-wider">Native</span>
                                </li>
                                <li
                                    class="flex items-center justify-between p-3 bg-white rounded-xl border border-gray-100 shadow-sm">
                                    <span class="text-gray-900 font-bold">English</span>
                                    <span
                                        class="px-3 py-1 bg-indigo-100 text-indigo-700 rounded-lg text-xs font-bold uppercase tracking-wider">Fluent</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection