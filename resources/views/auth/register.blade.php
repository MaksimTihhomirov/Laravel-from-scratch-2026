<x-layout title="Register">

    <form action="/register" method="POST">

        @csrf

        <fieldset class="fieldset bg-base-200 border-base-300 rounded-box w-xs border p-4 mx-auto">

            <legend class="fieldset-legend">Register</legend>

            <label class="label" for="name">Name</label>

            <input class="input"
                   id="name"
                   name="name"
                   value="{{ old('name') }}"
                   placeholder="Your Name"
                   required />

            @error('name')
                <p class="text-error">{{ $message }}</p>
            @enderror

            <label class="label" for="email">Email</label>

            <input class="input"
                   id="email"
                   type="email"
                   name="email"
                   value="{{ old('email') }}"
                   placeholder="Your Email"
                   required />

            @error('email')
                <p class="text-error">{{ $message }}</p>
            @enderror

            <label class="label" for="password">Password</label>

            <input class="input"
                   id="password"
                   type="password"
                   name="password"
                   placeholder="Password"
                   required />

            @error('password')
                <p class="text-error">{{ $message }}</p>
            @enderror

            <button class="btn btn-neutral mt-4">
                Register
            </button>

        </fieldset>

    </form>

</x-layout>