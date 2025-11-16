@extends('layouts.layout')

@section('content')

    @error('error')
        <div class="bg-red-100 border border-red-500 text-red-700 p-4 rounded mb-4">
            {{ $message }}
        </div>
    @enderror

    <form method="POST" action="{{ route('actors.store') }}" class="space-y-4">
        @csrf

        <div class="flex w-screen bg-white">
            <div class="container my-4 px-4 lg:px-4">

                <div class="w-full p-8 my-4 md:px-12 lg:w-9/12 lg:pl-20 lg:pr-40 mr-auto rounded-2xl shadow-2xl">
                    <div class="flex">
                        <h1 class="font-bold uppercase text-5xl">Create Actor</h1>
                    </div>
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 mt-5">
                        <input name="email"
                               class="w-full bg-gray-100 text-gray-900 mt-2 p-3 rounded-lg focus:outline-none focus:shadow-outline"
                               type="text" placeholder="Email*" value="{{ old('email') }}"/>
                    </div>
                    @error('email')
                        <p @class(['text-sm', 'text-red-700'])>{{ $message }}</p>
                    @enderror
                    <div class="my-4">
                        <textarea placeholder="Description*" name="description"
                                  class="w-full h-32 bg-gray-100 text-gray-900 mt-2 p-3 rounded-lg focus:outline-none focus:shadow-outline">{{ old('description') }}</textarea>
                        <p class="text-sm text-gray-500">
                            Please enter your first name and last name, and also provide your address.
                        </p>
                    </div>
                    @error('description')
                        <p @class(['text-sm', 'text-red-700'])>{{ $message }}</p>
                    @enderror
                    <div class="my-2 w-1/2 lg:w-1/4">
                        <button class="uppercase text-sm font-bold tracking-wide bg-blue-900 text-gray-100 p-3 rounded-lg w-full
                          focus:outline-none focus:shadow-outline">
                            Send
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@section('scripts')
    <script>
        function hideError(elm) {
            const parent = elm.closest('div');
            const error = parent.nextElementSibling;

            elm.addEventListener("input", () => {
                if (error?.classList.contains('text-red-700')) {
                    error.style.display = 'none';
                }
            });
        }

        const email = document.querySelector('input[name="email"]');
        hideError(email);

        const description = document.querySelector('textarea[name="description"]');
        hideError(description);
    </script>
@endsection

