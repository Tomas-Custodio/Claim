@extends('./Layouts/app')

@section('Login')

@section('content')

    <h1>Login</h1>

    <form action="{{ route('login') }}" method="POST">
        @csrf

        <div class="form-group">

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>

        </div>

        <div>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
        </div>
        
        <button type="submit">Login</button>
    <!-- Login form content goes here -->
@endsection