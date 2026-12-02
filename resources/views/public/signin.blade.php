@extends("/Layouts/app")

@section('Signin')
@endsection

@section('content')

    <h1>Sign In</h1>

    <form action="{{ route('signin') }}" method="POST">
        @csrf

        <div class="form-group">

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>

        </div>

        <div>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
        </div>
        
        <button type="submit">Sign In</button>

    <!-- Sign in form content goes here -->

@endsection