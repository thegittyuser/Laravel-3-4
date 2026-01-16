<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blade Template</title>
</head>

<body>
    <h1>For loop</h1>

    @for ($x = 0; $x <= 10; $x++)
        <li>{{ $x }}</li>
    @endfor

    <h1>Foreach loop</h1>

    @php
        $colours = array("Red", "Green", "Blue", "Yellow");
    @endphp

    @foreach ($colours as $color)
        <li>{{ $color }}</li>
    @endforeach

    <h1>Associative Array</h1>

    @php
        $data = [
            "Name" => "Ahmed",
            "Email" => "ahmed123@gmail.com",
            "Password" => 1234
        ]
    @endphp

    @foreach ($data as $key => $value)
        <span>
            {{ $key }} - {{ $value }} <br>
        </span>
    @endforeach

    <h1>Functions</h1>

    @php
        function message()
        {
            echo "Hello To Functions <br>";
        }
        message();

        function username($username = "John")
        {
            return "Hello " . $username . "<br>";
        }
        echo username();
        echo username("Ahmed");
    @endphp

    <h1>if statement</h1>
    @php
        $username = "Ahmed";
        $password = 1234;
    @endphp

    @if ($username == "Ali")
        @if ($password === 1234)
            <p>Welcome {{ $username }}</p>
        @else
            <p>Wrong Password</p>
        @endif
    @else
        <p>Wrong Username</p>
    @endif

    <h1>switch statement</h1>

    @php
    $day = date('w');
    @endphp

@switch($day)
    @case(0)
        Sunday
        @break

    @case(1)
        <p>Monday</p>
        @break

    @case(2)
        <p>Tuesday</p>
        @break

    @case(3)
        <p>Wednesday</p>
        @break

    @case(4)
        <p>Thursday</p>
        @break

    @case(5)
        <p>Friday</p>
        @break

    @case(6)
        <p>Saturday</p>
        @break

    @default
        <p>Unknown day</p>
@endswitch




</body>

</html>