<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Review an exercise | Sot Pecheur</title>
    <style>
        :root { color-scheme: light; font-family: system-ui, sans-serif; color: #172b29; background: #eef4f1; }
        main { max-width: 44rem; margin: auto; padding: 2rem 1rem; line-height: 1.55; }
        article { background: white; border: 1px solid #c8d9d2; border-radius: .75rem; margin-top: 1rem; padding: 1.25rem; }
        button, select { font: inherit; padding: .5rem; border-radius: .4rem; }
        button { background: #235649; color: white; border: 1px solid #235649; }
        button:disabled { opacity: .6; }
        label { display: block; font-weight: 600; }
        a { color: #235649; }
        .error { color: #8b241e; }
    </style>
</head>
<body>
    <main>
        <a href="{{ route('practice.index') }}">Back to the practice inbox</a>
        <h1>Review an exercise</h1>
        <p>Generate a fictional scenario, check its coaching feedback, and approve it for this browser session.</p>

        @unless ($configured)
            <p>Set <code>OPENAI_API_KEY</code> in the local environment to enable generation.</p>
        @endunless
        @foreach ($errors->all() as $error)
            <p class="error" role="alert">{{ $error }}</p>
        @endforeach

        <form action="{{ route('practice.generate') }}" method="POST">
            @csrf
            <label for="objective">Learning objective</label>
            <select id="objective" name="objective">
                @foreach ($objectives as $id => $objective)
                    <option value="{{ $id }}">{{ $objective }}</option>
                @endforeach
            </select>
            <button @disabled(! $configured)>Generate draft</button>
        </form>

        @if ($draft)
            <article>
                <h2>{{ $draft['scenario']['subject'] }}</h2>
                <p>{{ $draft['scenario']['body'] }}</p>
                <h3>Answer and coaching feedback</h3>
                <p><strong>{{ $draft['scenario']['answer'] === 'report' ? 'Report as suspicious' : 'Mark as safe' }}</strong></p>
                <p>{{ $draft['scenario']['feedback'] }}</p>
                <form action="{{ route('practice.approve', $draft['id']) }}" method="POST">
                    @csrf
                    <button>Approve for this inbox</button>
                </form>
            </article>
        @endif
    </main>
</body>
</html>
