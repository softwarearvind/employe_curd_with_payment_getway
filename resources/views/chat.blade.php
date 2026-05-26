<!DOCTYPE html>
<html>
<head>
    <title>Chat System</title>

    <link href=
"https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <div class="card">

        <div class="card-header">
            Chat System
        </div>

        <div class="card-body" style="height:400px; overflow-y:scroll;">

            @foreach($messages as $msg)

                <div class="mb-2">

                    <strong>
                        {{ $msg->user->name }}
                    </strong>

                    :

                    {{ $msg->message }}

                </div>

            @endforeach

        </div>

        <div class="card-footer">

            <form action="/chat" method="POST">

                @csrf

                <div class="input-group">

                    <input type="text"
                           name="message"
                           class="form-control"
                           placeholder="Enter message">

                    <button class="btn btn-primary">
                        Send
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

</body>
</html>