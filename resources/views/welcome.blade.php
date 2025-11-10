<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Mailer</title>
</head>
<body>
    <h2>Send Bulk Emails</h2>
    @if ($errors->any())
        <div style="background-color: #f44336; padding: 6px; border-radius: 5px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('success'))
        <div style="background-color: #4CAF50; padding: 10px; border-radius: 5px;">
            <p>{{ session('success') }}</p>
        </div>
    @endif
    <form action="{{ route('send.emails') }}" method="post">
        @csrf
        <textarea name="emails" id="emails" cols="50" rows="10" placeholder="Enter the emails by , no space">{{ old('emails') }}</textarea>
        <br><br>
        <textarea name="subject" id="subject" cols="50" rows="5" placeholder="Enter the subject">{{ old('subject') }}</textarea>
        <br><br>
        <textarea name="body" id="body" cols="70" rows="30" placeholder="Enter the body">{{ old('body') }}</textarea>
        <br><br>
        <button type="submit">Send Mail</button>
    </form>
</body>
</html>
