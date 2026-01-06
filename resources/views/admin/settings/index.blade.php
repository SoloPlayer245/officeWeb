@extends('layouts.dash')

@section('content')
<main class="flex-1 bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">
    <div class="max-w-5xl mx-auto space-y-12">

        <!-- Header -->
        <div>
            <h1 class="text-4xl font-semibold tracking-tight text-gray-900">
                Profile Settings
            </h1>
            <p class="text-gray-500 mt-1">
                Manage your account and security preferences
            </p>
        </div>

        <!-- Profile Card -->
        <div class="relative bg-white/80 backdrop-blur-xl border border-gray-100 rounded-3xl p-8 shadow-lg">
            <div class="flex flex-col sm:flex-row items-center gap-10">

                <!-- Avatar -->
                <div class="relative group">
                    <img
                        src="https://github.com/shadcn.png"
                        alt="profile"
                        class="w-32 h-32 rounded-full ring-4 ring-indigo-100 object-cover">

                    <button
                        class="absolute inset-0 rounded-full bg-black/40 text-white
                        flex items-center justify-center text-sm font-medium
                        opacity-0 group-hover:opacity-100 transition">
                        Change Photo
                    </button>
                </div>

                <!-- Info -->
                <div class="text-center sm:text-left">
                    <h2 class="text-2xl capitalize font-semibold text-gray-800">
                        {{ Auth::user()->name }}
                    </h2>
                    <p class="text-gray-500">{{ Auth::user()->email }}</p>

                    <span class="inline-flex items-center mt-3 px-4 py-1.5
                        rounded-full bg-indigo-50 text-indigo-600 text-xs font-semibold">
                        Administrator
                    </span>
                </div>
            </div>
        </div>

        <!-- Form -->
        <div class="bg-white/80 backdrop-blur-xl border border-gray-100 rounded-3xl p-10 shadow-lg">
            <h3 class="text-2xl font-semibold text-gray-800 mb-8">
                Account Information
            </h3>

            <form class="grid grid-cols-1 md:grid-cols-2 gap-8" method="POST" action="{{ route('update.Profile') }}">
                @csrf
                @method('PUT')

                <!-- Floating Input -->
                @php
                    function floatingInput($type, $label, $names) {
                        return "
                        <div class='relative'>
                            <input type='{$type}' name='{$names}'
                                class='peer w-full px-5 pt-6 pb-3 text-gray-800 bg-transparent
                                border border-gray-200 rounded-2xl
                                focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100
                                transition'/>
                            <label
                                class='absolute left-5 top-4 text-gray-400 text-sm
                                peer-placeholder-shown:top-5
                                peer-placeholder-shown:text-gray-400
                                peer-placeholder-shown:text-base
                                peer-focus:-top-3
                                peer-focus:bg-white
                                peer-focus:px-2
                                peer-focus:text-sm
                                peer-focus:text-indigo-600
                                transition-all'>
                                {$label}
                            </label>
                        </div>";
                    }
                @endphp

                {!! floatingInput('text', 'Full Name', 'name') !!}
                {!! floatingInput('email', 'Email Address', 'email') !!}
                {!! floatingInput('password', 'New Password','password') !!}
                {!! floatingInput('password', 'Confirm Password','confrim_password') !!}

                <!-- Action -->
                <div class="md:col-span-2 flex justify-end pt-6">
                    <button
                        class="px-10 py-3 rounded-2xl
                        bg-sky-500
                        text-white font-semibold
                        hover:scale-[1.02] active:scale-95
                        shadow-lg shadow-indigo-200 transition">
                        Save Changes
                    </button>
                </div>

            </form>
        </div>

    </div>
</main>
@endsection
