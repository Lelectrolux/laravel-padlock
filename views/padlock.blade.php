<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Padlock</title>
    <style>
        html, body, form {
            margin: 0;
            padding: 0;
            height: 100vh;
            width: 100%;
            display: grid;
            place-content: center;
            color: #f9fafb;
            background-color: #030712;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        }

        code {
            position: fixed;
            top: 1rem;
            left: 1rem;
        }

        label, div {
          display: flex;
          align-items: center;
          gap: .5rem;
        }

        input {
            max-width: 10rem;
        }

        svg {
            width: 1rem;
            height: 1rem;
        }
    </style>
</head>
<body>
@if($cookie)
    <code>{{ $cookie }}</code>
@endif
<form method="post">
    <div>
        @csrf
        <label>
            <svg
                xmlns="http://www.w3.org/2000/svg"
                fill="none"
                viewBox="0 0 24 24"
                stroke-width="1.5"
                stroke="currentColor">
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z"/>
            </svg>
            <input
                type="password"
                name="padlock"
                autocomplete="off">
        </label>
        <button>Ok</button>
    </div>
</form>
</body>
</html>
