<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Practice inbox | Sot Pecheur</title>
    <style>
        :root { color-scheme: light; font-family: system-ui, sans-serif; color: #172b29; background: #eef4f1; }
        * { box-sizing: border-box; }
        body { margin: 0; line-height: 1.55; }
        header { background: #153c35; color: #fff; }
        header p, main { max-width: 48rem; margin: auto; padding: 1rem 1.25rem; }
        header p { font-weight: 700; }
        h1 { font-size: clamp(2rem, 6vw, 3rem); line-height: 1.1; margin: 1.5rem 0 .5rem; }
        h2 { font-size: 1.2rem; margin: 0 0 .4rem; }
        .progress, .sender { color: #425e58; }
        article { background: #fff; border: 1px solid #c8d9d2; border-radius: .75rem; margin: 1rem 0; padding: 1.25rem; }
        .sender { margin: 0; overflow-wrap: anywhere; }
        form { display: flex; flex-wrap: wrap; gap: .5rem; }
        button { border: 1px solid #235649; border-radius: .4rem; background: #235649; color: #fff; padding: .55rem .85rem; font: inherit; font-weight: 600; cursor: pointer; }
        button[value="safe"] { background: #fff; color: #235649; }
        button:focus-visible { outline: 3px solid #2365a3; outline-offset: 3px; }
        .feedback { margin: 1rem 0 0; border-left: .25rem solid #397969; padding: .75rem 1rem; background: #eef4f1; }
        .error { color: #8b241e; }
    </style>
</head>
<body>
    <header><p>Sot Pecheur</p></header>
    <main>
        <h1>Practice inbox</h1>
        <p>Review each fictional message and decide whether you would report it or mark it safe.</p>
        <p class="progress">{{ count($answers) }} of {{ count($scenarios) }} reviewed</p>
        @if ($canReview)
            <p><a href="{{ route('practice.review') }}">Review a generated exercise</a></p>
        @endif
        @error('decision')
            <p class="error" role="alert">{{ $message }}</p>
        @enderror

        @foreach ($scenarios as $id => $scenario)
            <article id="{{ $id }}" aria-labelledby="{{ $id }}-subject">
                <h2 id="{{ $id }}-subject">{{ $scenario['subject'] }}</h2>
                <p class="sender">{{ $scenario['sender'] }} &lt;{{ $scenario['address'] }}&gt;</p>
                <p>{{ $scenario['body'] }}</p>

                @if (isset($answers[$id]))
                    <p class="feedback">
                        <strong>{{ $answers[$id] === $scenario['answer'] ? 'Correct.' : 'Review this clue.' }}</strong>
                        {{ $scenario['feedback'] }}
                    </p>
                @else
                    <form method="POST" action="{{ route('practice.answer', $id) }}">
                        @csrf
                        <button name="decision" value="report">Report as suspicious</button>
                        <button name="decision" value="safe">Mark as safe</button>
                    </form>
                @endif
            </article>
        @endforeach
    </main>
</body>
</html>
